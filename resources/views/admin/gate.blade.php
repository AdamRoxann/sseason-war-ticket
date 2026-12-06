@extends('layouts.app')
@section('content')
<div class="py-10 max-w-xl">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Gate Scanner</h1>
    <p class="mt-2 text-sm text-cream/50">Scan wristband QR to check in or check out.</p>

    {{-- Direction toggle --}}
    <div class="mt-6 flex gap-3">
        <button id="btn-in"  type="button" onclick="setDirection('in')"  class="flex-1 rounded-full py-3 font-semibold text-sm transition-all" style="background:#16a34a;color:#fff">Check In</button>
        <button id="btn-out" type="button" onclick="setDirection('out')" class="flex-1 rounded-full py-3 font-semibold text-sm transition-all" style="background:rgba(255,255,255,0.08);color:rgba(244,236,215,0.5);border:1px solid rgba(255,255,255,0.1)">Check Out</button>
    </div>

    {{-- Camera --}}
    <div class="mt-6 rounded-2xl border border-gold/20 overflow-hidden" style="background:rgba(0,0,0,0.55)">
        <div class="relative bg-black" style="aspect-ratio:4/3">
            <video id="gate-video" class="h-full w-full object-cover" autoplay muted playsinline></video>
            <div id="gate-cam-placeholder" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-cream/40">
                <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 7h3l2-3h8l2 3h3v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                <span class="text-xs">Memulai kamera…</span>
            </div>
            <div id="gate-scan-frame" class="pointer-events-none absolute inset-[17%] hidden rounded-2xl border-2 border-gold shadow-[0_0_0_999px_rgba(0,0,0,.18)]"></div>
        </div>
        <div class="p-4">
            <div class="flex gap-2">
                <input id="gate-qr" type="text" class="form-input flex-1 font-mono text-sm" placeholder="Or type / scan wristband QR">
                <button type="button" onclick="processScan(document.getElementById('gate-qr').value.trim())" class="rounded-full bg-gold px-5 font-semibold text-olive text-sm">Go</button>
            </div>
            <p id="gate-msg" class="mt-3 text-sm font-semibold min-h-5"></p>
        </div>
    </div>

    {{-- Success card --}}
    <div id="gate-success" class="hidden mt-4 rounded-2xl border border-green-500/30 p-5" style="background:rgba(0,0,0,0.55)">
        <p id="gate-success-label" class="text-xs uppercase tracking-widest text-green-400 mb-1"></p>
        <p id="gate-success-name" class="font-semibold text-cream text-lg"></p>
        <p id="gate-success-email" class="text-sm text-cream/50"></p>
        <p id="gate-success-category" class="text-xs text-gold/70 mt-1"></p>
    </div>

    {{-- Blocked card --}}
    <div id="gate-blocked" class="hidden mt-4 rounded-2xl border border-red-500/40 p-5" style="background:rgba(40,0,0,0.6)">
        <p class="text-xs uppercase tracking-widest text-red-400 mb-1">⛔ Ditolak — Sudah Di Dalam</p>
        <p id="gate-blocked-name" class="font-semibold text-cream text-lg"></p>
        <p id="gate-blocked-email" class="text-sm text-cream/50"></p>
        <p id="gate-blocked-time" class="text-xs text-red-300/70 mt-1"></p>
    </div>

    {{-- Manual Verification --}}
    <div class="mt-8">
        <h2 class="font-semibold text-cream text-lg">Manual Verification</h2>
        <p class="mt-1 text-xs text-cream/45">Search by name, email, or NIK to verify and check in without wristband scan.</p>
        <div class="mt-4 flex gap-2">
            <input id="manual-query" type="text" class="form-input flex-1 text-sm" placeholder="Name, email, or NIK…" autocomplete="off">
            <button type="button" onclick="manualSearch()" class="rounded-full bg-gold px-5 font-semibold text-olive text-sm">Search</button>
        </div>
        <p id="manual-msg" class="mt-2 text-sm font-semibold min-h-5"></p>

        {{-- Search result card --}}
        <div id="manual-result" class="hidden mt-4 rounded-2xl border border-cream/15 p-5 space-y-4" style="background:rgba(0,0,0,0.5)">
            <div>
                <p id="mr-name" class="font-semibold text-cream text-lg"></p>
                <p id="mr-email" class="text-sm text-cream/50"></p>
                <p id="mr-nik" class="text-xs text-cream/35 mt-0.5"></p>
            </div>
            <div class="grid grid-cols-3 gap-3 text-center text-xs">
                <div class="rounded-xl border border-cream/10 p-3">
                    <p class="text-cream/40 mb-1">Ticket</p>
                    <p id="mr-ticket-status" class="font-semibold"></p>
                    <p id="mr-ticket-category" class="text-cream/40 mt-0.5 text-xs"></p>
                </div>
                <div class="rounded-xl border border-cream/10 p-3">
                    <p class="text-cream/40 mb-1">QR Code</p>
                    <p id="mr-qr-status" class="font-semibold"></p>
                </div>
                <div class="rounded-xl border border-cream/10 p-3">
                    <p class="text-cream/40 mb-1">Wristband</p>
                    <p id="mr-wb-status" class="font-semibold"></p>
                </div>
            </div>
            <p id="mr-last-checkin" class="text-xs text-cream/40"></p>
            <div class="flex gap-3">
                <button id="mr-btn-in"  type="button" onclick="manualCheckIn('in')"  style="flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:#15803d;color:#fff">Check In</button>
                <button id="mr-btn-out" type="button" onclick="manualCheckIn('out')" style="flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:#b91c1c;color:#fff">Check Out</button>
            </div>
            <div id="mr-action-result" class="hidden rounded-xl p-3 text-sm font-semibold text-center"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let _direction = 'in';
