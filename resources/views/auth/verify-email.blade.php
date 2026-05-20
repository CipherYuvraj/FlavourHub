<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email — FlavorHub</title>
    <script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen flex">

{{-- LEFT PANEL: Form --}}
<div class="w-full md:w-1/2 lg:w-[45%] bg-surface-container-lowest h-screen flex flex-col px-8 md:px-16 py-12 overflow-y-auto z-10 relative shadow-[4px_0_24px_rgba(0,0,0,0.02)]">

    <div class="mb-10">
        <a href="{{ route('home') }}" class="font-headline-lg text-headline-lg text-primary tracking-tight">FlavorHub</a>
    </div>

    <div class="flex-grow flex flex-col justify-center max-w-sm w-full mx-auto">

        {{-- Icon --}}
        <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6">
            <span class="material-symbols-outlined text-primary text-[32px]">mark_email_unread</span>
        </div>

        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Check your inbox</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed">
            We sent a verification link to <strong class="text-on-surface">{{ auth()->user()->email }}</strong>.
            Click the link to activate your account and start sharing recipes.
        </p>

        {{-- Status Message --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-5 flex items-start gap-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/30 rounded-xl p-4">
                <span class="material-symbols-outlined text-green-600 icon-filled text-[20px] shrink-0">check_circle</span>
                <p class="text-sm text-green-800 dark:text-green-200">
                    A new verification link has been sent to your email address.
                </p>
            </div>
        @endif

        {{-- Resend Button --}}
        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit"
                    class="w-full bg-primary hover:bg-surface-tint text-on-primary font-label-sm text-label-sm py-4 rounded-full transition-all duration-500 shadow-btn hover:shadow-glowing">
                Resend Verification Email
            </button>
        </form>

        {{-- Tips --}}
        <div class="bg-surface-container rounded-xl p-4 mb-6 space-y-2">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-xs mb-2">What to check</p>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">folder</span>
                Check your spam or junk folder
            </div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">schedule</span>
                It may take a few minutes to arrive
            </div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">mail</span>
                Make sure you check the right email address
            </div>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-sm text-on-surface-variant hover:text-on-surface transition-colors text-center py-2">
                Not the right account? Sign out
            </button>
        </form>
    </div>
</div>

{{-- RIGHT PANEL: Visual --}}
<div class="hidden md:flex md:w-1/2 lg:w-[55%] relative overflow-hidden bg-secondary-container h-screen">
    <div class="absolute inset-0 bg-cover bg-center z-0"
         style="background-image: url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-tr from-surface/95 via-secondary-container/70 to-transparent z-10"></div>
    <div class="relative z-20 w-full h-full p-12 flex flex-col justify-center">
        <div class="max-w-sm">
            <h2 class="font-headline-lg text-display-sm text-on-surface font-bold mb-4 leading-tight">
                Almost there!<br>Just one step left.
            </h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed">
                Verifying your email keeps your account secure and lets you share your delicious recipes with the FlavorHub community.
            </p>
        </div>
    </div>
</div>

</body>
</html>
