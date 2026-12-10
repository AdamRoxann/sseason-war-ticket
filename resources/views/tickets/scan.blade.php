@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl py-8 sm:py-12">
    <div class="mb-8 text-center">
        <p class="text-xs font-semibold uppercase tracking-[.28em] text-gold">Event Operations</p>
        <h1 class="mt-3 font-display text-5xl text-cream sm:text-6xl">Helpdesk & Regist</h1>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-cream/65">
            Link wristbands to tickets. Search attendees manually.
        </p>
    </div>

    {{-- Hidden check-in result + form (kept for scan.js compatibility) --}}
    <div id="scan-result" class="hidden" aria-hidden="true">
        <p id="result-heading"></p><p id="result-message"></p>
        <dl id="result-details" class="hidden"></dl>
    </div>

    <div class="overflow-hidden rounded-3xl border border-gold/20 bg-olive/80 shadow-2xl shadow-black/20 backdrop-blur">

        {{-- Camera section --}}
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

            {{-- Wristband link result --}}
            <div id="wb-result" class="mt-4 hidden rounded-2xl border p-5" role="status" aria-live="polite">
                <p id="wb-result-heading" class="font-semibold"></p>
                <p id="wb-result-message" class="mt-1 text-sm"></p>
                <dl id="wb-result-details" class="mt-4 hidden grid-cols-1 gap-3 border-t border-current/10 pt-4 text-sm sm:grid-cols-2"></dl>
            </div>
        </div>

        {{-- Hidden check-in form (kept so scan.js can find its elements) --}}
        <form id="manual-scan-form" action="{{ route('admin.scan.check-in') }}" class="hidden" aria-hidden="true">
            @csrf
            <input id="qr-value" type="text">
            <button id="manual-submit" type="submit"></button>
        </form>

        {{-- Wristband Linking section --}}
        <div id="section-wristband" class="p-5 sm:p-7">
            <h2 class="text-lg font-semibold text-cream">Link wristband</h2>
            <div class="mt-4 space-y-3">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-cream/55 mb-1">Step 1 — Ticket QR code</label>
                    <input id="wb-ticket" type="text" autocomplete="off" maxlength="512"
                        placeholder="Scan or type ticket code"
                        class="w-full rounded-xl border border-cream/15 bg-black/20 px-4 py-3 text-sm text-cream font-mono outline-none transition placeholder:text-cream/30 focus:border-gold">
                </div>

                {{-- Ticket info panel (shows after step 1) --}}
                <div id="wb-ticket-info" class="hidden rounded-xl border border-gold/30 bg-gold/5 px-4 py-3">
                    <p id="wti-category" class="text-sm font-bold text-gold"></p>
                    <p id="wti-name" class="mt-0.5 text-xs text-cream/70"></p>
                    <p id="wti-wristband" class="mt-1 text-xs font-semibold"></p>
                </div>
                <div id="wb-ticket-error" class="hidden rounded-xl border border-rose-400/30 bg-rose-400/5 px-4 py-2 text-xs text-rose-300"></div>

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

        {{-- Manual Search section (toggle) --}}
        <div class="border-t border-cream/10">
            <button type="button" onclick="toggleManualSearch()"
                class="flex w-full items-center justify-between p-5 sm:px-7 sm:py-5 text-left">
                <div>
                    <h2 class="text-lg font-semibold text-cream">Manual search</h2>
                    <p class="mt-0.5 text-xs text-cream/45">Search by name, email, or NIK.</p>
                </div>
                <span id="hd-toggle-icon" style="font-size:1.25rem;color:rgba(215,189,114,0.6);transition:transform 0.2s">▸</span>
            </button>

            <div id="hd-panel" class="hidden px-5 pb-5 sm:px-7 sm:pb-7 space-y-3">
            <div class="flex gap-2">
                <input id="hd-query" type="text" autocomplete="off"
                    placeholder="Name, email, or NIK…"
                    class="form-input flex-1 text-sm">
                <button type="button" onclick="hdSearch()"
                    class="rounded-full bg-gold px-5 font-semibold text-olive text-sm">Search</button>
            </div>
            <p id="hd-msg" class="text-sm font-semibold min-h-5"></p>

            <div id="hd-result" class="hidden rounded-2xl border border-cream/15 p-5 space-y-4" style="background:rgba(0,0,0,0.4)">
                {{-- Name / email --}}
                <div>
                    <p id="hd-name" class="font-semibold text-cream text-base"></p>
                    <p id="hd-email" class="text-sm text-cream/50"></p>
                    <p id="hd-nik" class="text-xs text-cream/35 mt-0.5"></p>
                </div>

                {{-- Category (prominent) --}}
                <div id="hd-category-row" class="hidden rounded-xl border border-gold/30 bg-gold/5 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gold/55 mb-0.5">Tier / Kategori</p>
                    <p id="hd-category" class="text-base font-bold text-gold"></p>
                </div>

                {{-- Status grid --}}
                <div class="grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="rounded-xl border border-cream/10 p-3">
                        <p class="text-cream/40 mb-1">Status</p>
                        <p id="hd-ticket-status" class="font-semibold"></p>
                    </div>
                    <div class="rounded-xl border border-cream/10 p-3">
                        <p class="text-cream/40 mb-1">QR Code</p>
                        <p id="hd-qr-status" class="font-semibold"></p>
                    </div>
                    <div class="rounded-xl border border-cream/10 p-3">
                        <p class="text-cream/40 mb-1">Wristband</p>
                        <p id="hd-wb-status" class="font-semibold"></p>
                    </div>
                </div>

                {{-- Link wristband (shown only when no wristband linked) --}}
                <div id="hd-link-section" class="hidden space-y-2 border-t border-cream/10 pt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-cream/50">Link Wristband</p>
                    <div class="flex gap-2">
                        <input id="hd-wb-input" type="text" autocomplete="off" maxlength="128"
                            placeholder="Type wristband QR"
                            class="min-w-0 flex-1 rounded-xl border border-cream/15 bg-black/20 px-3 py-2.5 text-sm text-cream font-mono outline-none transition placeholder:text-cream/30 focus:border-gold">
                        <button type="button" onclick="hdLinkWristband()"
                            style="border-radius:9999px;padding:0.5rem 1rem;background:#d7bd72;color:#1a1a0e;font-size:0.8rem;font-weight:700;border:none;cursor:pointer;flex-shrink:0">Link</button>
                        <button type="button" onclick="hdScanWristband()"
                            style="border-radius:9999px;padding:0.5rem 1rem;background:rgba(215,189,114,0.12);color:#d7bd72;font-size:0.8rem;font-weight:700;border:1px solid rgba(215,189,114,0.35);cursor:pointer;flex-shrink:0">📷</button>
                    </div>
                    <p id="hd-link-msg" class="text-xs font-semibold min-h-4"></p>
                </div>

                <p id="hd-last-checkin" class="text-xs text-cream/40"></p>
            </div>
            </div>{{-- /hd-panel --}}
        </div>

    </div>

    {{-- ══════════════ Manual Registration ══════════════ --}}
    <div class="mt-6 overflow-hidden rounded-3xl border border-gold/20 bg-olive/80 shadow-2xl shadow-black/20 backdrop-blur">
        <button type="button" onclick="toggleManualReg()"
            class="flex w-full items-center justify-between p-5 sm:px-7 sm:py-5 text-left">
            <div>
                <h2 class="text-lg font-semibold text-cream">Manual Registration</h2>
                <p class="mt-0.5 text-xs text-cream/45">Register a new attendee on-site, then link wristband.</p>
            </div>
            <span id="mr-toggle-icon" style="font-size:1.25rem;color:rgba(215,189,114,0.6);transition:transform 0.2s">▸</span>
        </button>

        <div id="mr-panel" class="hidden border-t border-cream/10 p-5 sm:p-7 space-y-5">

            {{-- Form --}}
            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-xs font-medium uppercase tracking-wider text-cream/55">Nama lengkap <span style="color:#f87171">*</span></label>
                    <input id="mr-name" type="text" autocomplete="off" class="form-input w-full" placeholder="Nama pengunjung">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium uppercase tracking-wider text-cream/55">Email <span class="text-cream/35">(opsional)</span></label>
                    <input id="mr-email" type="email" autocomplete="off" class="form-input w-full" placeholder="email@example.com">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-cream/55">NIK <span class="text-cream/35">(opsional)</span></label>
                        <span id="mr-nik-count" class="text-xs font-mono" style="color:rgba(244,236,215,0.3)">0 / 16</span>
                    </div>
                    <input id="mr-nik" type="text" inputmode="numeric" maxlength="16" autocomplete="off"
                        class="form-input w-full font-mono" placeholder="16 digit NIK"
                        oninput="document.getElementById('mr-nik-count').textContent=this.value.length+' / 16';document.getElementById('mr-nik-count').style.color=this.value.length===16?'#86efac':'rgba(244,236,215,0.3)'">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium uppercase tracking-wider text-cream/55">Tier <span style="color:#f87171">*</span></label>
                    <select id="mr-category" class="form-input w-full text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @if(stripos($cat->name, 'bazaar') !== false || stripos($cat->calling ?? '', 'bazaar') !== false) selected @endif>{{ $cat->calling ? $cat->calling . ' — ' . $cat->name : $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- KTP Camera --}}
                <div>
                    <label class="mb-1 block text-xs font-medium uppercase tracking-wider text-cream/55">Foto KTP <span class="text-cream/35">(opsional)</span></label>
                    <div id="mr-ktp-idle">
                        <button type="button" onclick="startKtpCamera()"
                            style="border-radius:9999px;padding:0.5rem 1.25rem;font-size:0.8rem;font-weight:600;background:rgba(215,189,114,0.12);color:#d7bd72;border:1px solid rgba(215,189,114,0.35);cursor:pointer">
                            📷 Ambil foto KTP
                        </button>
                    </div>
                    <div id="mr-ktp-camera" class="hidden mt-2 space-y-2">
                        <div class="relative overflow-hidden rounded-xl bg-black" style="aspect-ratio:4/3;max-height:220px">
                            <video id="ktp-video" class="h-full w-full object-cover" autoplay muted playsinline></video>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" onclick="captureKtp()"
                                style="flex:1;border-radius:9999px;padding:0.5rem 1rem;font-size:0.8rem;font-weight:600;background:#16a34a;color:#fff;cursor:pointer">
                                📸 Ambil
                            </button>
                            <button type="button" onclick="stopKtpCamera()"
                                style="border-radius:9999px;padding:0.5rem 1rem;font-size:0.8rem;font-weight:600;background:rgba(255,255,255,0.07);color:rgba(244,236,215,0.5);border:1px solid rgba(255,255,255,0.1);cursor:pointer">
                                Batal
                            </button>
                        </div>
                    </div>
                    <div id="mr-ktp-preview" class="hidden mt-2 space-y-2">
                        <img id="mr-ktp-img" class="w-full rounded-xl object-contain border border-cream/10" style="max-height:160px">
                        <button type="button" onclick="clearKtp()"
                            style="border-radius:9999px;padding:0.4rem 1rem;font-size:0.75rem;font-weight:600;background:rgba(255,255,255,0.07);color:rgba(244,236,215,0.5);border:1px solid rgba(255,255,255,0.1);cursor:pointer">
                            ✕ Hapus foto
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" onclick="submitManualReg()"
                id="mr-submit"
                style="width:100%;border-radius:0.75rem;padding:0.875rem;font-weight:700;font-size:0.95rem;background:#d7bd72;color:#1a1a0e;cursor:pointer">
                Daftarkan Peserta
            </button>
            <p id="mr-msg" class="text-sm font-semibold min-h-5"></p>

            {{-- Success: wristband link step --}}
            <div id="mr-success" class="hidden rounded-2xl border border-green-500/30 p-5 space-y-4" style="background:rgba(0,0,0,0.5)">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-green-400 mb-1">✓ Peserta terdaftar</p>
                        <p id="mr-success-name" class="font-semibold text-cream text-lg"></p>
                        <p id="mr-success-category" class="text-xs text-gold/70 mt-0.5"></p>
                        <p id="mr-success-code" class="font-mono text-xs text-cream/40 mt-1 break-all"></p>
                    </div>
                    <button type="button" onclick="resetManualReg()"
                        style="flex-shrink:0;border-radius:9999px;padding:0.6rem 1.1rem;font-size:0.8rem;font-weight:700;background:#d7bd72;color:#1a1a0e;border:none;cursor:pointer;white-space:nowrap">
                        Next →
                    </button>
                </div>

                {{-- Ticket QR for another device to scan --}}
                <div class="flex flex-col items-center rounded-xl border border-gold/20 py-5 px-4 space-y-2" style="background:rgba(255,255,255,0.03)">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gold/60 mb-1">Ticket QR — scan untuk hubungkan wristband</p>
                    <img id="mr-ticket-qr" alt="Ticket QR" style="border-radius:0.75rem;background:#fff;padding:12px;width:200px;height:200px;display:none">
                    <p class="text-xs text-cream/30 text-center">Gunakan scanner di device lain → Step 1 Ticket QR</p>
                </div>

                <div class="border-t border-cream/10 pt-4 space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-cream/50">Link Wristband</p>
                    <div class="flex gap-2">
                        <input id="mr-wb-input" type="text" autocomplete="off" maxlength="128"
                            placeholder="Scan atau ketik wristband QR"
                            class="min-w-0 flex-1 rounded-xl border border-cream/15 bg-black/20 px-3 py-2.5 text-sm text-cream font-mono outline-none transition placeholder:text-cream/30 focus:border-gold">
                        <button type="button" onclick="mrLinkWristband()"
                            style="border-radius:9999px;padding:0.5rem 1rem;background:#d7bd72;color:#1a1a0e;font-size:0.8rem;font-weight:700;border:none;cursor:pointer;flex-shrink:0">Link</button>
                        <button type="button" onclick="mrScanWristband()"
                            style="border-radius:9999px;padding:0.5rem 1rem;background:rgba(215,189,114,0.12);color:#d7bd72;font-size:0.8rem;font-weight:700;border:1px solid rgba(215,189,114,0.35);cursor:pointer;flex-shrink:0">📷</button>
                    </div>
                    <p id="mr-wb-msg" class="text-xs font-semibold min-h-4"></p>
                </div>
            </div>

        </div>
    </div>

    <p class="mt-5 text-center text-xs text-cream/40">Only authenticated accounts can access this page. Actions are recorded against the ticket.</p>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const WB_LINK_URL   = '{{ route('admin.bazaar.wristband.link') }}';
