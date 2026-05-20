<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Reset Your Password — FlavorHub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fdf8f4;
            color: #2e3132;
            -webkit-text-size-adjust: 100%;
        }
        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fdf8f4;
        }
        .header {
            background: linear-gradient(135deg, #994700 0%, #c46000 60%, #e8830a 100%);
            border-radius: 20px 20px 0 0;
            padding: 40px 48px 36px;
            text-align: center;
        }
        .logo {
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            display: block;
            margin-bottom: 6px;
        }
        .logo-tagline {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .card {
            background-color: #ffffff;
            border-left: 1px solid #f0e6dc;
            border-right: 1px solid #f0e6dc;
            padding: 44px 48px;
        }
        .icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, #fff3ea, #ffe4cc);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 36px;
        }
        .greeting {
            font-size: 22px;
            font-weight: 700;
            color: #2e3132;
            margin-bottom: 10px;
            text-align: center;
        }
        .body-text {
            font-size: 15px;
            line-height: 1.7;
            color: #5c5f60;
            text-align: center;
            margin-bottom: 8px;
        }
        .highlight { color: #994700; font-weight: 600; }
        .divider {
            border: none;
            border-top: 1px solid #f0e6dc;
            margin: 28px 0;
        }
        .btn-wrap { text-align: center; margin: 32px 0; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #994700, #c46000);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 16px 40px;
            border-radius: 50px;
            box-shadow: 0 4px 20px rgba(153, 71, 0, 0.30);
        }
        .warning-box {
            background: #fff8f0;
            border: 1px solid #ffdbb8;
            border-left: 4px solid #c46000;
            border-radius: 14px;
            padding: 18px 22px;
            margin-top: 24px;
        }
        .warning-text {
            font-size: 13px;
            color: #7a4500;
            line-height: 1.6;
        }
        .tips-box {
            background: #fdf8f4;
            border: 1px solid #f0e6dc;
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 16px;
        }
        .tip-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 10px;
        }
        .tip-row:last-child { margin-bottom: 0; }
        .tip-icon { font-size: 14px; flex-shrink: 0; margin-top: 2px; }
        .tip-text { font-size: 13px; color: #757879; line-height: 1.5; }
        .fallback-url {
            word-break: break-all;
            font-size: 12px;
            color: #994700;
            background: #fff3ea;
            border: 1px solid #f0e6dc;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 16px;
            font-family: monospace;
        }
        .footer {
            background-color: #f5ede5;
            border-radius: 0 0 20px 20px;
            border: 1px solid #f0e6dc;
            border-top: none;
            padding: 28px 48px;
            text-align: center;
        }
        .footer-text { font-size: 12px; color: #999fa0; line-height: 1.6; }
        .footer-brand { color: #994700; font-weight: 700; font-size: 13px; }
    </style>
</head>
<body>
<table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td align="center" style="padding: 40px 20px;">
            <div class="wrapper">

                <!-- HEADER -->
                <div class="header">
                    <span class="logo">🍴 FlavorHub</span>
                    <span class="logo-tagline">Recipe Sharing Community</span>
                </div>

                <!-- CARD BODY -->
                <div class="card">

                    <div class="icon-wrap">🔑</div>

                    <h1 class="greeting">Reset your password</h1>

                    <p class="body-text">
                        We received a request to reset the password for your
                        <span class="highlight">FlavorHub</span> account.
                        Click the button below to choose a new password.
                    </p>

                    <!-- CTA -->
                    <div class="btn-wrap">
                        <a href="{{ $resetUrl }}" class="btn">
                            🔒 &nbsp; Reset Password
                        </a>
                    </div>

                    <!-- Warning Box -->
                    <div class="warning-box">
                        <p class="warning-text">
                            ⚠️ <strong>This link expires in {{ $expireMinutes }} minutes.</strong>
                            If you didn't request a password reset, no action is needed —
                            your password will remain unchanged.
                        </p>
                    </div>

                    <hr class="divider">

                    <!-- Tips -->
                    <p style="font-size:13px; font-weight:700; color:#2e3132; text-align:center; margin-bottom:14px; text-transform:uppercase; letter-spacing:0.8px;">
                        Creating a strong password
                    </p>
                    <div class="tips-box">
                        <div class="tip-row">
                            <span class="tip-icon">✅</span>
                            <span class="tip-text">Use at least 8 characters with a mix of letters and numbers</span>
                        </div>
                        <div class="tip-row">
                            <span class="tip-icon">✅</span>
                            <span class="tip-text">Include special characters like @, #, or ! for extra security</span>
                        </div>
                        <div class="tip-row">
                            <span class="tip-icon">✅</span>
                            <span class="tip-text">Avoid reusing old passwords or common phrases</span>
                        </div>
                    </div>

                    <hr class="divider">

                    <!-- Fallback URL -->
                    <p style="font-size:13px; color:#757879; text-align:center;">
                        If the button doesn't work, copy and paste this link into your browser:
                    </p>
                    <p class="fallback-url">{{ $resetUrl }}</p>
                </div>

                <!-- FOOTER -->
                <div class="footer">
                    <p class="footer-brand">FlavorHub</p>
                    <p class="footer-text">
                        Bringing food lovers together, one recipe at a time.<br>
                        © {{ date('Y') }} FlavorHub. All rights reserved.
                    </p>
                </div>

            </div>
        </td>
    </tr>
</table>
</body>
</html>
