@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl py-10 sm:py-12">
    <div class="rounded-3xl bg-cream text-olive shadow-2xl overflow-hidden">
        <div class="p-6 sm:p-8">
            <p class="text-xs uppercase tracking-[.25em]">Sheila Saukia presents</p>
            <h1 class="mt-3 font-display text-4xl">A SSeason to Bloom</h1>
            <div class="my-6 border-t border-olive/20"></div>

            @if($ticket->status === 'pending_validation')

                @if(session('already_registered'))
                    <p class="text-xs text-olive/55 mb-6">Status &amp; Tiket Saya: halaman ini akan diperbarui otomatis setelah pengecekan selesai.</p>
                    <div class="border-t border-olive/15 mb-6"></div>
                @endif

                @if(session('just_checked_out'))
                <div class="rounded-2xl border border-amber-400/20 bg-amber-50/60 px-5 py-4">
                    <p class="font-semibold text-amber-700">Pendaftaran tiket Anda berhasil dikirim!</p>
                    <p class="mt-3 text-xs leading-relaxed text-amber-600">Tim kami akan mengecek bukti pembelian Anda maksimal dalam waktu 1x24 jam.</p>
                </div>
                <div class="mt-4 rounded-2xl border border-amber-400/20 bg-amber-50/60 px-5 py-4">
                    <p class="font-semibold text-amber-700">Sedang Dalam Proses Pengecekan</p>
                    <p class="mt-2 text-xs leading-relaxed text-amber-600">Bukti pembelian Anda sudah kami terima. Pengecekan oleh admin membutuhkan waktu maksimal 1x24 jam. Hasil pengecekan dan kode QR tiket akan muncul di halaman website ini serta dikirimkan ke email yang Anda daftarkan.</p>
                </div>
                @else
                <div class="rounded-2xl border border-amber-400/20 bg-amber-50/60 px-5 py-4">
                    <p class="font-semibold text-amber-700">Pendaftaran Tiket Anda Sudah Kami Terima!</p>
                    <p class="mt-3 text-xs leading-relaxed text-amber-600">Terima kasih, bukti pembelian Anda sudah masuk ke sistem kami dan sedang dalam proses pengecekan (maksimal 1x24 jam). Anda tidak perlu mendaftar ulang. Silakan cek halaman ini atau email Anda secara berkala untuk melihat tiket QR Anda.</p>
                    @php $wa = \App\Models\Setting::get('admin_wa_number', ''); @endphp
                    @if($wa)
                    <p class="mt-3 text-xs text-amber-600">Jika ada pertanyaan, silakan hubungi Admin WhatsApp kami di <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $wa) }}" class="font-semibold text-amber-700">{{ $wa }}</a>.</p>
                    @endif
                </div>
                @endif
                <div class="mt-4 rounded-xl border border-olive/15 px-4 py-3 text-center">
                    <p class="text-xs text-olive/50 uppercase tracking-widest">Nomor Tiket Pendaftaran Anda</p>
                    <p class="mt-1 font-mono text-xs break-all text-olive/70">{{ $ticket->public_code }}</p>
                    @if($ticket->category)
                    <p class="mt-2 text-xs text-olive/50">Kategori Tiket: <span class="font-semibold text-olive/70 uppercase">{{ $ticket->category->name }}</span></p>
                    @endif
                </div>
                <p class="mt-3 text-center text-xs text-olive/50">{{ auth()->user()->name }}</p>

            @elseif($ticket->status === 'hold')
                <div class="rounded-2xl border border-amber-400/20 bg-amber-50/60 px-5 py-4">
                    <p class="font-semibold text-amber-700">Pendaftaran Tiket Anda Sudah Kami Terima!</p>
                    <p class="mt-3 text-xs leading-relaxed text-amber-600">Terima kasih, bukti pembelian Anda sudah masuk ke sistem kami dan sedang dalam proses pengecekan (maksimal 1x24 jam). Anda tidak perlu mendaftar ulang. Silakan cek halaman ini atau email Anda secara berkala untuk melihat tiket QR Anda.</p>
                    @php $wa = \App\Models\Setting::get('admin_wa_number', ''); @endphp
                    @if($wa)
                    <p class="mt-3 text-xs text-amber-600">Jika ada pertanyaan, silakan hubungi Admin WhatsApp kami di <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $wa) }}" class="font-semibold text-amber-700">{{ $wa }}</a>.</p>
                    @endif
                </div>
                <div class="mt-4 rounded-xl border border-olive/15 px-4 py-3 text-center">
                    <p class="text-xs text-olive/50 uppercase tracking-widest">Nomor Tiket Pendaftaran Anda</p>
                    <p class="mt-1 font-mono text-xs break-all text-olive/70">{{ $ticket->public_code }}</p>
                    @if($ticket->category)
                    <p class="mt-2 text-xs text-olive/50">Kategori Tiket: <span class="font-semibold text-olive/70 uppercase">{{ $ticket->category->name }}</span></p>
                    @endif
                </div>
                <p class="mt-3 text-center text-xs text-olive/50">{{ auth()->user()->name }}</p>

            @elseif($ticket->status === 'rejected')
                <div class="mb-6 rounded-2xl border border-red-400/40 bg-red-50 px-6 py-5 text-center">
                    <p class="font-semibold text-red-700">Bukti Ditolak</p>
                    <p class="mt-1 text-xs text-red-600">Bukti pembelianmu tidak diterima. Kamu bisa ikut ticket war lagi dengan bukti yang valid.</p>
                    <a href="{{ route('ticket-war') }}" class="mt-3 inline-block rounded-full bg-red-600 px-5 py-2 text-xs font-semibold text-white hover:bg-red-700">Coba lagi</a>
                </div>

            @else
                {{-- Issued / checked_in --}}
                <div class="mb-5 rounded-2xl border border-green-600/30 bg-green-50 px-5 py-4 text-center">
                    <p class="text-xs font-bold uppercase tracking-widest text-green-700">Tiket Aktif — Sudah Tervalidasi</p>
                </div>

                <p class="text-sm text-center text-olive/70 mb-5 mt-2">Silakan tunjukan Kode QR di bawah ini untuk ditukar menjadi gelang masuk di lokasi acara.</p>

                <div class="my-6 flex justify-center">
                    @if($ticket->qr_path)
                        <img class="h-56 w-56" src="{{ Storage::disk('public')->url($ticket->qr_path) }}" alt="Ticket QR code">
                    @else
                        <p class="text-sm text-olive/60">Kode QR sedang disiapkan.</p>
                    @endif
                </div>

                <p class="text-center text-xs text-olive/50 mb-1">Berlaku untuk 1 orang</p>
                <p class="mt-1 break-all text-center font-mono text-xs text-olive/40">{{ $ticket->public_code }}</p>
                <p class="mt-2 text-center text-sm font-semibold">{{ auth()->user()->name }}</p>

                <div class="my-6 border-t border-olive/15"></div>

                <p class="text-sm font-bold text-olive mb-3">Jadwal Tukar Gelang</p>
                <ul class="text-sm text-olive/70 leading-relaxed space-y-1 mb-3">
                    <li class="flex gap-2"><span class="flex-shrink-0">•</span><span><strong>Senin, 7 Desember 2026:</strong> Jam 10.00 – 22.00 WIB</span></li>
                    <li class="flex gap-2"><span class="flex-shrink-0">•</span><span><strong>Selasa, 8 Desember 2026:</strong> Jam 08.00 – 10.00 WIB <span class="text-red-600 font-semibold">(Lewat jam 10.00 pagi, QR hangus)</span></span></li>
                </ul>
                <p class="text-sm text-olive/70 mb-1">Lokasi: Tennis Indoor Senayan</p>

                <a href="https://maps.app.goo.gl/nTxMvWkCQujR7Bu26" target="_blank" class="block text-left text-xs font-semibold text-olive/60 underline mb-4">Lihat Lokasi Bazaar di Google Maps</a>

                <div class="rounded-2xl border border-olive/15 bg-olive/5 px-4 py-4 text-sm text-olive/75 leading-relaxed">
                    <p class="font-bold text-olive mb-1">A SSeason to Bloom</p>
                    <p>Lokasi: Tennis Indoor Senayan</p>
                    <p>Selasa, 8 Desember 2026 — Jam 14.00 WIB</p>
                    <p class="text-red-600 font-semibold text-xs mt-1">(Pintu ditutup jam 14.00 WIB)</p>
                </div>

                <div class="my-6 border-t border-olive/15"></div>

                {{-- Himbauan --}}
                <div class="rounded-2xl border border-amber-400/20 bg-amber-50/60 px-5 py-4 mb-6">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-700 mb-3">Himbauan</p>
                    <ul class="space-y-2 text-sm text-amber-700 leading-relaxed">
                        <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Mengingat keterbatasan area parkir di kawasan GBK, kami menyarankan para tamu untuk menggunakan transportasi umum, ojek online, atau taksi demi kenyamanan perjalanan menuju lokasi acara.</span></li>
                        <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Untuk memastikan perangkat Anda tetap dapat digunakan selama acara berlangsung, kami menyarankan untuk membawa <strong>powerbank</strong> sebagai sumber daya cadangan.</span></li>
                    </ul>
                </div>

                {{-- Syarat & Ketentuan --}}
                <p class="text-xs font-bold uppercase tracking-widest text-olive mb-4">Syarat, Ketentuan &amp; Tata Tertib Peserta Acara — A SSeason to Bloom</p>

                <div class="space-y-3">

                    <div class="rounded-2xl border border-olive/20 bg-cream/5 px-4 py-3">
                        <p class="text-xs font-bold text-olive mb-2">1. Keaslian Tiket &amp; Ketentuan Anti-Calo</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Tiket resmi hanya diterbitkan melalui website resmi SS Fashion dan email masing-masing peserta yang sudah lolos pengecekan.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>1 Kode QR hanya berlaku untuk 1 orang dan 1 kali penukaran gelang.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Tiket ini 100% GRATIS dan tidak diperjualbelikan. Penyelenggara tidak bertanggung jawab atas penipuan atau kerugian akibat transaksi jual-beli tiket melalui calo maupun platform di luar kanal resmi SS Fashion.</span></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-olive/20 bg-cream/5 px-4 py-3">
                        <p class="text-xs font-bold text-olive mb-2">2. Jadwal &amp; Aturan Penukaran Gelang (Tanpa KTP)</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Peserta wajib menukarkan Kode QR menjadi gelang masuk di Tennis Indoor Senayan sesuai jadwal di atas.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Saat penukaran, peserta tidak perlu membawa KTP, cukup menunjukkan Kode QR asli langsung dari website SS Fashion atau email (foto/screenshot tidak berlaku).</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Penyelenggara berhak menolak penukaran apabila Kode QR tidak valid atau sudah pernah dipakai/di-scan sebelumnya oleh orang lain.</span></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-olive/20 bg-cream/5 px-4 py-3">
                        <p class="text-xs font-bold text-olive mb-2">3. Aturan Masuk Ruangan &amp; Pemakaian Gelang</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Pintu masuk venue dibuka pukul <strong>13.00 WIB</strong> hingga <strong>14.00 WIB</strong>. Setelah pukul 14.00 WIB, akses masuk akan ditutup dan peserta yang terlambat tidak dapat memasuki area acara.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Wajib memakai gelang masuk selama acara berlangsung. Peserta yang tidak memakai gelang berhak diminta keluar dari area acara oleh panitia.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Dilarang keluar-masuk ruangan setelah acara dimulai agar tidak mengganggu jalannya acara (jika keluar ruangan, peserta tidak diperkenankan masuk kembali).</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Posisi tempat duduk ditentukan oleh panitia pada saat hari H, dan seluruh peserta wajib duduk serta mengikuti arahan petugas di lapangan.</span></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-olive/20 bg-cream/5 px-4 py-3">
                        <p class="text-xs font-bold text-olive mb-2">4. Ketentuan Usia Anak</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Demi keamanan dan kenyamanan jalannya acara, anak di bawah usia 3 tahun (balita/bayi) tidak diperkenankan masuk ke dalam area konser/acara.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Anak usia 3 tahun ke atas wajib memiliki tiket/gelang masuk sendiri (1 orang = 1 tiket) dan wajib didampingi oleh orang tua/wali pemegang tiket.</span></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-red-500/20 bg-red-50/40 px-4 py-3">
                        <p class="text-xs font-bold text-red-700 mb-2">5. Barang Bawaan &amp; Hal yang Dilarang di Lokasi</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="text-red-500 flex-shrink-0">✕</span><span>Membawa dan mengonsumsi makanan maupun minuman dari luar ke dalam area acara.</span></li>
                            <li class="flex gap-2"><span class="text-red-500 flex-shrink-0">✕</span><span>Merokok, termasuk menggunakan rokok elektrik (Vape, IQOS, Pod, dan sejenisnya) di seluruh area acara.</span></li>
                            <li class="flex gap-2"><span class="text-red-500 flex-shrink-0">✕</span><span>Membawa benda tajam/berbahaya &amp; barang terlarang, seperti gunting, pisau lipat, cutter, senjata api, bahan peledak, korek api berlebih, obat-obatan terlarang, narkoba, psikotropika, serta minuman beralkohol.</span></li>
                            <li class="flex gap-2"><span class="text-red-500 flex-shrink-0">✕</span><span>Membawa kamera profesional (DSLR, Mirrorless berlensa panjang, dan sejenisnya), tripod, atau tongsis yang mengganggu pandangan tamu lain.</span></li>
                            <li class="flex gap-2"><span class="text-red-500 flex-shrink-0">✕</span><span>Membawa hewan peliharaan dalam bentuk apa pun ke dalam lokasi acara.</span></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-olive/20 bg-cream/5 px-4 py-3">
                        <p class="text-xs font-bold text-olive mb-2">6. Wewenang Penyelenggara &amp; Keadaan Darurat (Force Majeure)</p>
                        <ul class="space-y-1.5 text-sm text-olive/80 leading-relaxed">
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Penyelenggara berhak menolak masuk dan/atau mengeluarkan peserta yang tidak menaati syarat, ketentuan, maupun tata tertib acara di atas.</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Dalam keadaan darurat (Force Majeure) seperti bencana alam, wabah penyakit, kerusuhan, atau keadaan darurat lain yang ditetapkan pemerintah, penyelenggara berhak membatalkan dan/atau mengubah jadwal maupun tata letak lokasi acara (venue).</span></li>
                            <li class="flex gap-2"><span class="flex-shrink-0">•</span><span>Penyelenggara berhak mengubah atau menambahkan syarat &amp; ketentuan sewaktu-waktu tanpa pemberitahuan terlebih dahulu demi kelancaran acara.</span></li>
                        </ul>
                    </div>

                </div>
            @endif
        </div>

    </div>

    @if(session('already_registered') && $ticket->status === 'pending_validation')
    <div class="mt-8 rounded-3xl overflow-hidden">
        <img src="{{ asset('images/final-main-banner.jpg') }}" alt="A SSeason to Bloom" style="display:block;width:100%;height:auto;border-radius:1.5rem">
    </div>
    @endif

    @if(in_array($ticket->status, ['issued', 'checked_in']))
    <p class="mt-5 text-center text-xs text-cream/50">Simpan halaman ini. Tunjukkan kode QR kepada panitia saat tukar gelang.</p>
    @endif
</div>
@endsection