const WB_LOOKUP_URL = '{{ route('admin.bazaar.wristband.lookup') }}';
const HD_SEARCH_URL = '{{ route('admin.gate.search') }}';

function updateStepLabel() {
    const lbl = document.getElementById('scan-step-label');
    if (window._scanMode === 'wristband') {
        lbl.textContent = window._wbStep === 'ticket' ? 'Scan ticket QR' : 'Scan wristband QR';
        lbl.classList.remove('hidden');
    } else {
        lbl.classList.add('hidden');
    }
}

// ── Ticket lookup (after step 1) ─────────────────────────────────────────────
async function lookupTicket(code) {
    const info  = document.getElementById('wb-ticket-info');
    const errEl = document.getElementById('wb-ticket-error');
    info.classList.add('hidden');
    errEl.classList.add('hidden');
    if (!code) return;
    try {
        const r = await fetch(WB_LOOKUP_URL + '?ticket_code=' + encodeURIComponent(code), {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        });
        const d = await r.json();
        if (d.found) {
            document.getElementById('wti-category').textContent  = d.category || '—';
            document.getElementById('wti-name').textContent      = d.name + (d.email ? ' · ' + d.email : '');
            const wbEl = document.getElementById('wti-wristband');
            if (d.wristband) {
                wbEl.textContent  = '⚠ Wristband sudah terhubung: ' + d.wristband;
                wbEl.style.color  = '#fbbf24';
            } else {
                wbEl.textContent = '✓ Belum ada wristband';
                wbEl.style.color = '#86efac';
            }
            info.classList.remove('hidden');
            document.getElementById('wb-wristband').focus();
        } else {
            errEl.textContent = d.message || 'Tiket tidak ditemukan.';
            errEl.classList.remove('hidden');
        }
    } catch {
        errEl.textContent = 'Network error.';
        errEl.classList.remove('hidden');
    }
}

