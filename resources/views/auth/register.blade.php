@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-lg py-12">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Bergabung bersama kami</p>
    <h1 class="mt-3 font-display text-5xl">Buat Akun</h1>

    @if ($errors->any())
        <div role="alert" aria-live="polite" class="mt-6 rounded-lg border border-red-400/50 bg-red-950/30 p-4 text-sm text-red-200">
            <p class="font-semibold">Akun tidak dapat dibuat. Periksa hal berikut:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="mt-8 space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                value="{{ old('name') }}"
                type="text"
                class="form-input mt-2 w-full @error('name') border-red-400 @enderror"
                required
            >
            <p class="mt-1 text-xs" style="color:rgba(244,236,215,0.5)">Masukkan nama lengkap Anda sesuai KTP untuk mempercepat proses validasi tiket.</p>
            @error('name')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm">Alamat Email</label>
            <input
                id="email"
                name="email"
                value="{{ old('email') }}"
                type="email"
                class="form-input mt-2 w-full @error('email') border-red-400 @enderror"
                autocomplete="email"
                required
            >
            <p class="mt-1 text-xs" style="color:rgba(244,236,215,0.5)">Masukkan email aktif Anda untuk menerima informasi acara.</p>
            @error('email')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm">Nomor Telepon</label>
            <input
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                type="text"
                class="form-input mt-2 w-full @error('phone') border-red-400 @enderror"
            >
            @error('phone')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password with eye toggle --}}
        <div>
            <label for="password" class="block text-sm">Kata Sandi</label>
            <div style="position:relative;margin-top:0.5rem">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    aria-describedby="password-error password-hint"
                    class="form-input w-full @error('password') border-red-400 @enderror"
                    style="padding-right:2.75rem"
                >
                <button type="button" onclick="togglePassword('password', 'eye-password')" tabindex="-1"
                    style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;padding:0;cursor:pointer;color:rgba(255,255,255,0.4);line-height:0">
                    <svg id="eye-password" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
            <p id="password-hint" class="mt-2 text-xs text-cream/60">
                Minimal 8 karakter. Pastikan kata sandi konfirmasi sama.
            </p>
            @error('password')
                <p id="password-error" role="alert" class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm password with eye toggle --}}
        <div>
            <label for="password_confirmation" class="block text-sm">Konfirmasi Kata Sandi</label>
            <div style="position:relative;margin-top:0.5rem">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="form-input w-full @error('password') border-red-400 @enderror"
                    style="padding-right:2.75rem"
                >
                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')" tabindex="-1"
                    style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;padding:0;cursor:pointer;color:rgba(255,255,255,0.4);line-height:0">
                    <svg id="eye-confirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ID document upload --}}
        <div class="rounded-2xl border border-gold/20 p-5" style="background:rgba(0,0,0,0.45)">
            <label class="block text-sm font-semibold" for="id_proof">
                Dokumen Identitas <span class="text-gold">*</span>
                <span class="font-normal text-cream/40">(KTP / SIM / Paspor)</span>
            </label>
            <p class="mt-1 text-xs text-cream/55">Unggah foto dokumen identitasmu. Format: JPG, PNG, WebP, PDF — maks 25 MB.</p>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <label for="id_proof" class="cursor-pointer rounded-lg border border-cream/25 px-3 py-1.5 text-xs font-medium text-cream/70 hover:border-gold/60 hover:text-gold" style="background:rgba(0,0,0,0.3)">Pilih File</label>
                <button type="button" id="open-camera-btn" class="rounded-lg border border-gold/40 px-3 py-1.5 text-xs font-medium text-gold hover:border-gold hover:bg-gold/10" style="background:rgba(0,0,0,0.3)">
                    <span style="margin-right:4px">📷</span> Buka Kamera
                </button>
                <span id="id-proof-label" class="text-xs text-cream/45 truncate">Belum ada file</span>
                <input id="id_proof" name="id_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only" required>
                <input id="id_proof_camera" type="file" accept="image/*" capture="environment" class="sr-only">
            </div>
            <div id="id-proof-preview" style="display:none" class="mt-3">
                <img id="id-proof-preview-img" src="" alt="ID preview" class="max-h-48 rounded-xl object-contain">
            </div>
            <p id="id-proof-error" style="display:none" class="mt-2 text-sm text-red-300">Harap unggah dokumen identitasmu.</p>
            @error('id_proof')
                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
            @enderror

            <div class="mt-4">
                <label class="block text-sm font-semibold" for="nik">
                    NIK <span class="text-gold">*</span>
                    <span class="font-normal text-cream/40">(16 digit)</span>
                </label>
                <p class="mt-1 text-xs text-cream/55">Nomor Induk Kependudukan 16 digit dari KTP-mu. Akan terisi otomatis setelah upload foto KTP.</p>
                <div style="position:relative">
                    <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" value="{{ old('nik') }}"
                        placeholder="0000000000000000"
                        class="mt-2 w-full rounded-xl border border-cream/20 px-4 py-3 font-mono text-sm text-cream placeholder-cream/30 focus:border-gold focus:outline-none @error('nik') border-red-400 @enderror"
                        style="background:rgba(0,0,0,0.4)" required>
                    <span id="nik-ocr-spinner" style="display:none;position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);font-size:0.7rem;color:#d7bd72;white-space:nowrap">Membaca…</span>
                </div>
                <p id="nik-ocr-hint" class="mt-1 text-xs" style="color:rgba(244,236,215,0.4);min-height:1.2em"></p>
                @error('nik')
                    <p class="mt-2 text-sm text-red-300">
                        @if(str_contains($message, 'taken') || str_contains($message, 'unique'))
                            NIK ini sudah terdaftar di akun lain. Pastikan NIK yang Anda masukkan benar. Jika ada kendala, hubungi admin.
                        @else
                            {{ $message }}
                        @endif
                    </p>
                @enderror
            </div>
        </div>

        <button type="submit" class="w-full rounded-full bg-gold px-6 py-3 font-semibold text-olive">
            Buat Akun
        </button>
    </form>

    <p class="mt-6 text-sm text-cream/60">
        Sudah punya akun? <a class="text-gold" href="{{ route('login') }}">Masuk</a>
    </p>
