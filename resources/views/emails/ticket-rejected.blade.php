<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mohon Upload Ulang Bukti Pembelian</title>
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

                            <p style="margin:0 0 24px;font-size:11px;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72">Informasi Pendaftaran</p>

                            <h1 style="margin:0 0 8px;font-size:24px;font-weight:700;line-height:1.25;color:#f4ecd7">
                                Halo, {{ $ticket->user->name }}!
                            </h1>
                            <p style="margin:0 0 28px;font-size:14px;color:rgba(244,236,215,0.55)">
                                A SSeason to Bloom · SS Fashion Show 2026
                            </p>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Terima kasih telah mendaftar untuk acara <strong style="color:#f4ecd7">A SSeason to Bloom</strong> dari SS Fashion.
                            </p>

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Setelah dilakukan pengecekan oleh tim admin, pendaftaran Anda belum dapat kami setujui karena:
                            </p>

                            {{-- Reason box --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.3);border-radius:12px;margin-bottom:24px">
                                <tr>
                                    <td style="padding:16px 20px;font-size:14px;line-height:1.7;color:rgba(244,236,215,0.85)">
                                        📋 Foto bukti pembelian TikTok terlihat buram atau nomor pesanan tidak terbaca dengan jelas.
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px;font-size:15px;font-weight:700;color:#f4ecd7">Langkah Selanjutnya:</p>
                            <p style="margin:0 0 28px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Silakan ambil ulang screenshot (tangkap layar) halaman pesanan TikTok Anda dengan jelas (pastikan nomor pesanan dan nama produk terlihat utuh), lalu unggah kembali melalui tombol di bawah ini:
                            </p>

                            {{-- CTA Button --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:32px">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('ticket-war') }}"
                                           style="display:inline-block;padding:0.85rem 2.25rem;border-radius:9999px;background:#d7bd72;color:#29291b;font-weight:700;font-size:0.95rem;text-decoration:none">
                                            Upload Ulang Bukti Pembelian
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 32px;font-size:15px;line-height:1.75;color:rgba(244,236,215,0.85)">
                                Jika mengalami kendala saat mengunggah foto, silakan hubungi Admin WhatsApp kami di
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('admin_wa_number', '')) }}"
                                   style="color:#d7bd72;text-decoration:none;font-weight:600">
                                    {{ \App\Models\Setting::get('admin_wa_number', '-') }}
                                </a>
                                dengan menyertakan nama dan email yang Anda daftarkan agar dapat kami bantu.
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