// Keyboard nav for wristband fields
document.getElementById('wb-ticket').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); lookupTicket(this.value.trim()); }
});
document.getElementById('wb-ticket').addEventListener('blur', function() {
    if (this.value.trim()) lookupTicket(this.value.trim());
});
document.getElementById('wb-wristband').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); linkWristband(); }
});

// Called by scan.js after camera scans ticket QR in step 1
window.onWbTicketScanned = lookupTicket;

async function linkWristband() {
    const ticket    = document.getElementById('wb-ticket').value.trim();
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
            document.getElementById('wb-ticket-info').classList.add('hidden');
            document.getElementById('wb-ticket-error').classList.add('hidden');
            window._wbStep = 'ticket';
            updateStepLabel();
            if (typeof window._hdScanCallback === 'function') { window._hdScanCallback(); window._hdScanCallback = null; }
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

// ── Manual search ─────────────────────────────────────────────────────────────
let _hdTicketCode = null;
let _hdOpen = false;

function toggleManualSearch() {
    _hdOpen = !_hdOpen;
    document.getElementById('hd-panel').classList.toggle('hidden', !_hdOpen);
    document.getElementById('hd-toggle-icon').style.transform = _hdOpen ? 'rotate(90deg)' : 'rotate(0deg)';
    if (_hdOpen) setTimeout(() => document.getElementById('hd-query').focus(), 50);
}

document.getElementById('hd-query').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); hdSearch(); }
});
document.getElementById('hd-wb-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); hdLinkWristband(); }
});

