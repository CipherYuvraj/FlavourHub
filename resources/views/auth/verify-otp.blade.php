<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email — FlavorHub</title>
    <script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* OTP Input boxes */
        .otp-input {
            width: 52px;
            height: 60px;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            border-radius: 14px;
            border: 2px solid var(--color-outline-variant, #cac4d0);
            background: transparent;
            color: var(--color-on-surface, #2e3132);
            outline: none;
            transition: all 0.2s ease;
            caret-color: transparent;
        }
        .otp-input:focus {
            border-color: #994700;
            box-shadow: 0 0 0 3px rgba(153, 71, 0, 0.15);
            transform: scale(1.05);
        }
        .otp-input.filled {
            border-color: #994700;
            background: rgba(153, 71, 0, 0.06);
        }
        .otp-input.error {
            border-color: #dc2626;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-6px); }
            40%       { transform: translateX(6px); }
            60%       { transform: translateX(-4px); }
            80%       { transform: translateX(4px); }
        }
        /* Countdown timer */
        .timer-ring { transition: stroke-dashoffset 1s linear; }
        /* Pulse animation for the icon */
        @keyframes pulse-slow {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%       { transform: scale(1.08); opacity: 0.85; }
        }
        .pulse-slow { animation: pulse-slow 2.5s ease-in-out infinite; }
    </style>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen flex">

{{-- LEFT PANEL: OTP Form --}}
<div class="w-full md:w-1/2 lg:w-[45%] bg-surface-container-lowest min-h-screen flex flex-col px-8 md:px-16 py-12 overflow-y-auto z-10 relative shadow-[4px_0_24px_rgba(0,0,0,0.02)]">

    {{-- Logo --}}
    <div class="mb-10">
        <a href="{{ route('home') }}" class="font-headline-lg text-headline-lg text-primary tracking-tight">FlavorHub</a>
    </div>

    <div class="flex-grow flex flex-col justify-center max-w-sm w-full mx-auto">

        {{-- Icon --}}
        <div class="w-16 h-16 bg-gradient-to-br from-primary/20 to-primary/5 rounded-2xl flex items-center justify-center mb-6 pulse-slow">
            <span class="material-symbols-outlined text-primary text-[32px] icon-filled">mark_email_read</span>
        </div>

        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Enter your code</h1>
        <p class="font-body-md text-on-surface-variant mb-1 leading-relaxed">
            We sent a <strong class="text-on-surface">6-digit verification code</strong> to
        </p>
        <p class="font-body-md text-primary font-semibold mb-8">{{ auth()->user()->email }}</p>

        {{-- Success Status --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-5 flex items-start gap-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/30 rounded-xl p-4">
                <span class="material-symbols-outlined text-green-600 icon-filled text-[20px] shrink-0">check_circle</span>
                <p class="text-sm text-green-800 dark:text-green-200">
                    A new code has been sent! Check your inbox.
                </p>
            </div>
        @endif

        {{-- OTP Form --}}
        <form method="POST" action="{{ route('verification.otp.verify') }}" id="otp-form" class="mb-6">
            @csrf

            {{-- 6 OTP Boxes --}}
            <div class="flex gap-2 justify-center mb-2" id="otp-boxes">
                @for($i = 1; $i <= 6; $i++)
                    <input type="text"
                           inputmode="numeric"
                           maxlength="1"
                           class="otp-input {{ $errors->has('otp') ? 'error' : '' }}"
                           id="otp-{{ $i }}"
                           autocomplete="off"
                           pattern="\d"
                    >
                @endfor
            </div>

            {{-- Hidden field that gets populated by JS --}}
            <input type="hidden" name="otp" id="otp-combined">

            {{-- Error --}}
            @error('otp')
                <p class="text-error text-sm text-center mt-3 mb-1 flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[16px] icon-filled">error</span>
                    {{ $message }}
                </p>
            @enderror

            {{-- Timer --}}
            <div class="flex items-center justify-center gap-2 mt-4 mb-6" id="timer-section">
                <span class="text-sm text-on-surface-variant">Code expires in</span>
                <span id="countdown" class="text-sm font-bold text-primary">10:00</span>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="verify-btn"
                    class="w-full bg-primary hover:bg-surface-tint text-on-primary font-label-sm text-label-sm py-4 rounded-full transition-all duration-500 shadow-btn hover:shadow-glowing disabled:opacity-50 disabled:cursor-not-allowed">
                Verify Email
            </button>
        </form>

        {{-- Divider --}}
        <div class="flex items-center gap-3 mb-5">
            <div class="flex-1 h-px bg-outline-variant/40"></div>
            <span class="text-xs text-on-surface-variant uppercase tracking-widest">or</span>
            <div class="flex-1 h-px bg-outline-variant/40"></div>
        </div>

        {{-- Resend --}}
        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit"
                    class="w-full border border-outline-variant/60 hover:border-primary text-on-surface-variant hover:text-primary font-label-sm text-label-sm py-3.5 rounded-full transition-all duration-300 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">send</span>
                Resend New Code
            </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-sm text-on-surface-variant hover:text-on-surface transition-colors text-center py-2">
                Not the right account? Sign out
            </button>
        </form>

        {{-- Help tips --}}
        <div class="mt-6 bg-surface-container rounded-xl p-4 space-y-2">
            <p class="font-label-sm text-on-surface-variant uppercase tracking-wider text-xs mb-2">Didn't receive it?</p>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">folder</span>
                Check spam or junk folder
            </div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">schedule</span>
                It may take up to 1–2 minutes
            </div>
        </div>
    </div>
</div>

{{-- RIGHT PANEL: Visual --}}
<div class="hidden md:flex md:w-1/2 lg:w-[55%] relative overflow-hidden bg-secondary-container min-h-screen">
    <div class="absolute inset-0 bg-cover bg-center z-0"
         style="background-image: url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-tr from-surface/95 via-secondary-container/70 to-transparent z-10"></div>
    <div class="relative z-20 w-full h-full p-12 flex flex-col justify-center">
        <div class="max-w-sm">

            {{-- Fake OTP display card --}}
            <div class="bg-white/70 dark:bg-surface-container-lowest/70 backdrop-blur-xl rounded-2xl p-6 shadow-[0_8px_32px_rgba(0,0,0,0.10)] border border-white/50 mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary icon-filled text-[20px]">lock</span>
                    </div>
                    <div>
                        <p class="font-semibold text-on-surface text-sm">FlavorHub Security</p>
                        <p class="text-xs text-on-surface-variant">Verification Code</p>
                    </div>
                </div>
                <div class="flex gap-2 mb-3">
                    @foreach(str_split('4 2 7 8 3 1') as $d)
                        @if(trim($d))
                        <div class="w-10 h-12 rounded-lg bg-primary/8 border-2 border-primary/20 flex items-center justify-center">
                            <span class="text-xl font-bold text-primary">{{ trim($d) }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
                <p class="text-xs text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-amber-500">schedule</span>
                    Expires in 10 minutes
                </p>
            </div>

            <h2 class="font-headline-lg text-display-sm text-on-surface font-bold mb-4 leading-tight">
                Secure,<br>one-time code.
            </h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed">
                Your 6-digit code is unique to this session and expires in 10 minutes, keeping your FlavorHub account safe.
            </p>
        </div>
    </div>
</div>

<script>
// ── OTP Input Logic ──────────────────────────────────────────────────────────

const inputs = document.querySelectorAll('.otp-input');
const combined = document.getElementById('otp-combined');
const form = document.getElementById('otp-form');
const verifyBtn = document.getElementById('verify-btn');

// Focus first box on load
window.addEventListener('load', () => inputs[0]?.focus());

inputs.forEach((input, idx) => {
    // Accept only digits
    input.addEventListener('keydown', (e) => {
        // Allow: backspace, delete, tab, arrow keys
        if (['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
            if (e.key === 'Backspace') {
                input.value = '';
                input.classList.remove('filled');
                if (idx > 0) inputs[idx - 1].focus();
                updateCombined();
                e.preventDefault();
            }
            return;
        }
        // Allow only digits 0-9
        if (!/^\d$/.test(e.key)) {
            e.preventDefault();
            return;
        }
    });

    input.addEventListener('input', (e) => {
        const val = input.value.replace(/\D/g, '').slice(0, 1);
        input.value = val;

        if (val) {
            input.classList.add('filled');
            // Auto-advance to next box
            if (idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
        } else {
            input.classList.remove('filled');
        }
        updateCombined();
    });

    input.addEventListener('focus', () => input.select());
});

// Handle paste (e.g. paste "427831" → fills all 6 boxes)
document.addEventListener('paste', (e) => {
    const text = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
    if (!text) return;
    e.preventDefault();

    text.split('').forEach((char, i) => {
        if (inputs[i]) {
            inputs[i].value = char;
            inputs[i].classList.add('filled');
        }
    });

    // Focus the next empty box (or last box)
    const nextEmpty = [...inputs].find(inp => !inp.value);
    (nextEmpty || inputs[inputs.length - 1]).focus();
    updateCombined();
});

function updateCombined() {
    const code = [...inputs].map(i => i.value).join('');
    combined.value = code;
    // Auto-submit when all 6 digits entered
    if (code.length === 6) {
        setTimeout(() => form.submit(), 200);
    }
}

// ── Countdown Timer (10 minutes = 600 seconds) ───────────────────────────────

let timeLeft = 600;
const countdownEl = document.getElementById('countdown');

const timer = setInterval(() => {
    timeLeft--;
    const m = Math.floor(timeLeft / 60).toString().padStart(2, '0');
    const s = (timeLeft % 60).toString().padStart(2, '0');
    if (countdownEl) countdownEl.textContent = `${m}:${s}`;

    // Change color as it gets close
    if (timeLeft <= 60) {
        countdownEl.classList.add('text-error');
        countdownEl.classList.remove('text-primary');
    }

    if (timeLeft <= 0) {
        clearInterval(timer);
        countdownEl.textContent = 'Expired';
        // Disable the verify button
        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Code Expired — Resend';
    }
}, 1000);
</script>
</body>
</html>
