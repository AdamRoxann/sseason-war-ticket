/**
 * k6 Load Test — A SSeason to Bloom Waiting Room
 *
 * Simulates 10,000 concurrent users entering the ticket war:
 *   1. Pre-authenticate via /loadtest/session/{vuId}  (bypasses login rate-limit)
 *   2. POST /waiting-room/enter                        (simultaneous queue rush)
 *   3. Poll /waiting-room/{id} every ~8 s              (waiting room polling)
 *   4. When admitted: GET checkout form, POST checkout  (ticket issuance)
 *
 * Prerequisites:
 *   php artisan db:seed --class=LoadTestSeeder
 *   php artisan loadtest:reset-queue
 *   php artisan ticketwar:process-waiting-room &        (keep running in background)
 *
 * Run:
 *   LOADTEST_SECRET=your_secret STAGING_BASIC_AUTH=user:pass k6 run k6/load-test.js
 *
 * Env vars (all optional, shown with defaults):
 *   BASE_URL            https://staging.ssfashionshow2026.com
 *   LOADTEST_SECRET     changeme
 *   STAGING_BASIC_AUTH  user:password   (nginx basic auth — staging_sseason:???)
 *   TOTAL_USERS         10000
 *   SESSION_COOKIE      sseason_staging_session
 *   EVENT_ID            1
 */

import http from 'k6/http';
import { check, sleep, group } from 'k6';
import { Counter, Trend, Rate } from 'k6/metrics';
import encoding from 'k6/encoding';

// ─── Config ──────────────────────────────────────────────────────────────────

const BASE_URL        = __ENV.BASE_URL        || 'https://staging.ssfashionshow2026.com';
const LOADTEST_SECRET = __ENV.LOADTEST_SECRET || 'changeme';
const TOTAL_USERS     = parseInt(__ENV.TOTAL_USERS || '5000');
const SESSION_COOKIE  = __ENV.SESSION_COOKIE  || 'sseason_staging_session';
const EVENT_ID        = parseInt(__ENV.EVENT_ID || '1');
const CATEGORY_IDS    = [1, 2, 3]; // from your DB

// nginx basic auth on staging (staging_sseason:password) — set via STAGING_BASIC_AUTH=user:pass
const BASIC_AUTH      = __ENV.STAGING_BASIC_AUTH || '';
const BASIC_AUTH_HEADER = BASIC_AUTH
    ? { 'Authorization': `Basic ${encoding.b64encode(BASIC_AUTH)}` }
    : {};

// ─── Custom metrics ───────────────────────────────────────────────────────────

const ticketsIssued      = new Counter('tickets_issued');
const authErrors         = new Counter('auth_errors');
const queueJoinErrors    = new Counter('queue_join_errors');
const checkoutExpired    = new Counter('checkout_expired');
const checkoutErrors     = new Counter('checkout_errors');
const admissionWaitTime  = new Trend('admission_wait_ms',  true);
const checkoutDuration   = new Trend('checkout_duration_ms', true);
const pollsUntilAdmitted = new Trend('polls_until_admitted');
const queuePosition      = new Trend('queue_position_on_join');
const stillWaiting       = new Counter('still_waiting_at_end');

// ─── k6 options ───────────────────────────────────────────────────────────────

// Origin IP — bypasses Cloudflare so the load test hits the VPS directly.
// Without this, Cloudflare resets connections as bot traffic before they reach Laravel.
const ORIGIN_IP = __ENV.ORIGIN_IP || '';

export const options = {
    scenarios: {
        ticket_war: {
            executor:  'ramping-vus',
            startVUs:  0,
            stages: [
                { duration: '2m',  target: TOTAL_USERS }, // ramp up — VUs auth as they start
                { duration: '25m', target: TOTAL_USERS }, // sustain — everyone polls/checks out
                { duration: '30s', target: 0 },           // ramp down
            ],
            gracefulRampDown: '2m',
        },
    },
    thresholds: {
        http_req_duration:         ['p(95)<45000'],  // 95% of requests under 45 s
        http_req_failed:           ['rate<0.15'],    // less than 15% HTTP errors
        tickets_issued:            ['count>0'],      // at least some tickets must be issued
        queue_join_errors:         ['count<10000'],  // scaled for 5k VUs (re-entry errors from completed/expired entries)
    },
    // Map the staging hostname directly to the origin VPS, bypassing Cloudflare.
    // TLS cert is issued for the domain so we skip verification when hitting by IP.
    ...(ORIGIN_IP ? {
        hosts: { 'staging.ssfashionshow2026.com': ORIGIN_IP },
        insecureSkipTLSVerify: true,
    } : {
        insecureSkipTLSVerify: false,
    }),
    noConnectionReuse: false,
};

