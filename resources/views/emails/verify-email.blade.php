<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Verify Your Email — FlavorHub</title>
    <style>
        /* Base reset */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fdf8f4;
            color: #2e3132;
            -webkit-text-size-adjust: 100%;
        }

        /* ── Wrapper ── */
        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fdf8f4;
        }

        /* ── Header ── */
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

        /* ── Card Body ── */
        .card {
            background-color: #ffffff;
            border-left: 1px solid #f0e6dc;
            border-right: 1px solid #f0e6dc;
            padding: 44px 48px;
        }

        /* ── Icon Circle ── */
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

        /* ── Typography ── */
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
        .highlight {
            color: #994700;
            font-weight: 600;
        }

        /* ── Divider ── */
        .divider {
            border: none;
            border-top: 1px solid #f0e6dc;
            margin: 28px 0;
        }

        /* ── CTA Button ── */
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

        /* ── Info Pills ── */
        .info-box {
            background: #fdf8f4;
            border: 1px solid #f0e6dc;
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 24px;
        }
        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
        }
        .info-row:last-child { margin-bottom: 0; }
        .info-icon {
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .info-text {
            font-size: 13px;
            color: #757879;
            line-height: 1.5;
        }

        /* ── Fallback Link ── */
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

        /* ── Footer ── */
        .footer {
            background-color: #f5ede5;
            border-radius: 0 0 20px 20px;
            border: 1px solid #f0e6dc;
            border-top: none;
            padding: 28px 48px;
            text-align: center;
        }
        .footer-text {
            font-size: 12px;
            color: #999fa0;
            line-height: 1.6;
        }
        .footer-brand {
            color: #994700;
            font-weight: 700;
            font-size: 13px;
        }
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

                    <!-- Icon -->
                    <div class="icon-wrap">📧</div>

                    <!-- Heading -->
                    <h1 class="greeting">Verify your email, {{ $userName }}!</h1>

                    <p class="body-text" style="margin-bottom: 6px;">
                        Welcome to <span class="highlight">FlavorHub</span> — your new favourite place to
                        share, discover, and celebrate amazing recipes.
                    </p>
                    <p class="body-text">
                        Click the button below to verify your email address and unlock full access
                        to creating recipes, writing reviews, and saving favourites.
                    </p>

                    <!-- CTA -->
                    <div class="btn-wrap">
                        <a href="{{ $verificationUrl }}" class="btn">
                            ✓ &nbsp; Verify Email Address
                        </a>
                    </div>

                    <hr class="divider">

                    <!-- What you get after verification -->
                    <p style="font-size:13px; font-weight:700; color:#2e3132; text-align:center; margin-bottom:16px; text-transform:uppercase; letter-spacing:0.8px;">
                        What you can do after verifying
                    </p>

                    <div class="info-box">
                        <div class="info-row">
                            <span class="info-icon">🍳</span>
                            <span class="info-text"><strong>Share your recipes</strong> — Publish your culinary creations with the community</span>
                        </div>
                        <div class="info-row">
                            <span class="info-icon">⭐</span>
                            <span class="info-text"><strong>Rate & review</strong> — Leave honest reviews on recipes you've tried</span>
                        </div>
                        <div class="info-row">
                            <span class="info-icon">❤️</span>
                            <span class="info-text"><strong>Save favourites</strong> — Build your personal recipe collection</span>
                        </div>
                    </div>

                    <hr class="divider">

                    <!-- Fallback URL -->
                    <p style="font-size:13px; color:#757879; text-align:center;">
                        If the button doesn't work, copy and paste this link into your browser:
                    </p>
                    <p class="fallback-url">{{ $verificationUrl }}</p>

                    <p style="font-size:12px; color:#999fa0; text-align:center; margin-top:20px;">
                        This link will expire in <strong>60 minutes</strong>.
                        If you didn't create a FlavorHub account, you can safely ignore this email.
                    </p>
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