let _stream = null;
let _raf = null;
let _processing = false;
const _canvas = document.createElement('canvas');
const _ctx = _canvas.getContext('2d');
const _video = document.getElementById('gate-video');

function setDirection(dir) {
    _direction = dir;
    document.getElementById('btn-in').style.cssText  = dir === 'in'  ? 'flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:#16a34a;color:#fff' : 'flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:rgba(255,255,255,0.08);color:rgba(244,236,215,0.5);border:1px solid rgba(255,255,255,0.1)';
    document.getElementById('btn-out').style.cssText = dir === 'out' ? 'flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:#b91c1c;color:#fff' : 'flex:1;border-radius:9999px;padding:0.75rem;font-weight:600;font-size:0.875rem;background:rgba(255,255,255,0.08);color:rgba(244,236,215,0.5);border:1px solid rgba(255,255,255,0.1)';
}

function startCamera() {
    if (!navigator.mediaDevices?.getUserMedia) return;
    navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false })
        .then(stream => {
            _stream = stream;
            _video.srcObject = stream;
            _video.play();
            document.getElementById('gate-cam-placeholder').classList.add('hidden');
            document.getElementById('gate-scan-frame').classList.remove('hidden');
            scanLoop();
        }).catch(() => {
            document.getElementById('gate-cam-placeholder').querySelector('span').textContent = 'Kamera tidak tersedia';
        });
}

function stopCamera() {
    if (_raf) { cancelAnimationFrame(_raf); _raf = null; }
    if (_stream) { _stream.getTracks().forEach(t => t.stop()); _stream = null; }
    _video.srcObject = null;
}

function scanLoop() {
    if (!_stream || _processing) { _raf = requestAnimationFrame(scanLoop); return; }
    if (_video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA && _video.videoWidth > 0) {
        _canvas.width = _video.videoWidth; _canvas.height = _video.videoHeight;
        _ctx.drawImage(_video, 0, 0);
        const img = _ctx.getImageData(0, 0, _canvas.width, _canvas.height);
        const code = jsQR(img.data, img.width, img.height, { inversionAttempts: 'dontInvert' });
        if (code?.data) { processScan(code.data); return; }
    }
    _raf = requestAnimationFrame(scanLoop);
}

