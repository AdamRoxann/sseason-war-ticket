@extends('layouts.app')
@section('content')
<div class="py-10 max-w-3xl">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Verificator</h1>
    <p class="mt-2 text-sm text-cream/50">Issue bazaar tickets on-site. Check NIK → issue to existing account or generate signup QR.</p>

    <div class="mt-8 rounded-2xl border border-gold/20 p-6 space-y-5" style="background:rgba(0,0,0,0.55)">

        {{-- Category --}}
        <div>
            <label class="mb-1 block text-xs text-cream/60">Ticket category</label>
            <select id="v-category" class="form-input w-full">
                <option value="">— Select category —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->full_label }} ({{ $cat->sold }}/{{ $cat->issued_limit ?? $cat->quota }} issued)</option>
                @endforeach
            </select>
        </div>
        <script>
        // Auto-select first available category
        (function() {
            const sel = document.getElementById('v-category');
            if (sel && sel.options.length > 1) sel.selectedIndex = 1;
        })();
        </script>

        {{-- Resi upload / camera --}}
        <div>
            <label class="mb-1 block text-xs text-cream/60">Resi / Proof of purchase</label>
            <div class="mb-2 flex gap-2">
                <button type="button" id="v-resi-tab-cam"  onclick="setResiMode('cam')"
                    class="rounded-full px-4 py-1.5 text-xs font-semibold" style="background:#b8973e;color:#2d3a1f">📷 Take photo</button>
                <button type="button" id="v-resi-tab-file" onclick="setResiMode('file')"
                    class="rounded-full border border-cream/20 px-4 py-1.5 text-xs font-semibold text-cream/60">📁 Upload file</button>
            </div>
            {{-- File mode --}}
            <div id="v-resi-file-section" class="hidden">
                <label id="v-resi-dropzone" for="v-resi"
                    class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-cream/20 bg-black/20 px-4 py-6 text-cream/50 transition hover:border-gold/40 hover:text-cream/70">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span id="v-resi-dropzone-label" class="text-xs">Ketuk untuk pilih foto atau PDF</span>
                </label>
                <input id="v-resi" type="file" accept="image/*,application/pdf" class="sr-only">
                <img id="v-resi-preview" src="" alt="" class="mt-2 hidden max-h-48 w-full rounded-xl object-contain border border-cream/10">
            </div>
            {{-- Camera mode --}}
            <div id="v-resi-cam-section">
                <div class="relative overflow-hidden rounded-xl bg-black" style="aspect-ratio:4/3">
                    <video id="v-resi-video" class="h-full w-full object-cover" autoplay muted playsinline></video>
                    <div id="v-resi-cam-placeholder" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-cream/40">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 7h3l2-3h8l2 3h3v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                        <span class="text-xs">Memulai kamera…</span>
                    </div>
                    <img id="v-resi-cam-preview" src="" alt="" class="hidden absolute inset-0 h-full w-full object-contain bg-black">
                    <button type="button" id="v-resi-retake" onclick="retakeResi()" class="hidden absolute top-2 right-2 rounded-full bg-black/60 px-3 py-1 text-xs text-cream/80 border border-cream/20">↺ Retake</button>
                    <button type="button" id="v-resi-swap" onclick="swapResiCamera()" class="absolute top-2 left-2 rounded-full bg-black/60 px-3 py-1 text-xs text-cream/80 border border-cream/20">⇄ Swap</button>
                </div>
                <button type="button" id="v-resi-capture" onclick="captureResi()" class="mt-2 w-full rounded-full bg-gold/20 border border-gold/40 py-2 text-sm font-semibold text-gold">📷 Capture Resi</button>
            </div>
        </div>

        {{-- KTP photo — camera or file upload --}}
        <div>
            <label class="mb-1 block text-xs text-cream/60">KTP photo <span class="text-cream/35">(optional — for OCR)</span></label>
            <div class="mb-2 flex gap-2">
                <button type="button" id="v-ktp-tab-cam"  onclick="setKtpMode('cam')"
                    class="rounded-full px-4 py-1.5 text-xs font-semibold" style="background:#b8973e;color:#2d3a1f">📷 Take photo</button>
                <button type="button" id="v-ktp-tab-file" onclick="setKtpMode('file')"
                    class="rounded-full border border-cream/20 px-4 py-1.5 text-xs font-semibold text-cream/60">📁 Upload file</button>
            </div>
            {{-- Camera mode (default) --}}
            <div id="v-ktp-cam-section">
                <div class="relative overflow-hidden rounded-xl bg-black" style="aspect-ratio:4/3">
                    <video id="v-ktp-video" class="h-full w-full object-cover" autoplay muted playsinline></video>
                    <div id="v-ktp-cam-placeholder" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-cream/40">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 7h3l2-3h8l2 3h3v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                        <span class="text-xs">Memulai kamera…</span>
                    </div>
                    <img id="v-ktp-preview" src="" alt="" class="hidden absolute inset-0 h-full w-full object-contain bg-black">
                    <button type="button" id="v-ktp-retake" onclick="retakeKtp()" class="hidden absolute top-2 right-2 rounded-full bg-black/60 px-3 py-1 text-xs text-cream/80 border border-cream/20">↺ Retake</button>
                    <button type="button" id="v-ktp-swap" onclick="swapKtpCamera()" class="absolute top-2 left-2 rounded-full bg-black/60 px-3 py-1 text-xs text-cream/80 border border-cream/20">⇄ Swap</button>
                </div>
                <button type="button" id="v-ktp-capture" onclick="captureKtp()" class="mt-2 w-full rounded-full bg-gold/20 border border-gold/40 py-2 text-sm font-semibold text-gold">📷 Capture KTP</button>
            </div>
            {{-- File mode --}}
            <div id="v-ktp-file-section" class="hidden">
                <label id="v-ktp-dropzone" for="v-ktp-file-input"
                    class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-cream/20 bg-black/20 px-4 py-6 text-cream/50 transition hover:border-gold/40 hover:text-cream/70">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span id="v-ktp-dropzone-label" class="text-xs">Ketuk untuk pilih foto KTP</span>
                </label>
                <input id="v-ktp-file-input" type="file" accept="image/*" class="sr-only">
                <img id="v-ktp-file-preview" src="" alt="" class="mt-2 hidden max-h-48 w-full rounded-xl object-contain border border-cream/10">
            </div>
            <input id="v-ktp" type="file" accept="image/*" class="hidden">
            <p id="v-ocr-msg" class="mt-1 text-xs text-cream/40"></p>
        </div>

        {{-- Name + NIK + Email --}}
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs text-cream/60">Name</label>
                <input id="v-name" type="text" class="form-input w-full" placeholder="Full name">
            </div>
            <div>
                <label class="mb-1 flex items-center justify-between text-xs text-cream/60">
                    <span>NIK <span class="text-cream/35">(optional)</span></span>
                    <span id="v-nik-counter" class="font-mono text-cream/35">0/16</span>
                </label>
                <input id="v-nik" type="text" inputmode="numeric" maxlength="16" class="form-input w-full font-mono" placeholder="0000000000000000">
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs text-cream/60">Email <span class="text-cream/35">(optional)</span></label>
                <input id="v-email" type="email" class="form-input w-full" placeholder="user@email.com">
            </div>
            <div class="flex items-end">
                <button type="button" onclick="checkNik()" class="w-full rounded-full bg-gold px-4 py-2.5 text-sm font-semibold text-olive">Check NIK / Email</button>
            </div>
        </div>

        {{-- NIK result --}}
        <div id="v-nik-result" class="hidden"></div>

        {{-- Action buttons --}}
        <div id="v-actions" class="hidden space-y-3">
            <div id="v-issue-section" class="hidden">
                <p class="mb-2 text-xs text-green-300">NIK ditemukan. Konfirmasi dan terbitkan tiket untuk akun ini.</p>
                <button type="button" onclick="issueToExisting()" class="rounded-full bg-green-700 px-6 py-2.5 text-sm font-semibold text-white">✓ Terbitkan Tiket</button>
            </div>
            <div id="v-signup-section" class="hidden">
                <p class="mb-2 text-xs text-amber-300">NIK tidak ditemukan. Generate QR pendaftaran untuk user baru.</p>
                <button type="button" onclick="generateSignup()" class="rounded-full bg-gold px-6 py-2.5 text-sm font-semibold text-olive">Generate QR Signup</button>
            </div>
        </div>

        <p id="v-global-msg" class="text-sm font-semibold min-h-5"></p>
    </div>

    {{-- Success result --}}
    <div id="v-result" class="hidden mt-6 rounded-2xl border border-green-500/30 p-6" style="background:rgba(0,0,0,0.55)">
        <p class="text-xs uppercase tracking-widest text-green-400 mb-2">Berhasil</p>
        <p id="v-result-msg" class="text-cream/80 text-sm mb-4"></p>
        <div id="v-qr-container" class="hidden text-center">
            <p class="text-xs text-cream/50 mb-3">Minta user scan QR ini untuk mendaftar:</p>
            <div id="v-qr-code" class="inline-block p-4 bg-white rounded-xl"></div>
            <p id="v-signup-url" class="mt-3 text-xs text-cream/40 break-all"></p>
        </div>
        <button type="button" onclick="resetForm()" class="mt-4 rounded-full border border-cream/20 px-5 py-2 text-sm text-cream/60">Reset — Proses berikutnya</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
