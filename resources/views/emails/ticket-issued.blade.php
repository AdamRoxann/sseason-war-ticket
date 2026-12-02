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

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;background:rgba(215,189,114,0.12);border:1px solid rgba(215,189,114,0.4);border-radius:10px">
                                <tr>
                                    <td style="padding:14px 16px;text-align:center">
                                        <p style="margin:0;font-size:15px;font-weight:700;color:#d7bd72;line-height:1.5">📎 PDF tiket sudah terlampir di email ini.</p>
                                        <p style="margin:6px 0 0;font-size:13px;color:rgba(244,236,215,0.8)">Harap unduh dan simpan PDF tiket Anda. QR Code untuk penukaran gelang tersedia di dalam PDF tersebut.</p>
                                    </td>
                                </tr>
                            </table>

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

                            {{-- CTA Button --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                           style="display:inline-block;padding:0.75rem 2rem;border-radius:9999px;background:#d7bd72;color:#29291b;font-weight:700;font-size:0.875rem;text-decoration:none">
                                            Buka Tiket &amp; QR Code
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
