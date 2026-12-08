<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi OTP</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f4f8; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0284c7 100%); padding: 32px 40px; text-align: center;">
                            <div style="margin-bottom: 8px;">
                                <img src="{{ $message->embed(public_path('storage/logo/logo_bettafishit.png')) }}" alt="BettafishIT Logo" style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <p style="color: #bae6fd; font-size: 12px; margin: 6px 0 0; letter-spacing: 2px; text-transform: uppercase;">Premium Betta Fish Store</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="color: #0c4a6e; font-size: 20px; font-weight: 700; margin: 0 0 8px;">Verifikasi Akun Anda</h2>
                            <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                                Halo <strong style="color: #0c4a6e;">{{ $userName }}</strong>,<br>
                                Gunakan kode OTP berikut untuk memverifikasi akun Anda:
                            </p>

                            <!-- OTP Code -->
                            <div style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border: 2px dashed #0284c7; border-radius: 16px; padding: 28px; text-align: center; margin: 24px 0;">
                                <p style="color: #64748b; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; margin: 0 0 12px; font-weight: 600;">Kode Verifikasi</p>
                                <p style="color: #0c4a6e; font-size: 40px; font-weight: 900; letter-spacing: 12px; margin: 0; font-family: 'Courier New', monospace;">{{ $otp }}</p>
                            </div>

                            <!-- Warning -->
                            <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px; padding: 14px 18px; margin: 24px 0;">
                                <p style="color: #92400e; font-size: 12px; margin: 0; line-height: 1.5;">
                                    ⏱️ Kode ini berlaku selama <strong>5 menit</strong>. Jangan bagikan kode ini kepada siapapun.
                                </p>
                            </div>

                            <p style="color: #94a3b8; font-size: 12px; line-height: 1.6; margin: 24px 0 0;">
                                Jika Anda tidak mendaftar di BettafishIT, abaikan email ini.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 40px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                                &copy; {{ date('Y') }} BettafishIT — Premium Betta Fish Store
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