// Resi camera
let _resiStream = null;
let _resiMode = 'cam';
let _resiFacingMode = 'environment';
const _resiCanvas = document.createElement('canvas');

function setResiMode(mode) {
    _resiMode = mode;
    const isFile = mode === 'file';
    document.getElementById('v-resi-file-section').classList.toggle('hidden', !isFile);
    document.getElementById('v-resi-cam-section').classList.toggle('hidden', isFile);
    document.getElementById('v-resi-tab-file').style.cssText = isFile  ? 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:#b8973e;color:#2d3a1f' : 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:transparent;border:1px solid rgba(244,236,215,0.2);color:rgba(244,236,215,0.6)';
    document.getElementById('v-resi-tab-cam').style.cssText  = !isFile ? 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:#b8973e;color:#2d3a1f' : 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:transparent;border:1px solid rgba(244,236,215,0.2);color:rgba(244,236,215,0.6)';
    if (!isFile && !_resiStream) startResiCamera();
    if (isFile && _resiStream) { _resiStream.getTracks().forEach(t => t.stop()); _resiStream = null; }
}

function startResiCamera() {
    if (!navigator.mediaDevices?.getUserMedia) {
        document.getElementById('v-resi-cam-placeholder').querySelector('span').textContent = 'Kamera tidak tersedia';
        return;
    }
    navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: _resiFacingMode } }, audio: false })
        .then(stream => {
            _resiStream = stream;
            const vid = document.getElementById('v-resi-video');
            vid.srcObject = stream; vid.play();
            document.getElementById('v-resi-cam-placeholder').classList.add('hidden');
        }).catch(() => {
            document.getElementById('v-resi-cam-placeholder').querySelector('span').textContent = 'Kamera tidak tersedia';
        });
}

