@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl py-8 sm:py-12">
    <div class="mb-8 text-center">
        <p class="text-xs font-semibold uppercase tracking-[.28em] text-gold">Event Operations</p>
        <h1 class="mt-3 font-display text-5xl text-cream sm:text-6xl">QR Scanner</h1>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-cream/65">
            Link wristbands to tickets.
        </p>
    </div>

    {{-- Hidden check-in result + form (kept for scan.js compatibility) --}}
    <div id="scan-result" class="hidden" aria-hidden="true">
        <p id="result-heading"></p><p id="result-message"></p>
        <dl id="result-details" class="hidden"></dl>
    </div>

    <div id="wb-result" class="mb-4 hidden rounded-2xl border p-5" role="status" aria-live="polite">
        <p id="wb-result-heading" class="font-semibold"></p>
        <p id="wb-result-message" class="mt-1 text-sm"></p>
        <dl id="wb-result-details" class="mt-4 hidden grid-cols-1 gap-3 border-t border-current/10 pt-4 text-sm sm:grid-cols-2"></dl>
    </div>

    <div class="overflow-hidden rounded-3xl border border-gold/20 bg-olive/80 shadow-2xl shadow-black/20 backdrop-blur">

        {{-- Camera section (shared) --}}
        <div class="border-b border-cream/10 p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-cream">Camera scanner</h2>
                    <p class="mt-1 text-xs text-cream/50">Allow camera access when your browser asks.</p>
                </div>
                <span id="camera-status" class="rounded-full border border-cream/15 px-3 py-1 text-xs text-cream/60">Camera stopped</span>
            </div>

            <div class="relative mt-5 overflow-hidden rounded-2xl bg-black" style="aspect-ratio: 4 / 3;">
                <video id="qr-video" class="h-full w-full object-cover" autoplay muted playsinline></video>
                <div id="camera-placeholder" class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-6 text-center text-cream/55">
                    <svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3 7h3l2-3h8l2 3h3v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                    <span class="text-sm">Camera preview will appear here</span>
                </div>
                <div id="scan-frame" class="pointer-events-none absolute inset-[17%] hidden rounded-2xl border-2 border-gold shadow-[0_0_0_999px_rgba(0,0,0,.18)]"></div>
                <div id="scan-step-label" class="absolute bottom-3 left-0 right-0 hidden text-center text-xs font-semibold text-gold drop-shadow"></div>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <button id="start-camera" type="button" class="rounded-full bg-gold px-5 py-3 text-sm font-bold text-olive transition hover:bg-[#ead59b]">Start camera</button>
                <button id="stop-camera" type="button" class="rounded-full border border-cream/20 px-5 py-3 text-sm font-semibold text-cream transition hover:border-gold/60" disabled>Stop camera</button>
            </div>
            <p id="camera-help" class="mt-3 text-xs leading-5 text-cream/45">
                Camera scanning requires a supported browser and HTTPS (localhost is also allowed).
            </p>
        </div>

        {{-- Hidden check-in form (kept so scan.js can find its elements) --}}
        <form id="manual-scan-form" action="{{ route('admin.scan.check-in') }}" class="hidden" aria-hidden="true">
            @csrf
            <input id="qr-value" type="text">
            <button id="manual-submit" type="submit"></button>
        </form>

        {{-- Wristband Linking section --}}
        <div id="section-wristband" class="p-5 sm:p-7">
            <h2 class="text-lg font-semibold text-cream">Or enter codes manually</h2>
            <div class="mt-4 space-y-3">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-cream/55 mb-1">Step 1 — Ticket QR code</label>
                    <input id="wb-ticket" type="text" autocomplete="off" maxlength="512"
                        placeholder="Scan or type ticket code"
                        class="w-full rounded-xl border border-cream/15 bg-black/20 px-4 py-3 text-sm text-cream font-mono outline-none transition placeholder:text-cream/30 focus:border-gold">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-cream/55 mb-1">Step 2 — Wristband QR code</label>
                    <input id="wb-wristband" type="text" autocomplete="off" maxlength="128"
                        placeholder="Scan wristband QR"
                        class="w-full rounded-xl border border-cream/15 bg-black/20 px-4 py-3 text-sm text-cream font-mono outline-none transition placeholder:text-cream/30 focus:border-gold">
                </div>
                <button id="wb-submit" type="button" onclick="linkWristband()"
                    class="w-full rounded-xl border border-gold/50 px-5 py-3 text-sm font-bold text-gold transition hover:bg-gold/10">Link Wristband</button>
            </div>
        </div>

    </div>
    <p class="mt-5 text-center text-xs text-cream/40">Only authenticated accounts can access this page. Actions are recorded against the ticket.</p>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const WB_LINK_URL = '{{ route('admin.bazaar.wristband.link') }}';