</div>

<script>
function togglePassword(inputId, eyeId) {
    const input = document.getElementById(inputId);
    const eye   = document.getElementById(eyeId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    eye.style.opacity = show ? '1' : '0.4';
}

// ID proof preview
const idInput      = document.getElementById('id_proof');
const idLabel      = document.getElementById('id-proof-label');
const idPreview    = document.getElementById('id-proof-preview');
const idPreviewImg = document.getElementById('id-proof-preview-img');
const cameraInput  = document.getElementById('id_proof_camera');

// Camera button — open rear camera, then transfer file to the real input
document.getElementById('open-camera-btn').addEventListener('click', function () {
    cameraInput.value = '';
    cameraInput.click();
});

cameraInput.addEventListener('change', function () {
    if (!this.files || !this.files.length) return;
    const file = this.files[0];
    // Transfer to the named input via DataTransfer
    const dt = new DataTransfer();
    dt.items.add(file);
    idInput.files = dt.files;
    idInput.dispatchEvent(new Event('change'));
});

idInput.addEventListener('change', function () {
    if (this.files && this.files.length > 0) {
        const file = this.files[0];
        idLabel.textContent = file.name;
        document.getElementById('id-proof-error').style.display = 'none';
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => { idPreviewImg.src = e.target.result; idPreview.style.display = 'block'; };
            reader.readAsDataURL(file);
        } else {
            idPreview.style.display = 'none';
        }
    } else {
        idLabel.textContent = 'Belum ada file';
        idPreview.style.display = 'none';
    }
});

// NIK — digits only
document.getElementById('nik').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
});