async function hdSearch() {
    const q = document.getElementById('hd-query').value.trim();
    if (!q) return;
    const msg = document.getElementById('hd-msg');
    msg.style.color = '#d7bd72'; msg.textContent = 'Mencari…';
    document.getElementById('hd-result').classList.add('hidden');
    _hdTicketCode = null;
    try {
        const r = await fetch(HD_SEARCH_URL + '?query=' + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        });
        const d = await r.json();
        msg.textContent = '';
        if (!d.found) { msg.style.color = '#f87171'; msg.textContent = d.message || 'Tidak ditemukan.'; return; }

        document.getElementById('hd-name').textContent  = d.user.name;
        document.getElementById('hd-email').textContent = d.user.email;
        document.getElementById('hd-nik').textContent   = d.user.nik ? 'NIK: ' + d.user.nik : '';

        if (d.ticket) {
            _hdTicketCode = d.ticket.code;

            // Category — prominent
            const catRow = document.getElementById('hd-category-row');
            if (d.ticket.category) {
                document.getElementById('hd-category').textContent = d.ticket.category;
                catRow.classList.remove('hidden');
            } else {
                catRow.classList.add('hidden');
            }

            let stateLabel, stateColor;
            if (!d.last_direction)              { stateLabel = 'Belum masuk';  stateColor = '#fbbf24'; }
            else if (d.last_direction === 'in') { stateLabel = 'Di dalam';    stateColor = '#86efac'; }
            else                                { stateLabel = 'Sudah keluar'; stateColor = '#93c5fd'; }
            document.getElementById('hd-ticket-status').textContent = stateLabel;
            document.getElementById('hd-ticket-status').style.color = stateColor;
            document.getElementById('hd-qr-status').textContent     = d.ticket.has_qr ? '✓ Ready' : '✗ None';
            document.getElementById('hd-qr-status').style.color     = d.ticket.has_qr ? '#86efac' : '#f87171';
        } else {
            _hdTicketCode = null;
            document.getElementById('hd-category-row').classList.add('hidden');
            document.getElementById('hd-ticket-status').textContent = 'No ticket';
            document.getElementById('hd-ticket-status').style.color = '#f87171';
            document.getElementById('hd-qr-status').textContent     = '—';
            document.getElementById('hd-qr-status').style.color     = '';
        }

        const hasWristband = !!d.wristband;
        document.getElementById('hd-wb-status').textContent = hasWristband ? '✓ Linked' : '✗ None';
        document.getElementById('hd-wb-status').style.color = hasWristband ? '#86efac' : '#f87171';

        // Show link section only when ticket exists and no wristband yet
        const linkSection = document.getElementById('hd-link-section');
        if (_hdTicketCode && !hasWristband) {
            document.getElementById('hd-wb-input').value = '';
            document.getElementById('hd-link-msg').textContent = '';
            linkSection.classList.remove('hidden');
        } else {
            linkSection.classList.add('hidden');
        }

        const lastEl = document.getElementById('hd-last-checkin');
        lastEl.textContent = d.last_direction
            ? 'Last: ' + d.last_direction + ' at ' + d.last_checkin_at
            : 'No check-in history';

        document.getElementById('hd-result').classList.remove('hidden');
    } catch { msg.style.color = '#f87171'; msg.textContent = 'Error.'; }
}

