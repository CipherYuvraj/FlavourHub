<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — FlavorHub</title>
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
            <span class="material-symbols-outlined text-primary text-[32px]">key</span>
        </div>

        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Set new password</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-8">
            Choose a strong password that you haven't used before. At least 8 characters is recommended.
        </p>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-5 bg-error-container/30 border border-error/20 rounded-xl p-4 text-sm text-error">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-5">
            @csrf
            {{-- Hidden reset token --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                       class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                       placeholder="name@example.com">
            </div>

            {{-- New Password --}}
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">New Password</label>
                <div class="relative">
                    <input type="password" name="password" id="pw-new" required autocomplete="new-password"
                           class="w-full px-4 py-3 pr-12 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                           placeholder="Min. 8 characters">
                    <button type="button" onclick="togglePw('pw-new','icon-new')" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined" id="icon-new">visibility_off</span>
                    </button>
                </div>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">Confirm Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="pw-confirm" required autocomplete="new-password"
                           class="w-full px-4 py-3 pr-12 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                           placeholder="Repeat your new password">
                    <button type="button" onclick="togglePw('pw-confirm','icon-confirm')" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined" id="icon-confirm">visibility_off</span>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-primary hover:bg-surface-tint text-on-primary font-label-sm text-label-sm py-4 rounded-full transition-all duration-500 shadow-btn hover:shadow-glowing mt-1">
                Reset Password
            </button>
        </form>

        <p class="text-center text-sm text-on-surface-variant mt-6">
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">← Back to Login</a>
        </p>
    </div>
</div>

{{-- RIGHT PANEL: Visual --}}
<div class="hidden md:flex md:w-1/2 lg:w-[55%] relative overflow-hidden bg-secondary-container h-full">
    <div class="absolute inset-0 bg-cover bg-center z-0"
         style="background-image: url('https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1200&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-tr from-surface/95 via-secondary-container/70 to-transparent z-10"></div>
    <div class="relative z-20 w-full h-full p-12 flex flex-col justify-center">
        <div class="max-w-sm">
            <h2 class="font-headline-lg text-display-sm text-on-surface font-bold mb-4 leading-tight">
                A fresh start<br>awaits you.
            </h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed">
                Set a strong, unique password to keep your FlavorHub account and your recipes safe.
            </p>
        </div>
    </div>
</div>

<script>
function togglePw(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (field.type === 'password') { field.type = 'text'; icon.textContent = 'visibility'; }
    else { field.type = 'password'; icon.textContent = 'visibility_off'; }
}
</script>
</body>
</html>
