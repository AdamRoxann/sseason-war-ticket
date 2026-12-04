@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-3xl py-16 text-center">

    <p class="text-xs uppercase tracking-[.3em] text-gold">SS Fashion Show 2026</p>
    <h1 class="mt-4 font-display text-4xl md:text-5xl">Ruang Tunggu Pendaftaran<br><span class="text-gold">A SSeason to Bloom</span></h1>

    <p id="war-subtitle" class="mx-auto mt-6 max-w-xl" style="color:rgba(244,236,215,0.75);line-height:1.8">
        Halaman pembelian tiket akan dibuka otomatis pada pukul
        <strong style="color:#f4ecd7">{{ $event->registration_opens_at?->timezone('Asia/Jakarta')->format('H.i') ?? '—' }} WIB</strong>.
        Anda sudah berada di tempat yang tepat.
    </p>

    <div id="countdown-card" class="my-10 rounded-3xl border border-gold/30 bg-black/20 p-8">

        <p class="text-xs uppercase tracking-widest" style="color:rgba(244,236,215,0.5)">Penjualan dibuka dalam</p>

        <p id="countdown" class="mt-4 font-display text-5xl md:text-6xl text-gold tracking-widest">Memuat…</p>

        <p id="countdown-labels" class="mt-2 text-xs uppercase tracking-widest" style="color:rgba(244,236,215,0.35)">Jam &nbsp;:&nbsp; Menit &nbsp;:&nbsp; Detik</p>

        <p id="countdown-date" class="mt-5 text-sm" style="color:rgba(244,236,215,0.55)">
            {{ $event->registration_opens_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? 'Akan Diumumkan' }} WIB
        </p>

    </div>

    <form id="queue-entry-form" method="POST" action="{{ route('waiting-room.enter') }}" class="mb-8">
        @csrf
        <div id="queue-entry-wrapper" style="display:none;flex-direction:column;align-items:center;gap:0.5rem">
            <span style="font-size:2rem;animation:bounce-down 0.7s ease-in-out infinite">👇</span>
            <button
                type="button"
                id="queue-entry-button"
                class="rounded-full bg-gold px-9 py-4 font-semibold text-olive"
                style="animation:pulse-glow 1.4s ease-in-out infinite"
                onclick="handleQueueEntry()"
            >Masuk Ruang Tunggu</button>
        </div>
    </form>
    <style>
        @keyframes bounce-down {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(8px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(215,189,114,0.5); }
            50%       { box-shadow: 0 0 0 12px rgba(215,189,114,0); }
        }
    </style>

    @if($ktpReuploadOn)
    @include('partials.ktp-reupload-modal')
    @endif

    {{-- KTP Not Verified Modal --}}
    <div id="ktp-warning-modal" onclick="document.getElementById('ktp-warning-modal').style.display='none'" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,0.82);backdrop-filter:blur(6px)">
        <div onclick="event.stopPropagation()" style="max-width:420px;width:100%;border:1px solid rgba(239,68,68,0.3);border-radius:1.5rem;background:#1a0f0f;padding:2rem;text-align:center">
            <div style="font-size:2.5rem;margin-bottom:1rem">⏳</div>
            <h2 style="margin:0 0 0.75rem;font-size:1.2rem;font-weight:700;color:#f4ecd7">KTP Sedang Diverifikasi</h2>
            <p style="margin:0 0 1.5rem;font-size:0.875rem;color:rgba(244,236,215,0.65);line-height:1.7">KTP kamu sedang dalam proses verifikasi. Mohon tunggu sekitar <strong style="color:#f4ecd7">15–30 menit</strong> sebelum memasuki ruang tunggu.</p>
            <button onclick="document.getElementById('ktp-warning-modal').style.display='none'" style="padding:0.65rem 2rem;border-radius:9999px;background:#d7bd72;color:#1a1a0f;font-weight:700;font-size:0.875rem;border:none;cursor:pointer">Oke, Mengerti</button>
        </div>
    </div>

    {{-- TnC Modal --}}
    <div id="tnc-modal" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,0.78);backdrop-filter:blur(6px)">
        <div style="max-width:600px;width:100%;border:1px solid rgba(215,189,114,0.25);border-radius:1.5rem;background:#1a1a0f;display:flex;flex-direction:column;max-height:90vh">

            {{-- Header --}}
            <div style="padding:1.5rem 1.75rem 1rem;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;align-items:flex-start;justify-content:space-between;gap:1rem">
                <div>
                    <p style="font-size:0.7rem;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72;margin:0 0 0.4rem">SS Fashion Show 2026</p>
                    <h2 style="margin:0;font-size:1.25rem;font-weight:700;color:#f4ecd7">Syarat & Ketentuan War Tiket</h2>
                </div>
                <button onclick="document.getElementById('tnc-modal').style.display='none'" style="display:flex;align-items:center;justify-content:center;width:2rem;height:2rem;border-radius:9999px;background:rgba(255,255,255,0.07);color:rgba(244,236,215,0.6);font-size:1.1rem;line-height:1;text-decoration:none;flex-shrink:0;margin-top:0.1rem;border:none;cursor:pointer" aria-label="Tutup">&times;</button>
            </div>

            {{-- Scrollable body --}}
            <div id="tnc-body" style="overflow-y:auto;padding:1.5rem 1.75rem;flex:1;font-size:0.875rem;line-height:1.8;color:rgba(244,236,215,0.8);text-align:left" onscroll="checkTncScroll()">

                <p style="font-weight:700;color:#f4ecd7;margin:0 0 0.5rem">Syarat &amp; Ketentuan Pendaftaran Tiket (Batch 1 - Pembelian TikTok)</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">1. Ketentuan Akun &amp; Identitas (1 Orang = 1 Tiket)</p>
                <p style="margin:0">• Setiap 1 akun / 1 KTP / 1 nomor HP hanya boleh mendaftarkan 1 resi (bukti pembelian) dan hanya berhak mendapatkan maksimal 1 tiket.</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">2. Syarat Bukti Pembelian / Resi TikTok</p>
                <p style="margin:0 0 0.4rem">• Bukti pembelian wajib berupa screenshot (tangkap layar) asli dari aplikasi TikTok Shop resmi SS Fashion dengan tanggal transaksi mulai <strong style="color:#f4ecd7">23 November 2026</strong> dan seterusnya (transaksi sebelum tanggal 23 November tidak berlaku).</p>
                <p style="margin:0 0 0.4rem">• <strong style="color:#f4ecd7">Wajib Pembayaran Non-COD (Lunas):</strong> Pesanan harus sudah dibayar lunas melalui metode non-COD (transfer bank, virtual account, e-wallet, kartu debit/kredit, dll). Pesanan dengan metode pembayaran COD (Bayar di Tempat) tidak berlaku / tidak dapat didaftarkan.</p>
                <p style="margin:0 0 0.4rem">• Nomor pesanan (Order ID), metode pembayaran, tanggal pembelian, dan nama produk harus terlihat utuh, jelas, dan tidak buram/terpotong.</p>
                <p style="margin:0 0 0.4rem">• 1 nomor resi/pesanan hanya bisa digunakan untuk 1 kali pendaftaran (tidak bisa dipakai ulang oleh akun lain).</p>
                <p style="margin:0">• Pesanan yang didaftarkan wajib berstatus berhasil/dibayar (tidak dibatalkan / tidak refund / tidak return). Jika pesanan dibatalkan setelah daftar, tiket otomatis hangus.</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">3. Sanksi Pemalsuan Bukti Belanja</p>
                <p style="margin:0">• Jika terbukti mengunggah bukti pembelian palsu, hasil editan, milik orang lain, atau menggunakan satu resi secara berulang-ulang, maka pendaftaran otomatis dibatalkan (hangus) dan akun Anda diblokir (tidak bisa mendapatkan tiket sama sekali).</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">4. Sistem War Tiket &amp; Kuota Terbatas</p>
                <p style="margin:0 0 0.4rem">• Pendaftaran menggunakan sistem war tiket (siapa cepat dia dapat) dengan kuota yang sangat terbatas.</p>
                <p style="margin:0">• Berhasil mengunggah bukti pembelian belum menjamin otomatis mendapat tiket, karena seluruh data akan dicek terlebih dahulu oleh tim admin (maksimal 1x24 jam) sesuai urutan pendaftaran dan ketersediaan kuota.</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">5. Tiket Gratis &amp; Anti-Calo</p>
                <p style="margin:0 0 0.4rem">• Tiket ini <strong style="color:#f4ecd7">100% GRATIS</strong>, tidak dipungut biaya apa pun, tidak dapat diuangkan, dan dilarang keras untuk diperjualbelikan atau dipindahtangankan kepada orang lain.</p>
                <p style="margin:0">• Penyelenggara tidak bertanggung jawab atas penipuan atau kerugian akibat transaksi jual-beli tiket di luar website resmi SS Fashion.</p>

                <p style="font-weight:700;color:#d7bd72;margin:1.25rem 0 0.4rem">6. Ketentuan Umum &amp; Keputusan Panitia</p>
                <p style="margin:0 0 0.4rem">• Dengan mendaftar, peserta dianggap sudah membaca, memahami, dan menyetujui seluruh aturan acara (termasuk jadwal tukar gelang dan tata tertib di lokasi).</p>
                <p style="margin:0 0 0.4rem">• Panitia berhak membatalkan tiket secara sepihak apabila ditemukan pelanggaran terhadap syarat &amp; ketentuan di atas.</p>
                <p style="margin:0">• Keputusan tim admin dan penyelenggara bersifat mutlak dan tidak dapat diganggu gugat.</p>

                <div style="height:1.5rem"></div>
            </div>

            {{-- Footer --}}
            <div style="padding:1.25rem 1.75rem;border-top:1px solid rgba(255,255,255,0.08)">
                <p id="tnc-scroll-hint" style="font-size:0.75rem;text-align:center;color:rgba(244,236,215,0.4);margin:0 0 1rem">↓ Scroll ke bawah untuk membaca seluruh syarat & ketentuan</p>

                <label id="tnc-agree-label" style="display:none;align-items:flex-start;gap:0.75rem;cursor:pointer;margin-bottom:1rem">
                    <input type="checkbox" id="tnc-agree" style="margin-top:0.2rem;width:1rem;height:1rem;accent-color:#d7bd72;cursor:pointer;flex-shrink:0" disabled>
                    <span style="font-size:0.8rem;line-height:1.6;color:rgba(244,236,215,0.75)">
                        Saya sudah membaca dan setuju dengan Syarat &amp; Ketentuan di atas
                        <span style="color:#f4ecd7;font-weight:600">(1 KTP = 1 Resi, transaksi mulai 27 Nov, pembayaran Non-COD / sudah lunas, dan tidak memalsukan bukti belanja).</span>
                    </span>
                </label>

                <button
                    id="tnc-confirm-btn"
                    type="button"
                    disabled
                    onclick="document.getElementById('tnc-modal').style.display='none'; document.getElementById('queue-entry-form').submit();"
                    style="width:100%;padding:0.85rem;border-radius:9999px;font-weight:700;font-size:0.95rem;cursor:not-allowed;background:rgba(215,189,114,0.25);color:rgba(244,236,215,0.4);border:none;transition:all 0.2s"
                >Masuk Ruang Tunggu</button>
            </div>
        </div>
    </div>

    @error('queue')
        <p class="mb-4 text-sm text-red-300">{{ $message }}</p>
    @enderror

    <div class="mx-auto max-w-lg rounded-2xl border border-gold/20 bg-gold/5 px-6 py-5 text-sm" style="color:#ffffff;font-weight:700;line-height:1.8">
        <span style="color:#d7bd72">PENTING:</span>
        Jangan tutup atau me-refresh (muat ulang) halaman ini. Halaman akan masuk ke antrian secara otomatis saat waktu habis.
    </div>