async function hdLinkWristband() {
    const wristbandQr = document.getElementById('hd-wb-input').value.trim();
    const msgEl = document.getElementById('hd-link-msg');
    if (!_hdTicketCode || !wristbandQr) {
        msgEl.style.color = '#f87171'; msgEl.textContent = 'Scan atau masukkan wristband QR terlebih dahulu.';
        return;
    }
    msgEl.style.color = '#d7bd72'; msgEl.textContent = 'Menghubungkan…';
    try {
        const r = await fetch(WB_LINK_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ ticket_code: _hdTicketCode, wristband_qr: wristbandQr }),
        });
        const d = await r.json();
        if (d.success) {
            msgEl.style.color = '#86efac'; msgEl.textContent = '✓ ' + d.message;
            document.getElementById('hd-wb-status').textContent = '✓ Linked';
            document.getElementById('hd-wb-status').style.color = '#86efac';
            document.getElementById('hd-link-section').classList.add('hidden');
            showWbResult(true, d.message, { 'Attendee': d.ticket?.user, 'Ticket code': d.ticket?.code, 'Wristband QR': d.wristband_qr });
        } else {
            msgEl.style.color = '#f87171'; msgEl.textContent = '✗ ' + (d.message || 'Gagal.');
        }
    } catch {
        msgEl.style.color = '#f87171'; msgEl.textContent = 'Network error.';
    }
}

