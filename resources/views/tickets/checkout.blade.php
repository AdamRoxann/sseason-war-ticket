@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl py-10 sm:py-14">
    <div class="max-w-2xl">
        <p class="text-xs uppercase tracking-[.3em] text-gold">Giliranmu</p>
        <h1 class="mt-3 font-display text-5xl sm:text-6xl">BATCH 1 - TIKTOK SALE</h1>
        <p class="mt-4 text-sm leading-6 text-cream/65">Anda mengikuti war tiket A SSeason to Bloom BATCH 1 - TIKTOK SALE.</p>
        <p class="mt-1 text-sm leading-6 text-cream/65">Masukkan foto bukti belanja TikTok, pastikan Nomor Order tercantum.</p>
    </div>

    {{-- Countdown timer --}}
    <div id="timer-bar" class="mt-6 flex items-center gap-4 rounded-2xl border border-gold/30 p-4" style="background:rgba(0,0,0,0.5)">
        <div id="timer-circle" class="relative shrink-0" style="width:52px;height:52px">
            <svg viewBox="0 0 52 52" style="width:52px;height:52px;transform:rotate(-90deg)">
                <circle cx="26" cy="26" r="22" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="4"/>
                <circle id="timer-ring" cx="26" cy="26" r="22" fill="none" stroke="#D7BD72" stroke-width="4"
                    stroke-linecap="round"
                    stroke-dasharray="138.2"
                    stroke-dashoffset="0"
                    style="transition:stroke-dashoffset 1s linear, stroke 0.3s"/>
            </svg>
            <span id="timer-seconds" class="absolute inset-0 flex items-center justify-center font-mono text-sm font-bold text-gold">--</span>
        </div>
        <div>
            <p id="timer-label" class="font-semibold text-cream">Sisa Waktu</p>
            <p id="timer-sub" class="text-xs text-cream/55">Selesaikan pembelianmu sebelum waktu habis.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('waiting-room.checkout', $entry) }}" enctype="multipart/form-data" class="mt-8" id="checkout-form">
        @csrf

        <fieldset>
            <legend class="text-lg font-semibold">Kategori Tiket</legend>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($categories as $category)
                    <label class="relative block cursor-pointer">
                        <input class="peer sr-only" type="radio" name="ticket_category_id" value="{{ $category->id }}" data-batch-type="{{ $category->batch_type }}" required @checked($loop->first && $category->remaining > 0) @disabled($category->remaining < 1)>
                        <div class="h-full rounded-2xl border border-cream/15 bg-black/20 p-5 transition peer-checked:border-gold peer-checked:bg-gold/10 peer-focus-visible:ring-2 peer-focus-visible:ring-gold {{ $category->remaining < 1 ? 'opacity-45' : 'hover:border-gold/60' }}">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-display text-3xl">{{ $category->name }}</span>
                                <span class="h-4 w-4 rounded-full border border-current" style="background: {{ $category->display_color ?? '#D7BD72' }}"></span>
                            </div>
                            @if($category->remaining < 1)<p class="mt-3 text-sm text-cream/60">Habis terjual</p>@endif
                        </div>
                    </label>
                @endforeach
            </div>
            @error('ticket_category_id')
                <p class="mt-4 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </fieldset>

        <script>
        const registrationType = '{{ $entry->registration_type }}';
        </script>

        {{-- Contoh Resi — above upload, smaller on desktop --}}
        <div class="mt-6">
            <p class="text-xs font-semibold text-gold uppercase tracking-widest mb-2">Contoh Resi</p>
            <style>@media(min-width:640px){#sample-resi-wrap img{max-width:50%}}</style>
            <div id="sample-resi-wrap">
                <img src="/images/sample-resi-benar.png" alt="Contoh Resi" class="rounded-xl border border-cream/10 object-contain" style="max-width:100%">
            </div>
        </div>

        <div id="normal-fields">
        <div class="mt-6 rounded-2xl border border-gold/20 bg-black/20 p-5">
            <label class="block text-sm font-semibold" for="proof">Upload Foto / Screenshot Bukti Belanja TikTok <span class="text-gold">*</span></label>
            <p class="mt-1 text-xs text-cream/55">Pastikan Nomor Order tercantum dalam foto/screenshot.</p>
            <p class="mt-1 text-xs text-cream/40">Format foto/gambar (JPG/PNG) atau PDF, maksimal 25 MB.</p>

            <div class="mt-3 flex items-center gap-3">
                <label for="proof" class="cursor-pointer rounded-lg border border-cream/25 px-3 py-1.5 text-xs font-medium text-cream/70 hover:border-gold/60 hover:text-gold" style="background:rgba(0,0,0,0.3)">Pilih File</label>
                <span id="proof-label" class="text-xs text-cream/45 truncate">Belum ada file</span>
                <input id="proof" name="proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only">
            </div>
            <div id="proof-preview" style="display:none" class="mt-3">
                <img id="proof-preview-img" src="" alt="Proof preview" class="max-h-64 rounded-xl object-contain">
            </div>
            <p id="proof-error" style="display:none" class="mt-2 text-sm text-red-300">Harap unggah bukti pembelianmu sebelum mengirim.</p>
            @error('proof')
                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        </div>{{-- end #normal-fields --}}

        <div id="bazaar-fields" style="display:none" class="mt-8 rounded-2xl border border-gold/20 bg-black/20 p-5">
            <label class="block text-sm font-semibold" for="bazaar_code">Kode Akses <span class="text-gold">*</span></label>
            <p class="mt-1 text-xs text-cream/55">Masukkan kode akses 6 karakter yang diberikan kepadamu.</p>
            <input id="bazaar_code" name="bazaar_code" type="text" maxlength="6" autocomplete="off"
                value="{{ old('bazaar_code') }}"
                placeholder="XXXXXX"
                class="mt-3 w-full rounded-xl border border-cream/20 bg-black/30 px-4 py-3 font-mono text-xl uppercase tracking-widest text-cream placeholder-cream/20 focus:border-gold focus:outline-none">
            @error('bazaar_code')
                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        @error('queue')
            <p class="mt-4 text-sm text-red-300">{{ $message }}</p>
        @enderror

        <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-gold/20 bg-black/20 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="font-semibold">Jumlah Tiket: 1 Tiket</p>
                <p class="mt-1 text-xs text-cream/50">Ketentuan: 1 akun hanya berlaku untuk 1 tiket. Jumlah tidak dapat diubah.</p>
            </div>
            <button id="submit-btn" type="submit" class="rounded-full bg-gold px-8 py-3 font-semibold text-olive transition hover:bg-[#ead59b]">
                Kirim untuk Validasi
            </button>
        </div>
    </form>
</div>

<script>
    // --- Batch type toggle ---
    const normalFields  = document.getElementById('normal-fields');
    const bazaarFields  = document.getElementById('bazaar-fields');

    function getSelectedBatchType() {
        const checked = document.querySelector('input[name="ticket_category_id"]:checked');
        return checked ? checked.dataset.batchType : null;
    }

    function updateFieldVisibility() {
        if (registrationType === 'manual') {
            normalFields.style.display = '';
            bazaarFields.style.display = 'none';
            return;
        }
        const batchType = getSelectedBatchType();
        if (batchType === 'bazaar') {
            normalFields.style.display = 'none';
            bazaarFields.style.display = '';
        } else {
            normalFields.style.display = '';
            bazaarFields.style.display = 'none';
        }
    }

    document.querySelectorAll('input[name="ticket_category_id"]').forEach(function (radio) {
        radio.addEventListener('change', updateFieldVisibility);
    });

    // Run on page load
    updateFieldVisibility();

    // --- Bazaar code auto-uppercase ---
    const bazaarCodeInput = document.getElementById('bazaar_code');
    bazaarCodeInput.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });

    // --- Proof file handling ---
    const input = document.getElementById('proof');
    const btn = document.getElementById('submit-btn');
    const label = document.getElementById('proof-label');
    const preview = document.getElementById('proof-preview');
    const previewImg = document.getElementById('proof-preview-img');
    const proofError = document.getElementById('proof-error');

    input.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            const file = this.files[0];
            label.textContent = file.name;
            proofError.style.display = 'none';
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        } else {
            label.textContent = 'Belum ada file';
            preview.style.display = 'none';
        }
    });

    document.getElementById('checkout-form').addEventListener('submit', function (e) {
        let firstError = null;

        const isBazaarVisible = bazaarFields.style.display !== 'none';

        if (isBazaarVisible) {
            const codeVal = bazaarCodeInput.value.trim();
            if (!codeVal || codeVal.length !== 6) {
                e.preventDefault();
                bazaarCodeInput.style.borderColor = '#f87171';
                firstError = firstError ?? bazaarCodeInput;
            } else {
                bazaarCodeInput.style.borderColor = '';
            }
        } else {
            if (!input.files || input.files.length === 0) {
                e.preventDefault();
                proofError.style.display = 'block';
                firstError = firstError ?? proofError;
            } else {
                proofError.style.display = 'none';
            }
        }

        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });

        if (!firstError) {
            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.textContent = 'Memproses…';
            btn.style.opacity = '0.6';
            btn.style.cursor = 'not-allowed';
        }
    });

    // --- Countdown timer ---
    (function () {
        const expiresAtIso  = @json($entry->checkout_expires_at?->toIso8601String());
        const totalMs       = {{ config('ticketwar.checkout_minutes') * 60 * 1000 }};
        const expiresAt     = expiresAtIso ? new Date(expiresAtIso).getTime() : (Date.now() + totalMs);
        const circumference = 138.2;
        const ring            = document.getElementById('timer-ring');
        const timerLabel      = document.getElementById('timer-label');
        const timerSecs       = document.getElementById('timer-seconds');
        const sub             = document.getElementById('timer-sub');
        const bar             = document.getElementById('timer-bar');
        const ticketWarUrl    = '{{ route('ticket-war') }}';
        const homeUrl         = '{{ route('home') }}';
        const availabilityUrl = '{{ route('ticket-war.availability') }}';
        let timer;

        function showExpiredOverlay(available) {
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,0.75);backdrop-filter:blur(6px)';
            if (available) {
                overlay.innerHTML = `
                    <div style="max-width:420px;width:100%;text-align:center;border:1px solid rgba(255,255,255,0.12);border-radius:1.5rem;padding:3rem 2rem;background:rgba(10,10,10,0.95)">
                        <p style="font-size:3rem">⏰</p>
                        <h2 style="margin-top:1.25rem;font-size:1.75rem;font-weight:700;font-family:inherit">Waktu Giliran Anda Habis</h2>
                        <p style="margin-top:1rem;font-size:0.875rem;line-height:1.6;color:rgba(255,255,255,0.6)">
                            Maaf, karena melewati batas waktu 5 menit, sesi Anda telah berakhir. Silakan klik tombol di bawah untuk mengambil nomor antrian baru.
                        </p>
                        <a href="${ticketWarUrl}" style="display:inline-block;margin-top:2rem;padding:0.75rem 2rem;border-radius:9999px;background:#D7BD72;color:#3d3d1a;font-weight:600;text-decoration:none">
                            Ambil Antrian Ulang
                        </a>
                    </div>`;
            } else {
                overlay.innerHTML = `
                    <div style="max-width:420px;width:100%;text-align:center;border:1px solid rgba(255,255,255,0.12);border-radius:1.5rem;padding:3rem 2rem;background:rgba(10,10,10,0.95)">
                        <p style="font-size:3rem">🙏</p>
                        <h2 style="margin-top:1.25rem;font-size:1.75rem;font-weight:700;font-family:inherit">Mohon Maaf, Tiket Sudah Habis Terjual</h2>
                        <p style="margin-top:1rem;font-size:0.875rem;line-height:1.6;color:rgba(255,255,255,0.6)">
                            Seluruh kuota tiket telah terpenuhi. Terima kasih atas antusiasme dan dukunganmu.
                        </p>
                        <a href="${homeUrl}" style="display:inline-block;margin-top:2rem;padding:0.75rem 2rem;border-radius:9999px;background:#D7BD72;color:#3d3d1a;font-weight:600;text-decoration:none">
                            Kembali ke Halaman Utama
                        </a>
                    </div>`;
            }
            document.body.appendChild(overlay);
        }

        function tick() {
            const remaining = Math.max(0, expiresAt - Date.now());
            const secs      = Math.ceil(remaining / 1000);
            const mins      = Math.floor(secs / 60);
            const s         = secs % 60;

            timerLabel.textContent = mins + ':' + String(s).padStart(2, '0') + ' tersisa';
            timerSecs.textContent  = String(secs <= 60 ? s : mins).padStart(2, '0');

            const fraction = totalMs > 0 ? remaining / totalMs : 0;
            ring.style.strokeDashoffset = circumference * (1 - fraction);

            if (remaining <= 0) {
                ring.style.stroke    = '#ef4444';
                timerLabel.style.color = '#ef4444';
                timerSecs.textContent  = '00';
                timerLabel.textContent = 'Waktu habis!';
                sub.textContent        = 'Sesimu telah berakhir.';
                bar.style.borderColor  = 'rgba(239,68,68,0.4)';
                clearInterval(timer);
                fetch(availabilityUrl)
                    .then(r => r.json())
                    .then(data => showExpiredOverlay(data.available))
                    .catch(() => showExpiredOverlay(false));
                return;
            }

            if (secs <= 60) {
                ring.style.stroke      = '#ef4444';
                timerLabel.style.color = '#ef4444';
                bar.style.borderColor  = 'rgba(239,68,68,0.4)';
            } else if (secs <= 120) {
                ring.style.stroke      = '#f97316';
                timerLabel.style.color = '#f97316';
                bar.style.borderColor  = 'rgba(249,115,22,0.4)';
            }
        }

        tick();
        timer = setInterval(tick, 1000);
    })();
</script>
@endsection