// OCR: auto-read NIK from KTP image
(function () {
    const nikInput   = document.getElementById('nik');
    const ocrHint    = document.getElementById('nik-ocr-hint');
    const ocrSpinner = document.getElementById('nik-ocr-spinner');

    function setHint(msg, color) {
        ocrHint.textContent = msg;
        ocrHint.style.color = color;
    }

    function loadTesseract() {
        if (window.Tesseract) return Promise.resolve(window.Tesseract);
        return new Promise((resolve, reject) => {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js';
            s.onload  = () => resolve(window.Tesseract);
            s.onerror = () => reject(new Error('Tesseract load failed'));
            document.head.appendChild(s);
        });
    }

    // Preprocess: scale to a good working resolution + grayscale only
    // No contrast manipulation — aggressive processing hurts varied KTP fonts
    function preprocessImage(file) {
        return new Promise((resolve) => {
            const img = new Image();
            const url = URL.createObjectURL(file);
            img.onload = () => {
                const TARGET_W = 1800;
                let w = img.width, h = img.height;
                // Upscale only if too small; leave large images as-is
                if (w < TARGET_W) {
                    h = Math.round(h * TARGET_W / w);
                    w = TARGET_W;
                }

                const canvas = document.createElement('canvas');
                canvas.width = w; canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';
                ctx.drawImage(img, 0, 0, w, h);
                URL.revokeObjectURL(url);

                // Grayscale only — preserves font contrast as-is
                const id = ctx.getImageData(0, 0, w, h);
                const d  = id.data;
                for (let i = 0; i < d.length; i += 4) {
                    const lum = Math.round(0.299 * d[i] + 0.587 * d[i+1] + 0.114 * d[i+2]);
                    d[i] = d[i+1] = d[i+2] = lum;
                }
                ctx.putImageData(id, 0, 0);
                canvas.toBlob(resolve, 'image/png');
            };
            img.onerror = () => { URL.revokeObjectURL(url); resolve(file); };
            img.src = url;
        });
    }

    // Multi-strategy NIK extraction
    function extractNIK(text) {
        const lines = text.split('\n').map(l => l.trim()).filter(Boolean);

        // Strategy 1: line immediately after "NIK" label
        for (let i = 0; i < lines.length; i++) {
            if (/^NIK\b/i.test(lines[i])) {
                // NIK might be on same line or next line
                const same = lines[i].replace(/^NIK[:\s]*/i, '').replace(/\D/g, '');
                if (same.length >= 16) return same.slice(0, 16);
                if (i + 1 < lines.length) {
                    const next = lines[i + 1].replace(/\D/g, '');
                    if (next.length >= 16) return next.slice(0, 16);
                }
            }
        }

        // Strategy 2: any line whose digits are exactly 16
        for (const line of lines) {
            const d = line.replace(/\D/g, '');
            if (d.length === 16) return d;
        }

        // Strategy 3: first 16-digit run anywhere in full text
        // (handles OCR putting spaces inside the number)
        const allDigits = text.replace(/\D/g, '');
        const m = allDigits.match(/\d{16}/);
        return m ? m[0] : null;
    }

    async function tryClaudeOcr(file) {
        const form = new FormData();
        form.append('image', file);
        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        const res = await fetch('{{ route('ocr.ktp') }}', { method: 'POST', body: form });
        if (!res.ok) return null;
        const json = await res.json();
        return json.nik || null;
    }

    idInput.addEventListener('change', async function () {
        const file = this.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;

        ocrSpinner.style.display = 'inline';
        setHint('Sedang membaca NIK dari KTP…', '#d7bd72');

        let nik = null;

        // Try Claude Vision API first (more accurate for Indonesian KTP)
        try {
            nik = await tryClaudeOcr(file);
        } catch {
            // Claude failed, will try Tesseract below
        }

        if (!nik) {
            setHint('Mencoba metode cadangan…', '#d7bd72');
            try {
                const [Tesseract, processedBlob] = await Promise.all([
                    loadTesseract(),
                    preprocessImage(file),
                ]);

                const worker = await Tesseract.createWorker('eng', 1, {
                    workerPath: 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/worker.min.js',
                    corePath:   'https://cdn.jsdelivr.net/npm/tesseract.js-core@5/tesseract-core-simd-lstm.wasm.js',
                    langPath:   'https://tessdata.projectnaptha.com/4.0.0_fast',
                });

                await worker.setParameters({ tessedit_pageseg_mode: '11' });
                const { data: { text } } = await worker.recognize(processedBlob);
                await worker.terminate();

                nik = extractNIK(text);
            } catch {
                // Both failed
            }
        }

        ocrSpinner.style.display = 'none';

        if (nik) {
            nikInput.value = nik;
            setHint('✓ NIK berhasil terbaca otomatis. Periksa kembali sebelum dikirim.', '#4ade80');
        } else {
            setHint('NIK tidak terbaca dari foto. Pastikan foto jelas dan coba lagi, atau isi manual.', 'rgba(244,236,215,0.5)');
        }
    });
})();
</script>
@endsection
