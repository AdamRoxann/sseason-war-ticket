<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            background: #1e1e13;
            color: #f4ecd7;
            font-size: 9pt;
            line-height: 1.35;
        }

        .page {
            padding: 12px 18px;
            max-width: 600px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 6px;
        }
        .header-eyebrow {
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #d7bd72;
        }

        .card {
            background: #2a2a1c;
            border: 1px solid rgba(215,189,114,0.3);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 8px;
        }

        .section-label {
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #d7bd72;
            margin-bottom: 5px;
        }

        h1 {
            font-size: 13pt;
            font-weight: 700;
            color: #f4ecd7;
            margin-bottom: 1px;
        }
        .subtitle {
            font-size: 8pt;
            color: rgba(244,236,215,0.5);
            margin-bottom: 6px;
        }

        .badge-green {
            display: inline-block;
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.35);
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #4ade80;
            margin-bottom: 6px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            background: rgba(215,189,114,0.06);
            border: 1px solid rgba(215,189,114,0.2);
            border-radius: 8px;
        }
        .details-table td {
            padding: 3px 9px;
            font-size: 8pt;
            vertical-align: top;
        }
        .details-table .label {
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(215,189,114,0.75);
            width: 36%;
        }
        .details-table .value { color: #f4ecd7; }
        .mono {
            font-family: 'Courier New', monospace;
            font-size: 7pt;
            color: rgba(244,236,215,0.7);
            word-break: break-all;
        }

        .qr-section {
            text-align: center;
            margin-bottom: 6px;
        }
        .qr-label {
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(215,189,114,0.7);
            margin-bottom: 4px;
        }
        .qr-hint {
            font-size: 6.5pt;
            color: rgba(244,236,215,0.4);
            margin-top: 3px;
        }

        .schedule-box {
            background: rgba(215,189,114,0.05);
            border: 1px solid rgba(215,189,114,0.18);
            border-radius: 8px;
            padding: 6px 10px;
            margin-bottom: 6px;
        }
        .schedule-box p { margin-bottom: 1px; font-size: 7.5pt; color: rgba(244,236,215,0.85); }
        .schedule-box strong { color: #f4ecd7; }
        .red { color: #f87171; font-weight: 700; }

        .rules-box {
            border-radius: 7px;
            padding: 5px 8px;
        }
        .rules-green {
            background: rgba(34,197,94,0.05);
            border: 1px solid rgba(34,197,94,0.22);
        }
        .rules-red {
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.22);
        }
        .rules-title-green {
            font-size: 5.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #4ade80;
            margin-bottom: 3px;
        }
        .rules-title-red {
            font-size: 5.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #f87171;
            margin-bottom: 3px;
        }
        .rules-box p {
            font-size: 6pt;
            color: rgba(244,236,215,0.82);
            margin-bottom: 1px;
            line-height: 1.3;
        }
        .rules-box p:last-child { margin-bottom: 0; }

        .footer {
            text-align: center;
            margin-top: 6px;
            font-size: 6.5pt;
            color: rgba(244,236,215,0.3);
            line-height: 1.6;
        }

        .divider {
            border: none;
            border-top: 1px solid rgba(215,189,114,0.15);
            margin: 6px 0;
        }
    </style>
</head>
<body>
<div class="page">

    <div class="header">
        <p class="header-eyebrow">SS Fashion Show 2026 — Tiket Resmi</p>
    </div>

    @php
        $bannerPath   = public_path('images/final-main-banner-landscape.jpg');
        $bannerBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bannerPath));
    @endphp
    <img src="{{ $bannerBase64 }}" alt="A SSeason to Bloom" style="width:100%;border-radius:10px;display:block;margin-bottom:8px">

    <div class="card">
        <p class="section-label">Tiket Resmi Anda</p>

        <h1>Selamat, {{ $ticket->user->name }}!</h1>
        <p class="subtitle">A SSeason to Bloom · SS Fashion Show 2026</p>

        @php
            $qrLocalPath = public_path('storage/' . $ticket->qr_path);
            $qrBase64    = ($ticket->qr_path && file_exists($qrLocalPath))
                ? 'data:image/png;base64,' . base64_encode(file_get_contents($qrLocalPath))
                : null;
        @endphp

        {{-- Badge row + QR label row aligned --}}
        <table style="width:100%;border-collapse:collapse;margin-bottom:4px">
            <tr>
                <td style="vertical-align:middle">
                    <span class="badge-green">Tiket Aktif — Sudah Tervalidasi</span>
                </td>
                @if($qrBase64)
                <td style="width:106px;text-align:center;vertical-align:middle">
                    <p class="qr-label">Kode QR Tiket Anda</p>
                </td>
                @endif
            </tr>
        </table>

        {{-- Details + QR side by side --}}
        <table style="width:100%;border-collapse:collapse;margin-bottom:6px">
            <tr>
                <td style="vertical-align:top;padding-right:8px">
                    <table class="details-table">
                        <tr>
                            <td class="label">Nama Peserta</td>
                            <td class="value">{{ $ticket->user->name }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kategori Tiket</td>
                            <td class="value">{{ $ticket->category?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kode Tiket</td>
                            <td class="value mono">{{ $ticket->public_code }}</td>
                        </tr>
                        <tr>
                            <td class="label">Status</td>
                            <td class="value"><span style="color:#4ade80;font-weight:700">Aktif</span></td>
                        </tr>
                    </table>
                </td>
                @if($qrBase64)
                <td style="vertical-align:top;text-align:center;width:106px">
                    <img src="{{ $qrBase64 }}" alt="QR Code" style="width:90px;height:90px;border:2px solid rgba(215,189,114,0.35);border-radius:7px;display:inline-block">
                    <p class="qr-hint">Tunjukkan ke panitia</p>
                </td>
                @endif
            </tr>
        </table>

        <hr class="divider">

        {{-- Schedule --}}
        <div class="schedule-box">
            <p class="section-label" style="margin-bottom:4px">Jadwal Tukar Gelang</p>
            <p>Lokasi: <strong>Tennis Indoor Senayan</strong></p>
            <p>• <strong>Senin, 7 Des 2026:</strong> Jam 10.00 – 22.00 WIB</p>
            <p>• <strong>Selasa, 8 Des 2026:</strong> Jam 08.00 – 10.00 WIB <span class="red">(Lewat 10.00 pagi, QR hangus)</span></p>
            <p style="margin-top:3px"><strong>Acara Utama:</strong> Tennis Indoor Senayan — Selasa, 8 Des 2026 — Jam 14.00 WIB <span class="red">(Pintu tutup 14.00 WIB)</span></p>
        </div>

        <hr class="divider">

        {{-- Syarat & Ketentuan --}}
        <p class="section-label">Syarat, Ketentuan &amp; Tata Tertib Peserta Acara — A SSeason to Bloom</p>

        <table style="width:100%;border-collapse:collapse;margin-bottom:3px">
            <tr>
                <td style="width:50%;vertical-align:top;padding-right:3px">
                    <div class="rules-box" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.2);border-radius:6px;padding:5px 7px;margin-bottom:3px">
                        <p style="font-size:5.5pt;font-weight:700;color:#d7bd72;margin-bottom:3px">1. Keaslian Tiket &amp; Anti-Calo</p>
                        <p>&bull;&nbsp; Tiket hanya diterbitkan via website resmi &amp; email peserta yang lolos pengecekan.</p>
                        <p>&bull;&nbsp; 1 Kode QR = 1 orang, 1 kali penukaran gelang.</p>
                        <p>&bull;&nbsp; Tiket 100% GRATIS. Penyelenggara tidak bertanggung jawab atas penipuan akibat jual-beli tiket di luar kanal resmi.</p>
                    </div>
                    <div class="rules-box" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.2);border-radius:6px;padding:5px 7px;margin-bottom:3px">
                        <p style="font-size:5.5pt;font-weight:700;color:#d7bd72;margin-bottom:3px">3. Masuk Ruangan &amp; Pemakaian Gelang</p>
                        <p>&bull;&nbsp; Pintu dibuka pukul <strong style="color:#f4ecd7">13.00–14.00 WIB</strong>. Lewat 14.00 WIB akses ditutup.</p>
                        <p>&bull;&nbsp; Wajib pakai gelang selama acara berlangsung.</p>
                        <p>&bull;&nbsp; Dilarang keluar-masuk setelah acara dimulai (tidak diperkenankan masuk kembali).</p>
                        <p>&bull;&nbsp; Posisi duduk ditentukan panitia, ikuti arahan petugas.</p>
                    </div>
                    <div class="rules-box" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.2);border-radius:6px;padding:5px 7px">
                        <p style="font-size:5.5pt;font-weight:700;color:#d7bd72;margin-bottom:3px">6. Wewenang Penyelenggara &amp; Force Majeure</p>
                        <p>&bull;&nbsp; Penyelenggara berhak menolak/mengeluarkan peserta yang melanggar ketentuan.</p>
                        <p>&bull;&nbsp; Dalam keadaan darurat (Force Majeure), penyelenggara berhak membatalkan/mengubah jadwal atau venue.</p>
                        <p>&bull;&nbsp; Penyelenggara berhak mengubah syarat &amp; ketentuan sewaktu-waktu.</p>
                    </div>
                </td>
                <td style="width:50%;vertical-align:top;padding-left:3px">
                    <div class="rules-box" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.2);border-radius:6px;padding:5px 7px;margin-bottom:3px">
                        <p style="font-size:5.5pt;font-weight:700;color:#d7bd72;margin-bottom:3px">2. Jadwal Penukaran Gelang (Tanpa KTP)</p>
                        <p>&bull;&nbsp; Tukar Kode QR di Tennis Indoor Senayan:</p>
                        <p style="padding-left:8px">&ndash; <strong style="color:#f4ecd7">Senin 7 Des:</strong> 10.00–22.00 WIB</p>
                        <p style="padding-left:8px">&ndash; <strong style="color:#f4ecd7">Selasa 8 Des:</strong> 08.00–10.00 WIB <span style="color:#f87171">(Lewat 10.00 pagi QR hangus).</span></p>
                        <p>&bull;&nbsp; Cukup tunjukkan QR asli dari website/email (foto/screenshot tidak berlaku).</p>
                        <p>&bull;&nbsp; QR tidak valid atau sudah dipakai orang lain akan ditolak.</p>
                    </div>
                    <div class="rules-box" style="background:rgba(215,189,114,0.05);border:1px solid rgba(215,189,114,0.2);border-radius:6px;padding:5px 7px;margin-bottom:3px">
                        <p style="font-size:5.5pt;font-weight:700;color:#d7bd72;margin-bottom:3px">4. Ketentuan Usia Anak</p>
                        <p>&bull;&nbsp; Anak &lt; 3 tahun tidak diperkenankan masuk area acara.</p>
                        <p>&bull;&nbsp; Anak 3 tahun ke atas wajib memiliki tiket sendiri (1 orang = 1 tiket) &amp; didampingi orang tua/wali.</p>
                    </div>
                    <div class="rules-box rules-red" style="border-radius:6px;padding:5px 7px">
                        <p style="font-size:5.5pt;font-weight:700;color:#f87171;margin-bottom:3px">5. Barang &amp; Hal yang Dilarang</p>
                        <p>&bull;&nbsp; Makanan/minuman dari luar area acara.</p>
                        <p>&bull;&nbsp; Rokok &amp; rokok elektrik (Vape, IQOS, Pod, dll).</p>
                        <p>&bull;&nbsp; Benda tajam/berbahaya, senjata, narkoba, alkohol, bahan peledak.</p>
                        <p>&bull;&nbsp; Kamera profesional (DSLR/Mirrorless), tripod, tongsis.</p>
                        <p>&bull;&nbsp; Hewan peliharaan.</p>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <div class="footer">
        SS Fashion Show 2026 · A SSeason to Bloom<br>
        Dokumen ini digenerate secara otomatis. Simpan sebagai bukti tiket Anda.
    </div>

</div>
</body>
</html>