// ─── Helpers ─────────────────────────────────────────────────────────────────

function extractCsrf(html) {
    // Try meta tag first, then hidden input
    let m = html.match(/<meta\s+name="csrf-token"\s+content="([^"]+)"/i);
    if (m) return m[1];
    m = html.match(/<input[^>]+name="_token"[^>]+value="([^"]+)"/i);
    return m ? m[1] : null;
}

function pickCategory() {
    return CATEGORY_IDS[Math.floor(Math.random() * CATEGORY_IDS.length)];
}

function jitter(baseMs, rangeMs) {
    return (baseMs + Math.random() * rangeMs) / 1000;
}

// ─── Main VU function ─────────────────────────────────────────────────────────

export default function () {
    const vuId = __VU; // 1-based, maps directly to loadtest user IDs

    if (vuId > TOTAL_USERS) return;

    // ── Step 1: Authenticate ──────────────────────────────────────────────────
    // Spread auth requests across the ramp-up window so 5k VUs don't all hit
    // PHP-FPM simultaneously on their first iteration.
    sleep(jitter(0, 30000));

    let sessionCookie, csrfToken;

    group('auth', () => {
        const res = http.get(`${BASE_URL}/loadtest/session/${vuId}`, {
            headers: { ...BASIC_AUTH_HEADER, 'X-LoadTest-Secret': LOADTEST_SECRET },
            tags: { step: 'auth' },
            timeout: '90s',
        });

        const ok = check(res, {
            'auth: status 200': (r) => r.status === 200,
            'auth: has session cookie': (r) => !!r.cookies[SESSION_COOKIE]?.[0]?.value,
            'auth: has csrf_token': (r) => {
                try { return !!r.json('csrf_token'); } catch { return false; }
            },
        });

        if (!ok) {
            authErrors.add(1);
            sleep(jitter(5000, 10000)); // back off before next iteration retries auth
            return;
        }

        sessionCookie = res.cookies[SESSION_COOKIE][0].value;
        csrfToken     = res.json('csrf_token');
    });

    if (!sessionCookie || !csrfToken) return;

    const cookieHeader = `${SESSION_COOKIE}=${sessionCookie}`;

    // ── Step 2: Enter the waiting room ────────────────────────────────────────
    let entryId;

    group('queue_enter', () => {
        // Small jitter so not all 10k hit at exactly the same millisecond
        sleep(jitter(0, 500));

        const res = http.post(
            `${BASE_URL}/waiting-room/enter`,
            `_token=${encodeURIComponent(csrfToken)}`,
            {
                headers: {
                    ...BASIC_AUTH_HEADER,
                    'Cookie':       cookieHeader,
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept':       'text/html,application/xhtml+xml',
                },
                redirects: 10,
                tags: { step: 'queue_enter' },
            }
        );

        // User already has a ticket — not an error, just exit this iteration
        if (res.status === 200 && res.url.includes('/my-tickets')) {
            return;
        }

        const ok = check(res, {
            'queue_enter: landed on waiting room': (r) =>
                r.status === 200 && r.url.includes('/waiting-room/'),
        });

        if (!ok) {
            queueJoinErrors.add(1);
            return;
        }

        const m = res.url.match(/\/waiting-room\/(\d+)/);
        if (!m) { queueJoinErrors.add(1); return; }
        entryId = m[1];

        // Try to read initial position from JSON
        try {
            const statusRes = http.get(`${BASE_URL}/waiting-room/${entryId}`, {
                headers: { ...BASIC_AUTH_HEADER, 'Cookie': cookieHeader, 'Accept': 'application/json' },
                tags: { step: 'queue_initial_status' },
            });
            if (statusRes.status === 200) {
                const data = statusRes.json();
                if (data.position) queuePosition.add(data.position);
            }
        } catch (_) { /* ignore */ }
    });

    if (!entryId) return;

    // ── Step 3: Poll until admitted ───────────────────────────────────────────
    let admitted  = false;
    let expiresAt = null;
    let polls     = 0;
    const joinedAt = Date.now();
    const MAX_POLL_SECONDS = 25 * 60; // give up after 25 minutes

    group('waiting_room_poll', () => {
        while (!admitted) {
            // Progressive back-off: 5 s base → up to 15 s, capped
            const delay = jitter(5000, Math.min(polls * 1000, 10000));
            sleep(delay);

            if ((Date.now() - joinedAt) / 1000 > MAX_POLL_SECONDS) break;

            const res = http.get(`${BASE_URL}/waiting-room/${entryId}`, {
                headers: {
                    ...BASIC_AUTH_HEADER,
                    'Cookie': cookieHeader,
                    'Accept': 'application/json',
                },
                tags: { step: 'poll' },
            });

            polls++;

            if (res.status !== 200) continue;

            let data;
            try { data = res.json(); } catch { continue; }

            if (data.status === 'admitted') {
                admitted  = true;
                expiresAt = data.expires_at;
                admissionWaitTime.add(Date.now() - joinedAt);
                pollsUntilAdmitted.add(polls);
            } else if (data.status === 'expired' || data.status === 'completed') {
                break;
            }
        }

        if (!admitted) stillWaiting.add(1);
    });

    if (!admitted) return;

    // ── Step 4: Checkout ──────────────────────────────────────────────────────
    group('checkout', () => {
        // Fetch checkout form to get a fresh CSRF token
        const formRes = http.get(`${BASE_URL}/waiting-room/${entryId}/checkout`, {
            headers: {
                ...BASIC_AUTH_HEADER,
                'Cookie': cookieHeader,
                'Accept': 'text/html,application/xhtml+xml',
            },
            tags: { step: 'checkout_form' },
        });

        const formOk = check(formRes, {
            'checkout_form: status 200': (r) => r.status === 200,
        });
        if (!formOk) { checkoutErrors.add(1); return; }

        const freshCsrf = extractCsrf(formRes.body) || csrfToken;
        const categoryId = pickCategory();

        // Simulate user spending 2–8 s reading the form
        sleep(jitter(2000, 6000));

        const checkoutStart = Date.now();

        const submitRes = http.post(
            `${BASE_URL}/waiting-room/${entryId}/checkout`,
            `_token=${encodeURIComponent(freshCsrf)}&ticket_category_id=${categoryId}`,
            {
                headers: {
                    ...BASIC_AUTH_HEADER,
                    'Cookie':       cookieHeader,
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept':       'text/html,application/xhtml+xml',
                },
                redirects: 10,
                tags: { step: 'checkout_submit' },
            }
        );

        checkoutDuration.add(Date.now() - checkoutStart);

        const success = check(submitRes, {
            'checkout: ticket issued (redirected to my-tickets)': (r) =>
                r.url.includes('/my-tickets') && r.status === 200,
        });

        if (success) {
            ticketsIssued.add(1);
        } else if (
            submitRes.status === 422 ||
            (submitRes.body && submitRes.body.includes('expired'))
        ) {
            checkoutExpired.add(1);
        } else {
            checkoutErrors.add(1);
        }
    });
}