function hdScanWristband() {
    if (!_hdTicketCode) return;
    // Pre-fill the wristband-link section at the top with this ticket
    document.getElementById('wb-ticket').value = _hdTicketCode;
    document.getElementById('wb-wristband').value = '';
    document.getElementById('wb-ticket-info').classList.add('hidden');
    document.getElementById('wb-ticket-error').classList.add('hidden');
    window._wbStep = 'wristband';
    updateStepLabel();
    // Start camera if not running
    const startBtn = document.getElementById('start-camera');
    if (!startBtn.disabled) startBtn.click();
    // Scroll to camera
    document.querySelector('.overflow-hidden.rounded-3xl').scrollIntoView({ behavior: 'smooth', block: 'start' });
    // After linking via camera, refresh the search result
    window._hdScanCallback = function() { hdSearch(); };
}

window._scanMode = 'wristband';
window._wbStep = 'ticket';
window.updateStepLabel = updateStepLabel;
window.linkWristband = linkWristband;

// ── Manual Registration ───────────────────────────────────────────────────────
let _mrOpen      = false;
let _mrKtpStream = null;
let _mrKtpImage  = null;
let _mrTicketCode = null;

function toggleManualReg() {
    _mrOpen = !_mrOpen;
    document.getElementById('mr-panel').classList.toggle('hidden', !_mrOpen);
    document.getElementById('mr-toggle-icon').style.transform = _mrOpen ? 'rotate(90deg)' : 'rotate(0deg)';
}