async function processScan(qr) {
    if (!qr || _processing) return;
    _processing = true;
    const msg = document.getElementById('gate-msg');
    msg.style.color = '#d7bd72'; msg.textContent = 'Memproses…';
    document.getElementById('gate-success').classList.add('hidden');
    document.getElementById('gate-blocked').classList.add('hidden');
    document.getElementById('gate-qr').value = '';
    try {
        const r = await fetch('{{ route('admin.gate.scan') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ wristband_qr: qr, direction: _direction })
        });
        const d = await r.json();
        msg.textContent = '';
        if (d.success) {
            document.getElementById('gate-success-label').textContent = d.direction === 'in' ? '✓ Check In' : '✓ Check Out';
            document.getElementById('gate-success-label').style.color = d.direction === 'in' ? '#86efac' : '#93c5fd';
            document.getElementById('gate-success-name').textContent = d.user;
            document.getElementById('gate-success-email').textContent = d.email;
            document.getElementById('gate-success-category').textContent = d.category;
            document.getElementById('gate-success').classList.remove('hidden');
        } else if (d.blocked) {
            document.getElementById('gate-blocked-name').textContent = d.user;
            document.getElementById('gate-blocked-email').textContent = d.email;
            document.getElementById('gate-blocked-time').textContent = 'Check-in terakhir: ' + d.last_in;
            document.getElementById('gate-blocked').classList.remove('hidden');
        } else {
            msg.style.color = '#f87171'; msg.textContent = '⚠ ' + d.message;
        }
    } catch { msg.style.color = '#f87171'; msg.textContent = 'Error.'; }
    finally {
        const showed = !document.getElementById('gate-success').classList.contains('hidden') ||
                       !document.getElementById('gate-blocked').classList.contains('hidden');
        const delay = showed ? 2000 : 1200;
        setTimeout(() => {
            document.getElementById('gate-success').classList.add('hidden');
            document.getElementById('gate-blocked').classList.add('hidden');
            msg.textContent = '';
            _processing = false;
            scanLoop();
        }, delay);
    }
}

document.getElementById('gate-qr').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); processScan(e.target.value.trim()); }
});
document.getElementById('manual-query').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); manualSearch(); }
});

let _manualTicketId = null;

function setManualBtns(enabled) {
    const btnIn  = document.getElementById('mr-btn-in');
    const btnOut = document.getElementById('mr-btn-out');
    btnIn.disabled  = !enabled;
    btnOut.disabled = !enabled;
    const opacity = enabled ? '1' : '0.35';
    const cursor  = enabled ? 'pointer' : 'not-allowed';
    btnIn.style.opacity  = btnOut.style.opacity  = opacity;
    btnIn.style.cursor   = btnOut.style.cursor   = cursor;
}