// ─── Summary ─────────────────────────────────────────────────────────────────

export function handleSummary(data) {
    const m = data.metrics;

    const fmt = (metric, key = 'count') =>
        metric ? (metric.values[key] ?? 0) : 0;

    const summary = {
        tickets_issued:          fmt(m.tickets_issued),
        auth_errors:             fmt(m.auth_errors),
        queue_join_errors:       fmt(m.queue_join_errors),
        checkout_expired:        fmt(m.checkout_expired),
        checkout_errors:         fmt(m.checkout_errors),
        still_waiting_at_end:    fmt(m.still_waiting_at_end),
        admission_wait_p50_ms:   fmt(m.admission_wait_ms, 'p(50)'),
        admission_wait_p95_ms:   fmt(m.admission_wait_ms, 'p(95)'),
        checkout_duration_p95_ms: fmt(m.checkout_duration_ms, 'p(95)'),
        avg_polls_until_admitted: fmt(m.polls_until_admitted, 'avg'),
        http_req_failed_rate:    fmt(m.http_req_failed, 'rate'),
        http_req_duration_p95_ms: fmt(m.http_req_duration, 'p(95)'),
    };

    console.log('\n========== LOAD TEST SUMMARY ==========');
    for (const [k, v] of Object.entries(summary)) {
        console.log(`  ${k.padEnd(30)} ${typeof v === 'number' ? v.toFixed(2) : v}`);
    }
    console.log('========================================\n');

    return {
        stdout: JSON.stringify(summary, null, 2),
        'results.json': JSON.stringify(data, null, 2),
    };
}
