<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Tiket Diterima</title>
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

                    {{-- Banner image --}}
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

                            <p style="margin:0 0 24px;font-size:11px;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72">Konfirmasi Pendaftaran</p>

                            <h1 style="margin:0 0 8px;font-size:26px;font-weight:700;line-height:1.25;color:#f4ecd7">
                                Halo, {{ $ticket->user->name }}!
                            </h1>
                            <p style="margin:0 0 28px;font-size:14px;color:rgba(244,236,215,0.55)">
                                A SSeason to Bloom · SS Fashion Show 2026
                            </p>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Terima kasih telah mendaftar untuk acara <strong style="color:#f4ecd7">A SSeason to Bloom</strong> dari SS Fashion.
                            </p>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Data pendaftaran dan foto bukti pembelian Anda sudah berhasil kami terima. Saat ini, tim admin kami sedang melakukan pengecekan data Anda yang membutuhkan waktu maksimal <strong style="color:#f4ecd7">1×24 jam</strong>.
                            </p>

                            <p style="margin:0 0 32px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Jika bukti pembelian sudah disetujui, kami akan mengirimkan <strong style="color:#f4ecd7">Tiket Kode QR</strong> ke email ini dan tiket tersebut juga akan otomatis muncul di website SS Fashion.
                            </p>

                            {{-- Ticket detail box --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(215,189,114,0.07);border:1px solid rgba(215,189,114,0.2);border-radius:12px;margin-bottom:32px">
                                <tr>
                                    <td style="padding:20px 24px">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7);width:40%">Nama</td>
                                                <td style="padding:6px 0;font-size:14px;color:#f4ecd7">{{ $ticket->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Kategori</td>
                                                <td style="padding:6px 0;font-size:14px;color:#f4ecd7">{{ $ticket->category?->name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Status</td>
                                                <td style="padding:6px 0">
                                                    <span style="display:inline-block;font-size:12px;font-weight:700;padding:3px 12px;border-radius:999px;background:rgba(251,191,36,0.15);border:1px solid rgba(251,191,36,0.4);color:#fbbf24">
                                                        Sedang Dicek
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:rgba(215,189,114,0.7)">Acara</td>
                                                <td style="padding:6px 0;font-size:14px;color:#f4ecd7">{{ $ticket->event?->name ?? 'A SSeason to Bloom' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 32px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Jika ada pertanyaan, silakan hubungi Admin WhatsApp kami di
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('admin_wa_number', '')) }}"
                                   style="color:#d7bd72;text-decoration:none;font-weight:600">
                                    {{ \App\Models\Setting::get('admin_wa_number', '-') }}
                                </a>.
                            </p>

                            <p style="margin:0;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Salam hangat,<br>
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
