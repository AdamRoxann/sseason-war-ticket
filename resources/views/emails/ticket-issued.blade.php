<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Resmi Anda untuk Acara A SSeason to Bloom</title>
</head>
<body style="margin:0;padding:0;background-color:#1e1e13;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#f4ecd7">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#1e1e13;padding:40px 16px">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px">

                    {{-- Header --}}
                    <tr>
                        <td style="padding-bottom:32px;text-align:center">
                            <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:0.28em;text-transform:uppercase;color:#d7bd72">SS Fashion Show 2026</p>
                        </td>
                    </tr>

                    {{-- Banner --}}
                    <tr>
                        <td style="border-radius:16px;overflow:hidden;padding-bottom:32px">
                            <img
                                src="{{ config('app.url') }}/images/final-main-banner.jpg"
                                alt="A SSeason to Bloom – SS Fashion Show 2026"
                                width="600"
                                style="display:block;width:100%;height:auto;border-radius:16px;border:1px solid rgba(215,189,114,0.25)"
                            >
                        </td>
                    </tr>

                    {{-- Card --}}
                    <tr>
                        <td style="background:rgba(0,0,0,0.35);border:1px solid rgba(215,189,114,0.25);border-radius:20px;padding:40px 36px">

                            <p style="margin:0 0 24px;font-size:11px;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72">Tiket Resmi Anda</p>

                            <h1 style="margin:0 0 8px;font-size:26px;font-weight:700;line-height:1.25;color:#f4ecd7">
                                Selamat, {{ $ticket->user->name }}!
                            </h1>
                            <p style="margin:0 0 28px;font-size:14px;color:rgba(244,236,215,0.55)">
                                A SSeason to Bloom · SS Fashion Show 2026
                            </p>

                            {{-- Green confirmed badge --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.3);border-radius:12px;margin-bottom:28px">
                                <tr>
                                    <td style="padding:14px 20px;text-align:center">
                                        <p style="margin:0;font-size:13px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#4ade80">✓ Tiket Aktif — Sudah Tervalidasi</p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Bukti pembelian Anda telah diverifikasi oleh tim admin kami. Tiket resmi Anda untuk acara <strong style="color:#f4ecd7">A SSeason to Bloom</strong> kini sudah aktif.
                            </p>

                            {{-- Ticket detail box --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.07);border:1px solid rgba(215,189,114,0.2);border-radius:12px;margin-bottom:28px">
                                <tr>
                                    <td style="padding:20px 24px">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7);width:40%">Nama Peserta</td>
                                                <td style="padding:6px 0;font-size:14px;color:#f4ecd7">{{ $ticket->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kategori Tiket</td>
                                                <td style="padding:6px 0;font-size:14px;color:#f4ecd7">{{ $ticket->category?->name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kode Tiket</td>
                                                <td style="padding:6px 0;font-size:13px;font-family:monospace;color:rgba(244,236,215,0.7);word-break:break-all">{{ $ticket->public_code }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Status</td>
                                                <td style="padding:6px 0">
                                                    <span style="display:inline-block;font-size:12px;font-weight:700;padding:3px 12px;border-radius:999px;background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.35);color:#4ade80">
                                                        Aktif
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- QR code --}}
                            @if($ticket->qr_path)
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px">
                                <tr>
                                    <td align="center">
                                        <p style="margin:0 0 12px;font-size:13px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kode QR Tiket Anda</p>
                                        <img
                                            src="{{ Storage::disk('public')->url($ticket->qr_path) }}"
                                            alt="QR Code Tiket"
                                            width="200"
                                            style="display:block;width:200px;height:200px;border-radius:12px;border:2px solid rgba(215,189,114,0.3)"
                                        >
                                        <p style="margin:10px 0 0;font-size:11px;color:rgba(244,236,215,0.4)">Tunjukkan kode QR ini kepada panitia saat tukar gelang.</p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            {{-- Schedule box --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.15);border-radius:12px;margin-bottom:28px">
                                <tr>
                                    <td style="padding:20px 24px">
                                        <p style="margin:0 0 14px;font-size:13px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#d7bd72">Jadwal Tukar Gelang</p>
                                        <p style="margin:0 0 6px;font-size:14px;color:rgba(244,236,215,0.85)">Lokasi: <strong style="color:#f4ecd7">Tennis Indoor Senayan</strong></p>
                                        <p style="margin:0 0 4px;font-size:14px;color:rgba(244,236,215,0.85)">• <strong style="color:#f4ecd7">Senin, 7 Desember 2026:</strong> Jam 10.00 – 22.00 WIB</p>
                                        <p style="margin:0 0 14px;font-size:14px;color:rgba(244,236,215,0.85)">• <strong style="color:#f4ecd7">Selasa, 8 Desember 2026:</strong> Jam 08.00 – 10.00 WIB <span style="color:#f87171;font-weight:600">(Lewat jam 10.00 pagi, QR hangus)</span></p>
                                        <p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#d7bd72">Acara Utama</p>
                                        <p style="margin:0 0 2px;font-size:14px;color:rgba(244,236,215,0.85)">Tennis Indoor Senayan</p>
                                        <p style="margin:0 0 2px;font-size:14px;color:rgba(244,236,215,0.85)">Selasa, 8 Desember 2026 — Jam 13.00 WIB</p>
                                        <p style="margin:4px 0 0;font-size:12px;color:#f87171;font-weight:600">(Pintu ditutup jam 13.00 WIB)</p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Syarat & Ketentuan --}}
                            <p style="margin:0 0 14px;font-size:11px;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:#d7bd72">Syarat, Ketentuan &amp; Tata Tertib Peserta Acara — A SSeason to Bloom</p>

                            {{-- Section 1 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.18);border-radius:12px;margin-bottom:10px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#d7bd72">1. Keaslian Tiket &amp; Ketentuan Anti-Calo</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Tiket resmi hanya diterbitkan melalui website resmi SS Fashion dan email masing-masing peserta yang sudah lolos pengecekan.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• 1 Kode QR hanya berlaku untuk 1 orang dan 1 kali penukaran gelang.</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Tiket ini 100% GRATIS dan tidak diperjualbelikan. Penyelenggara tidak bertanggung jawab atas penipuan atau kerugian akibat transaksi jual-beli tiket melalui calo maupun platform di luar kanal resmi SS Fashion.</p>
                                </td></tr>
                            </table>

                            {{-- Section 2 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.18);border-radius:12px;margin-bottom:10px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#d7bd72">2. Jadwal &amp; Aturan Penukaran Gelang (Tanpa KTP)</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Peserta wajib menukarkan Kode QR menjadi gelang masuk di Tennis Indoor Senayan sesuai jadwal berikut:</p>
                                    <p style="margin:0 0 4px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8);padding-left:16px">◦ <strong style="color:#f4ecd7">Senin, 7 Desember 2026:</strong> Jam 10.00 – 22.00 WIB</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8);padding-left:16px">◦ <strong style="color:#f4ecd7">Selasa, 8 Desember 2026:</strong> Jam 08.00 – 10.00 WIB <span style="color:#f87171;font-weight:600">(Lewat jam 10.00 pagi, Kode QR otomatis hangus dan tidak bisa ditukar lagi).</span></p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Saat penukaran, peserta tidak perlu membawa KTP, cukup menunjukkan Kode QR asli langsung dari website SS Fashion atau email (foto/screenshot tidak berlaku).</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Penyelenggara berhak menolak penukaran apabila Kode QR tidak valid atau sudah pernah dipakai/di-scan sebelumnya oleh orang lain.</p>
                                </td></tr>
                            </table>

                            {{-- Section 3 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.18);border-radius:12px;margin-bottom:10px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#d7bd72">3. Aturan Masuk Ruangan &amp; Pemakaian Gelang</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Pintu masuk venue dibuka pukul <strong style="color:#f4ecd7">13.00 WIB</strong> hingga <strong style="color:#f4ecd7">14.00 WIB</strong>. Setelah pukul 14.00 WIB, akses masuk akan ditutup dan peserta yang terlambat tidak dapat memasuki area acara.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Wajib memakai gelang masuk selama acara berlangsung. Peserta yang tidak memakai gelang berhak diminta keluar dari area acara oleh panitia.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Dilarang keluar-masuk ruangan setelah acara dimulai agar tidak mengganggu jalannya acara (jika keluar ruangan, peserta tidak diperkenankan masuk kembali).</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Posisi tempat duduk ditentukan oleh panitia pada saat hari H, dan seluruh peserta wajib duduk serta mengikuti arahan petugas di lapangan.</p>
                                </td></tr>
                            </table>

                            {{-- Section 4 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.18);border-radius:12px;margin-bottom:10px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#d7bd72">4. Ketentuan Usia Anak</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Demi keamanan dan kenyamanan jalannya acara, anak di bawah usia 3 tahun (balita/bayi) tidak diperkenankan masuk ke dalam area konser/acara.</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Anak usia 3 tahun ke atas wajib memiliki tiket/gelang masuk sendiri (1 orang = 1 tiket) dan wajib didampingi oleh orang tua/wali pemegang tiket.</p>
                                </td></tr>
                            </table>

                            {{-- Section 5 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.2);border-radius:12px;margin-bottom:10px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#f87171">5. Barang Bawaan &amp; Hal yang Dilarang di Lokasi</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">✕ Membawa dan mengonsumsi makanan maupun minuman dari luar ke dalam area acara.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">✕ Merokok, termasuk menggunakan rokok elektrik (Vape, IQOS, Pod, dan sejenisnya) di seluruh area acara.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">✕ Membawa benda tajam/berbahaya &amp; barang terlarang, seperti gunting, pisau lipat, cutter, senjata api, bahan peledak, korek api berlebih, obat-obatan terlarang, narkoba, psikotropika, serta minuman beralkohol.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">✕ Membawa kamera profesional (DSLR, Mirrorless berlensa panjang, dan sejenisnya), tripod, atau tongsis yang mengganggu pandangan tamu lain.</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">✕ Membawa hewan peliharaan dalam bentuk apa pun ke dalam lokasi acara.</p>
                                </td></tr>
                            </table>

                            {{-- Section 6 --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.18);border-radius:12px;margin-bottom:32px">
                                <tr><td style="padding:14px 18px">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#d7bd72">6. Wewenang Penyelenggara &amp; Keadaan Darurat (Force Majeure)</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Penyelenggara berhak menolak masuk dan/atau mengeluarkan peserta yang tidak menaati syarat, ketentuan, maupun tata tertib acara di atas.</p>
                                    <p style="margin:0 0 6px;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Dalam keadaan darurat (Force Majeure) seperti bencana alam, wabah penyakit, kerusuhan, atau keadaan darurat lain yang ditetapkan pemerintah, penyelenggara berhak membatalkan dan/atau mengubah jadwal maupun tata letak lokasi acara (venue).</p>
                                    <p style="margin:0;font-size:13px;line-height:1.65;color:rgba(244,236,215,0.8)">• Penyelenggara berhak mengubah atau menambahkan syarat &amp; ketentuan sewaktu-waktu tanpa pemberitahuan terlebih dahulu demi kelancaran acara.</p>
                                </td></tr>
                            </table>

                            {{-- CTA Button --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:32px">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                           style="display:inline-block;padding:0.85rem 2.25rem;border-radius:9999px;background:#d7bd72;color:#29291b;font-weight:700;font-size:0.95rem;text-decoration:none">
                                            Buka Tiket di Website
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Jika ada pertanyaan, silakan hubungi Admin WhatsApp kami di
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('admin_wa_number', '')) }}"
                                   style="color:#d7bd72;text-decoration:none;font-weight:600">
                                    {{ \App\Models\Setting::get('admin_wa_number', '-') }}
                                </a>.
                            </p>

                            <p style="margin:0;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Sampai jumpa di acara!<br>
                                <strong style="color:#f4ecd7">Tim SS Fashion</strong>
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:28px 0 0;text-align:center">
                            <p style="margin:0;font-size:12px;color:rgba(244,236,215,0.3);line-height:1.8">
                                SS Fashion Show 2026 · A SSeason to Bloom<br>
                                Email ini dikirim secara otomatis, harap tidak membalas email ini.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