function swapResiCamera() {
    _resiFacingMode = _resiFacingMode === 'environment' ? 'user' : 'environment';
    if (_resiStream) { _resiStream.getTracks().forEach(t => t.stop()); _resiStream = null; }
    startResiCamera();
}

function captureResi() {
    const vid = document.getElementById('v-resi-video');
    if (!_resiStream || vid.readyState < 2) return;
    _resiCanvas.width = vid.videoWidth; _resiCanvas.height = vid.videoHeight;
    _resiCanvas.getContext('2d').drawImage(vid, 0, 0);
    _resiCanvas.toBlob(blob => {
        const file = new File([blob], 'resi.jpg', { type: 'image/jpeg' });
        const dt = new DataTransfer(); dt.items.add(file);
        document.getElementById('v-resi').files = dt.files;
        const preview = document.getElementById('v-resi-cam-preview');
        preview.src = URL.createObjectURL(blob);
        preview.classList.remove('hidden');
        document.getElementById('v-resi-video').classList.add('hidden');
        document.getElementById('v-resi-retake').classList.remove('hidden');
        document.getElementById('v-resi-capture').classList.add('hidden');
        if (_resiStream) { _resiStream.getTracks().forEach(t => t.stop()); _resiStream = null; }
    }, 'image/jpeg', 0.92);
}

