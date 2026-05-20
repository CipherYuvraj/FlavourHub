<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password — FlavorHub</title>
    <script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased h-screen flex overflow-hidden">

{{-- LEFT PANEL: Form --}}
<div class="w-full md:w-1/2 lg:w-[45%] bg-surface-container-lowest h-full flex flex-col px-8 md:px-16 py-12 overflow-y-auto z-10 relative shadow-[4px_0_24px_rgba(0,0,0,0.02)]">

    <div class="mb-10">
        <a href="{{ route('home') }}" class="font-headline-lg text-headline-lg text-primary tracking-tight">FlavorHub</a>
    </div>

    <div class="flex-grow flex flex-col justify-center max-w-sm w-full mx-auto">

        {{-- Icon --}}
        <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6">
            <span class="material-symbols-outlined text-primary text-[32px]">lock_reset</span>
        </div>

        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Forgot your password?</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-8">
            No worries! Enter your email and we'll send you a reset link to get back into your account.
        </p>

        {{-- Success Status --}}
        @if (session('status'))
            <div class="mb-5 flex items-start gap-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/30 rounded-xl p-4">
                <span class="material-symbols-outlined text-green-600 icon-filled text-[20px] shrink-0">check_circle</span>
                <p class="text-sm text-green-800 dark:text-green-200">{{ session('status') }}</p>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-5 bg-error-container/30 border border-error/20 rounded-xl p-4 text-sm text-error">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
            @csrf

            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                       placeholder="name@example.com">
            </div>

            <button type="submit"
                    class="w-full bg-primary hover:bg-surface-tint text-on-primary font-label-sm text-label-sm py-4 rounded-full transition-all duration-500 shadow-btn hover:shadow-glowing">
                Send Reset Link
            </button>
        </form>

        <div class="flex items-center gap-4 my-6">
            <div class="flex-1 h-px bg-outline-variant/40"></div>
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">or</span>
            <div class="flex-1 h-px bg-outline-variant/40"></div>
        </div>

        <p class="text-center font-body-md text-body-md text-on-surface-variant">
            Remembered it?
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline transition-colors">Back to Login</a>
        </p>
    </div>
</div>

{{-- RIGHT PANEL: Visual --}}
<div class="hidden md:flex md:w-1/2 lg:w-[55%] relative overflow-hidden bg-secondary-container h-full">
    <div class="absolute inset-0 bg-cover bg-center z-0"
         style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-tr from-surface/95 via-secondary-container/70 to-transparent z-10"></div>
    <div class="relative z-20 w-full h-full p-12 flex flex-col justify-center">
        <div class="max-w-sm">
            <h2 class="font-headline-lg text-display-sm text-on-surface font-bold mb-4 leading-tight">
                It happens to everyone.
            </h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed">
                We'll send a secure reset link to your inbox. You'll be back to sharing recipes in no time.
            </p>
        </div>
    </div>
</div>

</body>
</html>