function startKtpCamera() {
    if (!navigator.mediaDevices?.getUserMedia) return;
    navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false })
        .then(stream => {
            _mrKtpStream = stream;
            const video = document.getElementById('ktp-video');
            video.srcObject = stream;
            video.play();
            document.getElementById('mr-ktp-idle').classList.add('hidden');
            document.getElementById('mr-ktp-camera').classList.remove('hidden');
        }).catch(() => {
            alert('Kamera tidak tersedia.');
        });
}

function stopKtpCamera() {
    if (_mrKtpStream) { _mrKtpStream.getTracks().forEach(t => t.stop()); _mrKtpStream = null; }
    document.getElementById('ktp-video').srcObject = null;
    document.getElementById('mr-ktp-camera').classList.add('hidden');
    document.getElementById('mr-ktp-idle').classList.remove('hidden');
}

function captureKtp() {
    const video = document.getElementById('ktp-video');
    const canvas = document.createElement('canvas');
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    _mrKtpImage = canvas.toDataURL('image/jpeg', 0.85);
    document.getElementById('mr-ktp-img').src = _mrKtpImage;
    stopKtpCamera();
    document.getElementById('mr-ktp-preview').classList.remove('hidden');
    document.getElementById('mr-ktp-idle').classList.add('hidden');
}

function clearKtp() {
    _mrKtpImage = null;
    document.getElementById('mr-ktp-preview').classList.add('hidden');
    document.getElementById('mr-ktp-idle').classList.remove('hidden');
}

async function submitManualReg() {
    const name  = document.getElementById('mr-name').value.trim();
    const email = document.getElementById('mr-email').value.trim();
    const nik   = document.getElementById('mr-nik').value.trim();
    const catId = document.getElementById('mr-category').value;
    const msg   = document.getElementById('mr-msg');

    if (!name) { msg.style.color = '#f87171'; msg.textContent = 'Nama wajib diisi.'; return; }
    if (nik && nik.length !== 16) { msg.style.color = '#f87171'; msg.textContent = 'NIK harus 16 digit.'; return; }

    const btn = document.getElementById('mr-submit');
    btn.disabled = true; btn.textContent = 'Mendaftarkan…';
    msg.style.color = '#d7bd72'; msg.textContent = '';

    try {
        const r = await fetch('{{ route('admin.scan.manual-register') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ name, email: email || null, nik: nik || null, category_id: catId, ktp_image: _mrKtpImage }),
        });
        const text = await r.text();
        let d;
        try { d = JSON.parse(text); }
        catch { msg.style.color = '#f87171'; msg.textContent = 'Server error (HTTP ' + r.status + ')'; console.error('Response:', text.substring(0, 300)); btn.disabled = false; btn.textContent = 'Daftarkan Peserta'; return; }
        if (d.success) {
            _mrTicketCode = d.ticket_code;
            document.getElementById('mr-success-name').textContent     = d.user + (d.email && !d.email.includes('@sseason.local') ? ' · ' + d.email : '');
            document.getElementById('mr-success-category').textContent = d.category;
            document.getElementById('mr-success-code').textContent     = d.ticket_code;
            document.getElementById('mr-wb-input').value = '';
            document.getElementById('mr-wb-msg').textContent = '';
            document.getElementById('mr-success').classList.remove('hidden');
            // Show server-generated ticket QR
            const qrImg = document.getElementById('mr-ticket-qr');
            if (d.qr_data_uri) { qrImg.src = d.qr_data_uri; qrImg.style.display = 'block'; }
            document.getElementById('mr-success').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            msg.textContent = '';
        } else {
            const errors = d.errors ? Object.values(d.errors).flat().join(' ') : (d.message || 'Gagal mendaftarkan.');
            msg.style.color = '#f87171'; msg.textContent = errors;
        }
    } catch(e) {
        msg.style.color = '#f87171';
        msg.textContent = 'Error: ' + (e.message || 'Unknown');
        console.error('manualReg error', e);
    }
    finally { btn.disabled = false; btn.textContent = 'Daftarkan Peserta'; }
}