function retakeResi() {
    document.getElementById('v-resi-cam-preview').classList.add('hidden');
    document.getElementById('v-resi-cam-preview').src = '';
    document.getElementById('v-resi-video').classList.remove('hidden');
    document.getElementById('v-resi-retake').classList.add('hidden');
    document.getElementById('v-resi-capture').classList.remove('hidden');
    document.getElementById('v-resi').value = '';
    startResiCamera();
}

// KTP camera + file
let _ktpStream = null;
let _ktpMode = 'cam';
let _ktpFacingMode = 'environment';
const _ktpCanvas = document.createElement('canvas');

function setKtpMode(mode) {
    _ktpMode = mode;
    const isCam = mode === 'cam';
    document.getElementById('v-ktp-cam-section').classList.toggle('hidden', !isCam);
    document.getElementById('v-ktp-file-section').classList.toggle('hidden', isCam);
    document.getElementById('v-ktp-tab-cam').style.cssText  = isCam  ? 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:#b8973e;color:#2d3a1f' : 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:transparent;border:1px solid rgba(244,236,215,0.2);color:rgba(244,236,215,0.6)';
    document.getElementById('v-ktp-tab-file').style.cssText = !isCam ? 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:#b8973e;color:#2d3a1f' : 'border-radius:9999px;padding:0.375rem 1rem;font-size:0.75rem;font-weight:600;background:transparent;border:1px solid rgba(244,236,215,0.2);color:rgba(244,236,215,0.6)';
    if (isCam && !_ktpStream) startKtpCamera();
    if (!isCam && _ktpStream) { _ktpStream.getTracks().forEach(t => t.stop()); _ktpStream = null; }
    document.getElementById('v-ocr-msg').textContent = '';
}

function startKtpCamera() {
    if (!navigator.mediaDevices?.getUserMedia) {
        document.getElementById('v-ktp-cam-placeholder').querySelector('span').textContent = 'Kamera tidak tersedia';
        return;
    }
    navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: _ktpFacingMode } }, audio: false })
        .then(stream => {
            _ktpStream = stream;
            const vid = document.getElementById('v-ktp-video');
            vid.srcObject = stream; vid.play();
            document.getElementById('v-ktp-cam-placeholder').classList.add('hidden');
        }).catch(() => {
            document.getElementById('v-ktp-cam-placeholder').querySelector('span').textContent = 'Kamera tidak tersedia';
        });
}

function swapKtpCamera() {
    _ktpFacingMode = _ktpFacingMode === 'environment' ? 'user' : 'environment';
    if (_ktpStream) { _ktpStream.getTracks().forEach(t => t.stop()); _ktpStream = null; }
    startKtpCamera();
}