// _wbStep is kept on window so scan.js module can read it

function updateStepLabel() {
    const lbl = document.getElementById('scan-step-label');
    if (window._scanMode === 'wristband') {
        lbl.textContent = window._wbStep === 'ticket' ? 'Scan ticket QR' : 'Scan wristband QR';
        lbl.classList.remove('hidden');
    } else {
        lbl.classList.add('hidden');
    }
}

// Wristband keyboard nav
document.getElementById('wb-ticket').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); document.getElementById('wb-wristband').focus(); }
});
document.getElementById('wb-wristband').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); linkWristband(); }
});

async function linkWristband() {
    const ticket   = document.getElementById('wb-ticket').value.trim();
    const wristband = document.getElementById('wb-wristband').value.trim();
    const btn = document.getElementById('wb-submit');
    if (!ticket || !wristband) {
        showWbResult(false, 'Isi kedua field terlebih dahulu.', null);
        return;
    }
    btn.disabled = true; btn.textContent = 'Menghubungkan…';
    try {
        const r = await fetch(WB_LINK_URL, {
            method: 'POST',
            headers: { 'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF },
            body: JSON.stringify({ ticket_code: ticket, wristband_qr: wristband }),
        });
        const d = await r.json();
        if (d.success) {
            showWbResult(true, d.message, { 'Attendee': d.ticket?.user, 'Email': d.ticket?.email, 'Ticket code': d.ticket?.code, 'Wristband QR': d.wristband_qr });
            document.getElementById('wb-ticket').value = '';
            document.getElementById('wb-wristband').value = '';
            window._wbStep = 'ticket';
            updateStepLabel();
        } else {
            showWbResult(false, d.message || 'Gagal menghubungkan.', null);
        }
    } catch {
        showWbResult(false, 'Network error. Coba lagi.', null);
    } finally {
        btn.disabled = false; btn.textContent = 'Link Wristband';
    }
}

function showWbResult(success, message, details) {
    const box = document.getElementById('wb-result');
    const heading = document.getElementById('wb-result-heading');
    const msg = document.getElementById('wb-result-message');
    const dl = document.getElementById('wb-result-details');
    box.className = 'mb-4 rounded-2xl border p-5';
    box.classList.add(...(success
        ? ['border-emerald-400/40','bg-emerald-400/10','text-emerald-100']
        : ['border-rose-400/40','bg-rose-400/10','text-rose-100']));
    box.classList.remove('hidden');
    heading.textContent = success ? '✓ Wristband linked' : '✗ Gagal';
    msg.textContent = message;
    dl.replaceChildren();
    if (details) {
        Object.entries(details).forEach(([label, value]) => {
            if (!value) return;
            const w = document.createElement('div');
            const dt = document.createElement('dt'); dt.className='text-xs opacity-60'; dt.textContent=label;
            const dd = document.createElement('dd'); dd.className='mt-1 break-all font-medium font-mono text-xs'; dd.textContent=value;
            w.append(dt,dd); dl.append(w);
        });
        dl.classList.remove('hidden');
    } else { dl.classList.add('hidden'); }
}

window._scanMode = 'wristband';
window._wbStep = 'ticket';
window.updateStepLabel = updateStepLabel;
window.linkWristband = linkWristband;
</script>
@endsection
