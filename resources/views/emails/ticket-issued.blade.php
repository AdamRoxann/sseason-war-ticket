<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Resmi Anda untuk A SSeason to Bloom</title>
</head>
<body style="margin:0;padding:0;background-color:#1e1e13;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#f4ecd7">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#1e1e13;padding:32px 16px">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px">

                    {{-- Header --}}
                    <tr>
                        <td style="padding-bottom:24px;text-align:center">
                            <p style="margin:0;font-size:10px;font-weight:700;letter-spacing:0.28em;text-transform:uppercase;color:#d7bd72">SS Fashion Show 2026</p>
                        </td>
                    </tr>

                    {{-- Banner --}}
                    <tr>
                        <td style="padding-bottom:24px">
                            <img
                                src="{{ config('app.url') }}/images/final-main-banner.jpg"
                                alt="A SSeason to Bloom – SS Fashion Show 2026"
                                width="580"
                                style="display:block;width:100%;height:auto;border-radius:12px;border:1px solid rgba(215,189,114,0.2)"
                            >
                        </td>
                    </tr>

                    {{-- Card --}}
                    <tr>
                        <td style="background:rgba(0,0,0,0.35);border:1px solid rgba(215,189,114,0.2);border-radius:16px;padding:28px 24px">

                            <p style="margin:0 0 16px;font-size:10px;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72">Tiket Resmi Anda</p>

                            <h1 style="margin:0 0 6px;font-size:22px;font-weight:700;line-height:1.25;color:#f4ecd7">
                                Selamat, {{ $ticket->user->name }}!
                            </h1>
                            <p style="margin:0 0 20px;font-size:13px;color:rgba(244,236,215,0.5)">
                                A SSeason to Bloom · SS Fashion Show 2026
                            </p>

                            {{-- Green confirmed badge --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.3);border-radius:10px;margin-bottom:20px">
                                <tr>
                                    <td style="padding:12px 16px;text-align:center">
                                        <p style="margin:0;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#4ade80">✓ Tiket Aktif — Sudah Tervalidasi</p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px;font-size:13px;line-height:1.7;color:rgba(244,236,215,0.8)">
                                Bukti pembelian Anda telah diverifikasi oleh tim admin kami. Tiket resmi Anda untuk acara <strong style="color:#f4ecd7">A SSeason to Bloom</strong> kini sudah aktif.
                            </p>

                            {{-- Ticket detail --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px">
                                <tr>
                                    <td style="padding:0">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:5px 0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(215,189,114,0.7);width:40%">Nama Peserta</td>
                                                <td style="padding:5px 0;font-size:13px;color:#f4ecd7">{{ $ticket->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kategori Tiket</td>
                                                <td style="padding:5px 0;font-size:13px;color:#f4ecd7">{{ $ticket->category?->name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kode Tiket</td>
                                                <td style="padding:5px 0;font-size:11px;font-family:monospace;color:rgba(244,236,215,0.65);word-break:break-all">{{ $ticket->public_code }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Status</td>
                                                <td style="padding:5px 0">
                                                    <span style="display:inline-block;font-size:11px;font-weight:700;padding:2px 10px;border-radius:999px;background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.35);color:#4ade80">
                                                        Aktif
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px;font-size:12px;line-height:1.65;color:rgba(244,236,215,0.65)">
                                QR Code tiket Anda tersedia di halaman tiket. Silakan unduh PDF tiket melalui tombol di bawah untuk mendapatkan QR Code Anda.
                            </p>

                            {{-- Schedule --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px">
                                <tr>
                                    <td style="padding:0 0 8px">
                                        <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#d7bd72">Jadwal Tukar Gelang</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:12px;line-height:1.75;color:rgba(244,236,215,0.8)">
                                        <p style="margin:0 0 3px">Lokasi: <strong style="color:#f4ecd7">Tennis Indoor Senayan</strong></p>
                                        <p style="margin:0 0 3px">• <strong style="color:#f4ecd7">Senin, 7 Des 2026:</strong> Jam 10.00 – 22.00 WIB</p>
                                        <p style="margin:0 0 10px">• <strong style="color:#f4ecd7">Selasa, 8 Des 2026:</strong> Jam 08.00 – 10.00 WIB <span style="color:#f87171;font-weight:600">(Lewat jam 10.00, QR hangus)</span></p>
                                        <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#d7bd72">A SSeason to Bloom</p>
                                        <p style="margin:4px 0 2px;font-size:12px;color:rgba(244,236,215,0.8)">Tennis Indoor Senayan</p>
                                        <p style="margin:0 0 2px;font-size:12px;color:rgba(244,236,215,0.8)">Selasa, 8 Desember 2026 — Jam 14.00 WIB</p>
                                        <p style="margin:3px 0 0;font-size:11px;color:#f87171;font-weight:600">(Pintu ditutup jam 14.00 WIB)</p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Divider --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px">
                                <tr><td style="border-top:1px solid rgba(255,255,255,0.08);font-size:0;line-height:0">&nbsp;</td></tr>
                            </table>

                            {{-- TnC heading --}}
                            <p style="margin:0 0 12px;font-size:10px;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:#d7bd72">Syarat, Ketentuan &amp; Tata Tertib Peserta Acara</p>

                            {{-- Section 1 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#d7bd72">1. Keaslian Tiket &amp; Ketentuan Anti-Calo</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Tiket resmi hanya diterbitkan melalui website resmi SS Fashion dan email peserta yang sudah lolos pengecekan.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• 1 Kode QR hanya berlaku untuk 1 orang dan 1 kali penukaran gelang.</p>
                            <p style="margin:0 0 14px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Tiket ini 100% GRATIS dan tidak diperjualbelikan. Penyelenggara tidak bertanggung jawab atas penipuan akibat transaksi di luar kanal resmi.</p>

                            {{-- Section 2 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#d7bd72">2. Jadwal &amp; Aturan Penukaran Gelang</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Peserta wajib menukarkan Kode QR menjadi gelang masuk di Tennis Indoor Senayan sesuai jadwal di atas.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Saat penukaran cukup tunjukkan Kode QR asli dari website atau email (foto/screenshot tidak berlaku).</p>
                            <p style="margin:0 0 14px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Penyelenggara berhak menolak penukaran apabila Kode QR tidak valid atau sudah pernah di-scan.</p>

                            {{-- Section 3 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#d7bd72">3. Aturan Masuk Ruangan &amp; Pemakaian Gelang</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Pintu masuk venue dibuka pukul 13.00–14.00 WIB. Setelah 14.00 WIB akses ditutup.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Wajib memakai gelang selama acara berlangsung.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Dilarang keluar-masuk ruangan setelah acara dimulai.</p>
                            <p style="margin:0 0 14px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Posisi tempat duduk ditentukan oleh panitia pada hari H.</p>

                            {{-- Section 4 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#d7bd72">4. Ketentuan Usia Anak</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Anak di bawah 3 tahun tidak diperkenankan masuk ke dalam area acara.</p>
                            <p style="margin:0 0 14px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Anak usia 3 tahun ke atas wajib memiliki tiket sendiri dan didampingi orang tua/wali.</p>

                            {{-- Section 5 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#f87171">5. Barang Bawaan &amp; Hal yang Dilarang</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">✕ Membawa/mengonsumsi makanan atau minuman dari luar ke area acara.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">✕ Merokok termasuk rokok elektrik (Vape, IQOS, Pod, dll) di seluruh area acara.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">✕ Membawa benda tajam/berbahaya, narkoba, minuman beralkohol, atau bahan peledak.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">✕ Membawa kamera profesional (DSLR/Mirrorless berlensa panjang), tripod, atau tongsis.</p>
                            <p style="margin:0 0 14px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">✕ Membawa hewan peliharaan ke dalam lokasi acara.</p>

                            {{-- Section 6 --}}
                            <p style="margin:0 0 4px;font-size:11px;font-weight:700;color:#d7bd72">6. Wewenang Penyelenggara &amp; Force Majeure</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Penyelenggara berhak menolak/mengeluarkan peserta yang melanggar ketentuan.</p>
                            <p style="margin:0 0 3px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Dalam keadaan darurat (Force Majeure), penyelenggara berhak membatalkan atau mengubah jadwal acara.</p>
                            <p style="margin:0 0 24px;font-size:12px;line-height:1.6;color:rgba(244,236,215,0.75)">• Penyelenggara berhak mengubah syarat &amp; ketentuan sewaktu-waktu demi kelancaran acara.</p>

                            {{-- CTA Buttons --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px">
                                <tr>
                                    <td align="center" style="padding-bottom:10px">
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                           style="display:inline-block;padding:0.75rem 2rem;border-radius:9999px;background:#d7bd72;color:#29291b;font-weight:700;font-size:0.875rem;text-decoration:none">
                                            Buka Tiket &amp; QR Code
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                           style="display:inline-block;padding:0.6rem 1.75rem;border-radius:9999px;border:1px solid rgba(215,189,114,0.4);color:#d7bd72;font-weight:600;font-size:0.8rem;text-decoration:none">
                                            Unduh PDF Tiket
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            @php $waNumber = \App\Models\Setting::get('admin_wa_number', ''); @endphp
                            @if($waNumber)
                            <p style="margin:0 0 16px;font-size:12px;line-height:1.65;color:rgba(244,236,215,0.7)">
                                Jika ada pertanyaan, silakan hubungi Admin WhatsApp kami di
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNumber) }}"
                                   style="color:#d7bd72;text-decoration:none;font-weight:600">{{ $waNumber }}</a>.
                            </p>
                            @endif

                            <p style="margin:0;font-size:13px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Sampai jumpa di acara!<br>
                                <strong style="color:#f4ecd7">Tim SS Fashion</strong>
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:24px 0 0;text-align:center">
                            <p style="margin:0;font-size:11px;color:rgba(244,236,215,0.3);line-height:1.8">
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