function captureKtp() {
    const vid = document.getElementById('v-ktp-video');
    if (!_ktpStream || vid.readyState < 2) return;
    _ktpCanvas.width = vid.videoWidth; _ktpCanvas.height = vid.videoHeight;
    _ktpCanvas.getContext('2d').drawImage(vid, 0, 0);
    _ktpCanvas.toBlob(blob => {
        const file = new File([blob], 'ktp.jpg', { type: 'image/jpeg' });
        const dt = new DataTransfer(); dt.items.add(file);
        document.getElementById('v-ktp').files = dt.files;
        const preview = document.getElementById('v-ktp-preview');
        preview.src = URL.createObjectURL(blob);
        preview.classList.remove('hidden');
        document.getElementById('v-ktp-video').classList.add('hidden');
        document.getElementById('v-ktp-retake').classList.remove('hidden');
        document.getElementById('v-ktp-capture').classList.add('hidden');
        if (_ktpStream) { _ktpStream.getTracks().forEach(t => t.stop()); _ktpStream = null; }
        runOcr();
    }, 'image/jpeg', 0.92);
}

function retakeKtp() {
    document.getElementById('v-ktp-preview').classList.add('hidden');
    document.getElementById('v-ktp-preview').src = '';
    document.getElementById('v-ktp-video').classList.remove('hidden');
    document.getElementById('v-ktp-retake').classList.add('hidden');
    document.getElementById('v-ktp-capture').classList.remove('hidden');
    document.getElementById('v-ocr-msg').textContent = '';
    document.getElementById('v-ktp').value = '';
    startKtpCamera();
}

window.addEventListener('pagehide', () => {
    if (_ktpStream)  _ktpStream.getTracks().forEach(t => t.stop());
    if (_resiStream) _resiStream.getTracks().forEach(t => t.stop());
});
startResiCamera();
startKtpCamera();
</script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let _foundUserId = null;
let _nikChecked = false;

// NIK digit counter
document.getElementById('v-nik').addEventListener('input', function() {
    const len = this.value.replace(/\D/g, '').length;
    this.value = this.value.replace(/\D/g, '');
    document.getElementById('v-nik-counter').textContent = len + '/16';
    document.getElementById('v-nik-counter').style.color = len === 16 ? '#d7bd72' : '';
});

// Resi file preview
document.getElementById('v-resi').addEventListener('change', function() {
    const f = this.files[0]; if (!f) return;
    document.getElementById('v-resi-dropzone-label').textContent = f.name;
    if (f.type.startsWith('image/')) {
        const r = new FileReader();
        r.onload = e => { const img = document.getElementById('v-resi-preview'); img.src = e.target.result; img.classList.remove('hidden'); };
        r.readAsDataURL(f);
    } else {
        document.getElementById('v-resi-preview').classList.add('hidden');
    }
});

// KTP file upload → copy to v-ktp hidden input → run OCR
document.getElementById('v-ktp-file-input').addEventListener('change', function() {
    const f = this.files[0]; if (!f) return;
    document.getElementById('v-ktp-dropzone-label').textContent = f.name;
    const dt = new DataTransfer(); dt.items.add(f);
    document.getElementById('v-ktp').files = dt.files;
    const r = new FileReader();
    r.onload = e => { const img = document.getElementById('v-ktp-file-preview'); img.src = e.target.result; img.classList.remove('hidden'); };
    r.readAsDataURL(f);
    runOcr();
});

function runOcr() {
    const ktp = document.getElementById('v-ktp').files[0]; if (!ktp) return;
    const msg = document.getElementById('v-ocr-msg'); msg.textContent = 'Membaca NIK…';
    const fd = new FormData(); fd.append('image', ktp); fd.append('_token', CSRF);
    fetch('{{ route('ocr.ktp') }}', { method:'POST', body:fd })
        .then(r => r.json()).then(d => {
            if (d.nik) {
                const nikEl = document.getElementById('v-nik');
                nikEl.value = d.nik;
                document.getElementById('v-nik-counter').textContent = d.nik.length + '/16';
                document.getElementById('v-nik-counter').style.color = d.nik.length === 16 ? '#d7bd72' : '';
                msg.textContent = '✓ NIK ditemukan: ' + d.nik;
            }
            else msg.textContent = 'NIK tidak terdeteksi — isi manual.';
        }).catch(() => { msg.textContent = 'OCR gagal.'; });
}