async function mrLinkWristband() {
    const wristbandQr = document.getElementById('mr-wb-input').value.trim();
    const msgEl = document.getElementById('mr-wb-msg');
    if (!_mrTicketCode || !wristbandQr) {
        msgEl.style.color = '#f87171'; msgEl.textContent = 'Scan atau masukkan wristband QR.';
        return;
    }
    msgEl.style.color = '#d7bd72'; msgEl.textContent = 'Menghubungkan…';
    try {
        const r = await fetch(WB_LINK_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ ticket_code: _mrTicketCode, wristband_qr: wristbandQr }),
        });
        const d = await r.json();
        if (d.success) {
            msgEl.style.color = '#86efac'; msgEl.textContent = '✓ Wristband terhubung: ' + wristbandQr;
            document.getElementById('mr-wb-input').value = '';
            showWbResult(true, d.message, { 'Attendee': d.ticket?.user, 'Ticket code': d.ticket?.code, 'Wristband QR': d.wristband_qr });
        } else {
            msgEl.style.color = '#f87171'; msgEl.textContent = '✗ ' + (d.message || 'Gagal.');
        }
    } catch { msgEl.style.color = '#f87171'; msgEl.textContent = 'Network error.'; }
}

function mrScanWristband() {
    if (!_mrTicketCode) return;
    document.getElementById('wb-ticket').value = _mrTicketCode;
    document.getElementById('wb-wristband').value = '';
    document.getElementById('wb-ticket-info').classList.add('hidden');
    document.getElementById('wb-ticket-error').classList.add('hidden');
    window._wbStep = 'wristband';
    updateStepLabel();
    const startBtn = document.getElementById('start-camera');
    if (!startBtn.disabled) startBtn.click();
    document.querySelector('.overflow-hidden.rounded-3xl').scrollIntoView({ behavior: 'smooth', block: 'start' });
    window._hdScanCallback = function() {
        document.getElementById('mr-wb-msg').style.color = '#86efac';
        document.getElementById('mr-wb-msg').textContent = '✓ Wristband terhubung via kamera.';
    };
}

document.getElementById('mr-wb-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); mrLinkWristband(); }
});

function resetManualReg() {
    _mrTicketCode = null;
    _mrKtpImage   = null;
    document.getElementById('mr-name').value  = '';
    document.getElementById('mr-email').value = '';
    document.getElementById('mr-nik').value   = '';
    document.getElementById('mr-nik-count').textContent = '0 / 16';
    document.getElementById('mr-nik-count').style.color = 'rgba(244,236,215,0.3)';
    document.getElementById('mr-success').classList.add('hidden');
    document.getElementById('mr-msg').textContent = '';
    // Hide QR image
    const qrImg = document.getElementById('mr-ticket-qr');
    qrImg.src = ''; qrImg.style.display = 'none';
    clearKtp();
    const nameField = document.getElementById('mr-name');
    nameField.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => nameField.focus(), 300);
}
</script>
@endsection