</div>
<script>
(() => {
    const opensAtValue = @json($event->registration_opens_at?->toIso8601String());
    const opensAt = opensAtValue ? new Date(opensAtValue).getTime() : NaN;
    const display = document.getElementById('countdown');
    const wrapper = document.getElementById('queue-entry-wrapper');

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        const left = opensAt - Date.now();

        if (!Number.isFinite(opensAt)) {
            display.textContent = '— : — : —';
            return;
        }

        if (left <= 0) {
            document.getElementById('countdown-card').style.display = 'none';
            document.getElementById('war-subtitle').textContent = 'Halaman pembelian tiket sudah dibuka, harap masuk ruang tunggu untuk mengikuti antrian war.';
            wrapper.style.display = 'flex';
            return;
        }

        const hours = Math.floor(left / 3600000);
        const mins  = Math.floor(left % 3600000 / 60000);
        const secs  = Math.floor(left % 60000 / 1000);

        display.textContent = pad(hours) + ' : ' + pad(mins) + ' : ' + pad(secs);
    }

    tick();
    setInterval(tick, 1000);
})();

// TnC scroll + checkbox logic
function checkTncScroll() {
    const body = document.getElementById('tnc-body');
    const scrolled = body.scrollTop + body.clientHeight >= body.scrollHeight - 10;
    if (scrolled) {
        const checkbox = document.getElementById('tnc-agree');
        const label = document.getElementById('tnc-agree-label');
        const hint = document.getElementById('tnc-scroll-hint');
        checkbox.disabled = false;
        label.style.display = 'flex';
        hint.style.display = 'none';
    }
}

