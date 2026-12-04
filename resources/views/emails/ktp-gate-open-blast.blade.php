<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ada kabar baik buat kamu</title>
</head>
<body style="margin:0;padding:0;background-color:#ffffff;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#1a1a1a">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#ffffff;padding:40px 16px">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px">

                    <tr>
                        <td style="padding-bottom:28px">
                            <p style="margin:0;font-size:12px;color:#888888">SS Fashion Show 2026</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-bottom:24px;border-bottom:1px solid #eeeeee">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Halo {{ $user->name }},
                            </p>
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Ada kabar baik buat kamu. Kalau sebelumnya belum sempat ikut war tiket <strong>A SSeason to Bloom</strong>, sekarang bisa coba lagi — slot masih tersedia.
                            </p>
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Siapkan bukti belanja TikTok kamu dari Official Store SS Fashion Show, lalu langsung masuk ke halaman war tiket sebelum kursinya penuh.
                            </p>
                            <p style="margin:0 0 24px;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Klik link di bawah ini untuk mulai:
                            </p>
                            <p style="margin:0 0 24px">
                                <a href="{{ route('ticket-war') }}" style="font-size:16px;color:#b8973a;font-weight:600;text-decoration:underline">{{ route('ticket-war') }}</a>
                            </p>
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Ada pertanyaan? Hubungi kami di WhatsApp:
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('admin_wa_number', '')) }}" style="color:#b8973a;text-decoration:none;font-weight:600">{{ \App\Models\Setting::get('admin_wa_number', '-') }}</a>
                            </p>
                            <p style="margin:0;font-size:16px;line-height:1.6;color:#1a1a1a">
                                Salam,<br>
                                Tim SS Fashion Show
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-top:24px">
                            <p style="margin:0;font-size:12px;color:#aaaaaa;line-height:1.8">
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