async function manualSearch() {
    const q = document.getElementById('manual-query').value.trim();
    if (!q) return;
    const msg = document.getElementById('manual-msg');
    msg.style.color = '#d7bd72'; msg.textContent = 'Mencari…';
    document.getElementById('manual-result').classList.add('hidden');
    _manualTicketId = null;
    try {
        const r = await fetch('{{ route('admin.gate.search') }}?query=' + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        });
        const d = await r.json();
        msg.textContent = '';
        if (!d.found) { msg.style.color = '#f87171'; msg.textContent = d.message || 'Tidak ditemukan.'; return; }

        document.getElementById('mr-name').textContent  = d.user.name;
        document.getElementById('mr-email').textContent = d.user.email;
        document.getElementById('mr-nik').textContent   = d.user.nik ? 'NIK: ' + d.user.nik : '';

        if (d.ticket) {
            _manualTicketId = d.ticket.id;
            // Derive current state from last check-in direction, not raw DB status
            let stateLabel, stateColor;
            if (!d.last_direction) {
                stateLabel = 'Belum masuk'; stateColor = '#fbbf24';
            } else if (d.last_direction === 'in') {
                stateLabel = 'Di dalam'; stateColor = '#86efac';
            } else {
                stateLabel = 'Sudah keluar'; stateColor = '#93c5fd';
            }
            document.getElementById('mr-ticket-status').textContent  = stateLabel;
            document.getElementById('mr-ticket-status').style.color  = stateColor;
            document.getElementById('mr-ticket-category').textContent = d.ticket.category || '';
            document.getElementById('mr-qr-status').textContent      = d.ticket.has_qr ? '✓ Ready' : '✗ None';
            document.getElementById('mr-qr-status').style.color      = d.ticket.has_qr ? '#86efac' : '#f87171';
        } else {
            document.getElementById('mr-ticket-status').textContent  = 'No ticket';
            document.getElementById('mr-ticket-status').style.color  = '#f87171';
            document.getElementById('mr-ticket-category').textContent = '';
            document.getElementById('mr-qr-status').textContent      = '—';
            document.getElementById('mr-qr-status').style.color      = '';
        }

        document.getElementById('mr-wb-status').textContent = d.wristband ? '✓ Linked' : '✗ None';
        document.getElementById('mr-wb-status').style.color = d.wristband ? '#86efac' : '#f87171';

        const lastEl = document.getElementById('mr-last-checkin');
        if (d.last_direction) {
            lastEl.textContent = 'Last: ' + d.last_direction + ' at ' + d.last_checkin_at;
        } else {
            lastEl.textContent = 'No check-in history';
        }

        document.getElementById('mr-action-result').classList.add('hidden');
        setManualBtns(!!_manualTicketId);
        document.getElementById('manual-result').classList.remove('hidden');
    } catch { msg.style.color = '#f87171'; msg.textContent = 'Error.'; }
}

async function manualCheckIn(dir) {
    if (!_manualTicketId) return;
    const res = document.getElementById('mr-action-result');
    setManualBtns(false);
    res.classList.add('hidden');
    document.getElementById('gate-success').classList.add('hidden');
    document.getElementById('gate-blocked').classList.add('hidden');
    try {
        const r = await fetch('{{ route('admin.gate.manual-checkin') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ ticket_id: _manualTicketId, direction: dir })
        });
        const d = await r.json();
        if (d.success) {
            document.getElementById('gate-success-label').textContent = d.direction === 'in' ? '✓ Check In' : '✓ Check Out';
            document.getElementById('gate-success-label').style.color = d.direction === 'in' ? '#86efac' : '#93c5fd';
            document.getElementById('gate-success-name').textContent = d.user;
            document.getElementById('gate-success-email').textContent = d.email;
            document.getElementById('gate-success-category').textContent = d.category;
            document.getElementById('gate-success').classList.remove('hidden');
            document.getElementById('gate-success').scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => manualSearch(), 1200);
        } else if (d.blocked) {
            document.getElementById('gate-blocked-name').textContent = d.user || '';
            document.getElementById('gate-blocked-email').textContent = d.email || '';
            document.getElementById('gate-blocked-time').textContent = d.last_in ? 'Check-in terakhir: ' + d.last_in : '';
            document.getElementById('gate-blocked').classList.remove('hidden');
            document.getElementById('gate-blocked').scrollIntoView({ behavior: 'smooth', block: 'center' });
            setManualBtns(true);
        } else {
            res.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-900/50 text-red-300';
            res.textContent = '⚠ ' + d.message;
            res.classList.remove('hidden');
            setManualBtns(true);
        }
    } catch {
        res.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-900/50 text-red-300';
        res.textContent = 'Error.'; res.classList.remove('hidden');
        btnIn.disabled = btnOut.disabled = false;
    }
}

window.addEventListener('pagehide', stopCamera);
startCamera();
</script>
@endsection