const _ktpVerified = {{ (
    (in_array(auth()->user()->ktp_status, ['verified', 'adjusted']) || !$ktpGateOn) &&
    !(auth()->user()->ktp_status === 'unverified' && $ktpReuploadOn)
) ? 'true' : 'false' }};

function handleQueueEntry() {
    if (!_ktpVerified) {
        if (typeof showKtpReuploadModal === 'function') {
            showKtpReuploadModal();
        } else {
            document.getElementById('ktp-warning-modal').style.display = 'flex';
        }
        return;
    }
    document.getElementById('tnc-modal').style.display = 'flex';
}

@if($ktpGateOn && is_null(auth()->user()->ktp_status))
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('ktp-warning-modal').style.display = 'flex';
});
@endif

document.getElementById('tnc-agree').addEventListener('change', function () {
    const btn = document.getElementById('tnc-confirm-btn');
    if (this.checked) {
        btn.disabled = false;
        btn.style.cursor = 'pointer';
        btn.style.background = '#d7bd72';
        btn.style.color = '#29291b';
    } else {
        btn.disabled = true;
        btn.style.cursor = 'not-allowed';
        btn.style.background = 'rgba(215,189,114,0.25)';
        btn.style.color = 'rgba(244,236,215,0.4)';
    }
});
</script>
@endsection
