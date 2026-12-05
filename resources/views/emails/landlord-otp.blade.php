<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URHP UiTM Jasin — Email Verification Code</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 36px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 520px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(59, 7, 100, 0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- UiTM Royal Purple Header Banner -->
                    <tr>
                        <td align="center" style="background-color: #3b0764; background: linear-gradient(135deg, #3b0764 0%, #581c87 100%); padding: 32px 24px 26px 24px;">
                            <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                <tr>
                                    <td align="center" style="background-color: #ffffff; padding: 8px 20px; border-radius: 14px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);">
                                        @if(isset($message) && file_exists(public_path('images/uitm-logo.png')))
                                            <img src="{{ $message->embed(public_path('images/uitm-logo.png')) }}" alt="Universiti Teknologi MARA" style="height: 46px; max-width: 200px; object-fit: contain; display: block;">
                                        @else
                                            <img src="{{ asset('images/uitm-logo.png') }}" alt="Universiti Teknologi MARA" style="height: 46px; max-width: 200px; object-fit: contain; display: block;">
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <div style="font-size: 13px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; color: #ffffff; margin-top: 16px;">
                                Unit Residensi &amp; Hospitaliti Pelajar (URHP)
                            </div>
                            <div style="font-size: 11px; color: #e9d5ff; margin-top: 3px; font-weight: 500;">
                                UiTM Melaka Branch Jasin Campus &bull; URHP Portal
                            </div>
                        </td>
                    </tr>

                    <!-- Card Body -->
                    <tr>
                        <td style="padding: 34px 30px 28px 30px;">
                            <div style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                                Hello, {{ $user->name }}
                            </div>

                            <p style="font-size: 13px; line-height: 1.6; color: #475569; margin: 0 0 16px 0;">
                                Thank you for registering as a <b>Landlord / House Provider</b> on the <b>UiTM Jasin Non-Resident Accommodation Portal (URHP)</b>.
                            </p>

                            <p style="font-size: 13px; line-height: 1.6; color: #475569; margin: 0 0 20px 0;">
                                Please use the 6-digit verification code below to verify your email address and activate your account:
                            </p>

                            <!-- Big 6-Digit OTP Box -->
                            <div style="background-color: #faf5ff; border: 2px dashed #c084fc; border-radius: 16px; padding: 22px 14px; text-align: center; margin: 24px 0;">
                                <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #7e22ce; margin-bottom: 8px;">
                                    Verification Code (OTP)
                                </div>
                                <div style="font-size: 38px; font-weight: 900; letter-spacing: 10px; color: #3b0764; font-family: 'Courier New', Courier, monospace; margin-left: 10px;">
                                    {{ $code }}
                                </div>
                                <div style="font-size: 11px; color: #9333ea; margin-top: 8px; font-weight: 600;">
                                    Valid for 15 minutes only
                                </div>
                            </div>

                            <!-- Expiry & Security Notice Box -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 8px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 12px 14px;">
                                        <p style="font-size: 11px; line-height: 1.5; color: #92400e; margin: 0; font-weight: 500;">
                                            🔒 <b>Security Reminder:</b> Never share this code with anyone. UiTM or URHP administration will never ask for your verification code.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 11px; line-height: 1.5; color: #94a3b8; margin: 0;">
                                If you did not initiate this registration on the URHP portal, please ignore this email safely.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer Signature -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #f1f5f9; padding: 22px 30px; text-align: center;">
                            <div style="font-size: 11px; font-weight: 800; color: #3b0764;">
                                UiTM Non-Resident Housing Portal &bull; URHP Jasin
                            </div>
                            <div style="font-size: 10px; color: #64748b; margin-top: 4px; line-height: 1.4;">
                                Unit Residensi &amp; Hospitaliti Pelajar (URHP)<br>
                                Universiti Teknologi MARA Cawangan Melaka Kampus Jasin<br>
                                77300 Merlimau, Melaka, Malaysia
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