function checkNik() {
    const nik   = document.getElementById('v-nik').value.trim();
    const email = document.getElementById('v-email').value.trim();
    if (!nik && !email) { alert('Isi NIK atau email untuk pencarian.'); return; }
    if (nik && nik.length !== 16) { alert('NIK harus 16 digit.'); return; }
    _nikChecked = false; _foundUserId = null;
    fetch('{{ route('admin.bazaar.verificator.check-nik') }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({nik: nik || null, email: email || null})
    }).then(r => r.json()).then(d => {
        const res = document.getElementById('v-nik-result');
        const actions = document.getElementById('v-actions');
        const issueSection = document.getElementById('v-issue-section');
        const signupSection = document.getElementById('v-signup-section');
        res.classList.remove('hidden'); actions.classList.remove('hidden');
        if (d.found) {
            _foundUserId = d.user.id; _nikChecked = true;
            res.innerHTML = '<div style="padding:0.75rem 1rem;border-radius:0.75rem;border:1px solid rgba(74,222,128,0.3);background:rgba(74,222,128,0.07)">'
                + '<p style="font-size:0.8rem;color:#86efac;font-weight:600">✓ NIK ditemukan</p>'
                + '<p style="font-size:0.85rem;color:#f4ecd7;margin-top:0.25rem">' + d.user.name + '</p>'
                + '<p style="font-size:0.75rem;color:rgba(244,236,215,0.5)">' + d.user.email + '</p></div>';
            issueSection.classList.remove('hidden'); signupSection.classList.add('hidden');
        } else {
            _nikChecked = true;
            res.innerHTML = '<div style="padding:0.75rem 1rem;border-radius:0.75rem;border:1px solid rgba(251,191,36,0.3);background:rgba(251,191,36,0.07)">'
                + '<p style="font-size:0.8rem;color:#fbbf24;font-weight:600">NIK tidak ditemukan — user baru</p></div>';
            issueSection.classList.add('hidden'); signupSection.classList.remove('hidden');
        }
    }).catch(() => alert('Error saat cek NIK.'));
}

function issueToExisting() {
    if (!_foundUserId) return;
    const cat = document.getElementById('v-category').value;
    const resi = document.getElementById('v-resi').files[0];
    if (!cat) { alert('Pilih kategori tiket.'); return; }
    if (!resi) { alert('Upload resi terlebih dahulu.'); return; }
    const msg = document.getElementById('v-global-msg'); msg.style.color='#d7bd72'; msg.textContent = 'Memproses…';
    const fd = new FormData();
    fd.append('user_id', _foundUserId);
    fd.append('ticket_category_id', cat);
    fd.append('resi', resi);
    fd.append('_token', CSRF);
    fetch('{{ route('admin.bazaar.verificator.issue') }}', { method:'POST', body:fd })
        .then(r => r.json()).then(d => {
            if (d.success) { msg.textContent=''; showResult(d.message, null); }
            else { msg.style.color='#f87171'; msg.textContent = '⚠ ' + d.message; }
        }).catch(() => { msg.style.color='#f87171'; msg.textContent = 'Error.'; });
}

function generateSignup() {
    const cat = document.getElementById('v-category').value;
    const resi = document.getElementById('v-resi').files[0];
    const name = document.getElementById('v-name').value.trim();
    const nik = document.getElementById('v-nik').value.trim();
    if (!cat) { alert('Pilih kategori tiket.'); return; }
    if (!resi) { alert('Upload resi terlebih dahulu.'); return; }
    if (!name) { alert('Isi nama.'); return; }
    const msg = document.getElementById('v-global-msg'); msg.style.color='#d7bd72'; msg.textContent = 'Memproses…';
    const fd = new FormData();
    const email = document.getElementById('v-email').value.trim();
    fd.append('name', name); fd.append('nik', nik); if (email) fd.append('email', email);
    fd.append('ticket_category_id', cat); fd.append('resi', resi);
    const ktp = document.getElementById('v-ktp').files[0]; if (ktp) fd.append('ktp', ktp);
    fd.append('_token', CSRF);
    fetch('{{ route('admin.bazaar.verificator.generate-signup') }}', { method:'POST', body:fd })
        .then(r => r.json()).then(d => {
            if (d.success) { msg.textContent=''; showResult('QR signup berhasil dibuat. Minta user scan QR di bawah.', d.signup_url); }
            else { msg.style.color='#f87171'; msg.textContent = '⚠ ' + d.message; }
        }).catch(() => { msg.style.color='#f87171'; msg.textContent = 'Error.'; });
}

