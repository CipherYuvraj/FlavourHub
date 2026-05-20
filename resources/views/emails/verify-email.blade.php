<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email — FlavorHub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #fdf8f4;
            color: #2e3132;
            -webkit-text-size-adjust: 100%;
        }
        .wrapper { max-width: 600px; margin: 0 auto; }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #7a3700 0%, #994700 40%, #c46000 75%, #e8830a 100%);
            border-radius: 20px 20px 0 0;
            padding: 36px 48px 32px;
            text-align: center;
        }
        .logo { font-size: 30px; font-weight: 800; color: #fff; letter-spacing: -0.5px; display: block; }
        .logo-sub { color: rgba(255,255,255,0.7); font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; display: block; }

        /* ── Card ── */
        .card {
            background: #ffffff;
            border-left: 1px solid #f0e6dc;
            border-right: 1px solid #f0e6dc;
            padding: 40px 48px;
        }

        /* ── Greeting ── */
        .greeting { font-size: 20px; font-weight: 700; color: #2e3132; margin-bottom: 8px; text-align: center; }
        .body-text { font-size: 14px; color: #5c5f60; line-height: 1.7; text-align: center; margin-bottom: 6px; }

        /* ── OTP Box ── */
        .otp-section {
            background: linear-gradient(135deg, #fff8f2, #fff3ea);
            border: 2px solid #f0c89a;
            border-radius: 18px;
            padding: 28px 24px;
            text-align: center;
            margin: 28px 0;
        }
        .otp-label {
            font-size: 11px;
            font-weight: 700;
            color: #994700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 16px;
            display: block;
        }
        .otp-digits {
            display: inline-flex;
            gap: 8px;
            justify-content: center;
            margin-bottom: 14px;
        }
        .otp-digit {
            display: inline-block;
            width: 48px;
            height: 58px;
            border-radius: 12px;
            background: #ffffff;
            border: 2px solid #e8a96a;
            font-size: 30px;
            font-weight: 900;
            color: #994700;
            text-align: center;
            line-height: 58px;
            box-shadow: 0 2px 8px rgba(153, 71, 0, 0.10);
            font-family: 'Courier New', monospace;
        }
        .otp-expiry {
            font-size: 12px;
            color: #b06010;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        /* ── Action Buttons ── */
        .btn-group { margin: 28px 0; }
        .btn-label { font-size: 11px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 1.5px; text-align: center; margin-bottom: 14px; display: block; }

        /* Accept Button */
        .btn-accept {
            display: block;
            background: linear-gradient(135deg, #994700, #c46000);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 15px 32px;
            border-radius: 50px;
            text-align: center;
            box-shadow: 0 4px 18px rgba(153, 71, 0, 0.28);
            margin-bottom: 12px;
        }

        /* Reject Button */
        .btn-reject {
            display: block;
            background: #fff0f0;
            color: #dc2626 !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 13px 32px;
            border-radius: 50px;
            text-align: center;
            border: 2px solid #fca5a5;
        }

        /* ── Divider ── */
        .divider { border: none; border-top: 1px solid #f0e6dc; margin: 24px 0; }

        /* ── Security Note ── */
        .security-box {
            background: #f8faff;
            border: 1px solid #dbeafe;
            border-left: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 14px 18px;
            margin-top: 20px;
        }
        .security-text { font-size: 12px; color: #1e40af; line-height: 1.6; }

        /* ── Footer ── */
        .footer {
            background: #f5ede5;
            border-radius: 0 0 20px 20px;
            border: 1px solid #f0e6dc;
            border-top: none;
            padding: 24px 48px;
            text-align: center;
        }
        .footer-brand { color: #994700; font-weight: 700; font-size: 13px; margin-bottom: 4px; }
        .footer-text { font-size: 11px; color: #999; line-height: 1.6; }
    </style>
</head>
<body>
<table width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center" style="padding: 36px 16px;">
<div class="wrapper">

    {{-- HEADER --}}
    <div class="header">
        <span class="logo">🍴 FlavorHub</span>
        <span class="logo-sub">Secure Verification</span>
    </div>

    {{-- CARD --}}
    <div class="card">

        {{-- Greeting --}}
        <p class="greeting">Hey {{ $userName }}! 👋</p>
        <p class="body-text">
            Someone (hopefully you!) just created a FlavorHub account.<br>
            Enter this code to confirm it was you:
        </p>

        {{-- ═══════ OTP CODE ═══════ --}}
        <div class="otp-section">
            <span class="otp-label">🔐 Your verification code</span>

            <div class="otp-digits">
                @foreach(str_split($otp) as $digit)
                    <span class="otp-digit">{{ $digit }}</span>
                @endforeach
            </div>

            <p class="otp-expiry">
                ⏱ &nbsp;This code expires in <strong style="margin-left:3px;">10 minutes</strong>
            </p>
        </div>

        {{-- Instruction --}}
        <p class="body-text" style="margin-bottom: 20px;">
            Go back to FlavorHub and enter the code above — or click
            <strong>Accept</strong> below to verify with one click.
        </p>

        {{-- ═══════ ACTION BUTTONS ═══════ --}}
        <div class="btn-group">
            <span class="btn-label">Choose an action</span>

            {{-- ✅ ACCEPT — verify directly via signed link --}}
            <a href="{{ $verificationUrl }}" class="btn-accept">
                ✅ &nbsp; Accept — Verify My Account
            </a>

            {{-- ❌ REJECT — cancel account via signed link --}}
            <a href="{{ $cancelUrl }}" class="btn-reject">
                ❌ &nbsp; Reject — This Wasn't Me
            </a>
        </div>

        <hr class="divider">

        {{-- Security note --}}
        <div class="security-box">
            <p class="security-text">
                🛡 <strong>Security tip:</strong>
                FlavorHub will <em>never</em> ask for your password via email.
                The "Reject" button permanently removes the account if you didn't sign up.
                Both buttons use tamper-proof signed links that expire in 24 hours.
            </p>
        </div>

        {{-- Fallback OTP for copy/paste --}}
        <hr class="divider">
        <p style="font-size:12px; color:#999; text-align:center; margin-bottom:8px;">
            Or manually enter this code on the verification page:
        </p>
        <p style="font-size:28px; font-weight:900; text-align:center; letter-spacing:8px; color:#994700; font-family:'Courier New',monospace;">
            {{ $otp }}
        </p>
        <p style="font-size:11px; color:#bbb; text-align:center; margin-top:6px;">
            Sent to {{ $userEmail }}
        </p>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <p class="footer-brand">FlavorHub</p>
        <p class="footer-text">
            Bringing food lovers together, one recipe at a time.<br>
            © {{ date('Y') }} FlavorHub · All rights reserved
        </p>
    </div>

</div>
</td>
</tr>
</table>
</body>
</html>