function showResult(message, signupUrl) {
    document.getElementById('v-result-msg').textContent = message;
    const qrContainer = document.getElementById('v-qr-container');
    if (signupUrl) {
        qrContainer.classList.remove('hidden');
        document.getElementById('v-signup-url').textContent = signupUrl;
        document.getElementById('v-qr-code').innerHTML = '';
        new QRCode(document.getElementById('v-qr-code'), { text: signupUrl, width:200, height:200 });
    } else { qrContainer.classList.add('hidden'); }
    document.getElementById('v-result').classList.remove('hidden');
    document.querySelector('.space-y-5').style.opacity = '0.4';
    document.querySelector('.space-y-5').style.pointerEvents = 'none';
}

function resetForm() {
    const sel = document.getElementById('v-category');
    sel.selectedIndex = sel.options.length > 1 ? 1 : 0;

    // Reset resi
    if (_resiStream) { _resiStream.getTracks().forEach(t => t.stop()); _resiStream = null; }
    setResiMode('cam');
    document.getElementById('v-resi').value = '';
    document.getElementById('v-resi-preview').classList.add('hidden');
    document.getElementById('v-resi-preview').src = '';
    document.getElementById('v-resi-cam-preview').classList.add('hidden');
    document.getElementById('v-resi-cam-preview').src = '';
    document.getElementById('v-resi-video').classList.remove('hidden');
    document.getElementById('v-resi-retake').classList.add('hidden');
    document.getElementById('v-resi-capture').classList.remove('hidden');
    document.getElementById('v-resi-dropzone-label').textContent = 'Ketuk untuk pilih foto atau PDF';

    // Reset KTP
    if (_ktpStream) { _ktpStream.getTracks().forEach(t => t.stop()); _ktpStream = null; }
    setKtpMode('cam');
    document.getElementById('v-ktp').value = '';
    document.getElementById('v-ktp-preview').classList.add('hidden');
    document.getElementById('v-ktp-preview').src = '';
    document.getElementById('v-ktp-video').classList.remove('hidden');
    document.getElementById('v-ktp-retake').classList.add('hidden');
    document.getElementById('v-ktp-capture').classList.remove('hidden');
    document.getElementById('v-ktp-file-input').value = '';
    document.getElementById('v-ktp-file-preview').classList.add('hidden');
    document.getElementById('v-ktp-file-preview').src = '';
    document.getElementById('v-ktp-dropzone-label').textContent = 'Ketuk untuk pilih foto KTP';
    document.getElementById('v-ocr-msg').textContent = '';

    document.getElementById('v-name').value = '';
    document.getElementById('v-nik').value = '';
    document.getElementById('v-nik-counter').textContent = '0/16';
    document.getElementById('v-nik-counter').style.color = '';
    document.getElementById('v-email').value = '';
    document.getElementById('v-nik-result').classList.add('hidden');
    document.getElementById('v-actions').classList.add('hidden');
    document.getElementById('v-issue-section').classList.add('hidden');
    document.getElementById('v-signup-section').classList.add('hidden');
    document.getElementById('v-result').classList.add('hidden');
    document.getElementById('v-global-msg').textContent = '';
    document.querySelector('.space-y-5').style.opacity = '';
    document.querySelector('.space-y-5').style.pointerEvents = '';
    _foundUserId = null; _nikChecked = false;
}
</script>
@endsection
