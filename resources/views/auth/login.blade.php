<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — FlavorHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased h-screen flex overflow-hidden">

{{-- LEFT PANEL: Form --}}
<div class="w-full md:w-1/2 lg:w-[45%] bg-surface-container-lowest h-full flex flex-col px-8 md:px-16 py-12 overflow-y-auto z-10 relative shadow-[4px_0_24px_rgba(0,0,0,0.02)]">
    <div class="mb-10">
        <a href="{{ route('home') }}" class="font-headline-lg text-headline-lg text-primary tracking-tight">FlavorHub</a>
    </div>

    <div class="flex-grow flex flex-col justify-center max-w-sm w-full mx-auto">
        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Welcome back</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-8">Discover and share amazing recipes from around the world.</p>

        {{-- Session errors --}}
        @if (session('status'))
            <div class="mb-4 text-green-700 bg-green-50 border border-green-200 rounded-lg p-3 text-sm">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 text-error bg-error-container border border-error/20 rounded-lg p-3 text-sm">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                       placeholder="name@example.com">
            </div>

            <div>
                <label class="block font-label-sm text-label-sm text-on-surface mb-2">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="pw" required
                           class="w-full px-4 py-3 pr-12 bg-surface-container-lowest border border-outline-variant rounded-xl font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-300"
                           placeholder="••••••••">
                    <button type="button" onclick="togglePw()" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined" id="pw-icon">visibility_off</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="font-body-md text-body-md text-on-surface-variant text-sm">Remember Me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-label-sm text-label-sm text-primary hover:underline">Forgot Password?</a>
                @endif
            </div>

            <button type="submit"
                    class="w-full bg-primary hover:bg-surface-tint text-on-primary font-label-sm text-label-sm py-4 rounded-full transition-all duration-500 shadow-btn hover:shadow-glowing mt-1">
                Login
            </button>
        </form>

        <div class="flex items-center gap-4 my-6">
            <div class="flex-1 h-px bg-outline-variant/40"></div>
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">or</span>
            <div class="flex-1 h-px bg-outline-variant/40"></div>
        </div>

        <p class="text-center font-body-md text-body-md text-on-surface-variant">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline transition-colors">Sign Up</a>
        </p>
    </div>
</div>

{{-- RIGHT PANEL: Visual --}}
<div class="hidden md:flex md:w-1/2 lg:w-[55%] relative overflow-hidden bg-secondary-container h-full">
    <div class="absolute inset-0 bg-cover bg-center z-0"
         style="background-image: url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-primary-fixed/20 z-10 mix-blend-multiply"></div>
    <div class="absolute inset-0 bg-gradient-to-tr from-surface/95 via-secondary-container/70 to-transparent z-10"></div>

    {{-- Floating glassmorphic card --}}
    <div class="relative z-20 w-full h-full p-12 flex items-center justify-center">
        <div class="absolute top-[20%] right-[10%] w-72 bg-white/60 backdrop-blur-[20px] border border-white/50 p-4 rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.06)] flex flex-col gap-3 transform rotate-[-2deg] hover:scale-105 hover:rotate-0 transition-all duration-500">
            <div class="w-full h-32 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&auto=format&fit=crop&q=80" alt="Recipe" class="w-full h-full object-cover">
                <div class="absolute top-2 right-2 bg-white/80 backdrop-blur-md px-2 py-1 rounded-full flex items-center gap-1 shadow-sm -mt-8 mr-2">
                    <span class="material-symbols-outlined icon-filled text-primary" style="font-size:14px">star</span>
                    <span class="font-label-sm text-label-sm text-on-surface">4.9</span>
                </div>
            </div>
            <div>
                <h4 class="font-title-md text-title-md text-on-surface mb-1">Creamy Pasta Perfetta</h4>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Classic recipe by Chef Antonio</p>
            </div>
        </div>

        <div class="absolute bottom-[20%] left-[8%] w-64 bg-white/60 backdrop-blur-[20px] border border-white/50 p-3 rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.06)] flex items-center gap-4 transform rotate-[3deg] hover:scale-105 transition-all duration-500">
            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=200&auto=format&fit=crop&q=80" alt="Salad" class="w-16 h-16 rounded-lg object-cover shadow-sm">
            <div class="flex-1">
                <h4 class="font-body-md font-semibold text-on-surface text-sm mb-0.5">Summer Quinoa Salad</h4>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined icon-filled text-primary" style="font-size:14px">star</span>
                    <span class="font-label-sm text-[11px] text-on-surface-variant">4.8 (85 reviews)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePw() {
    const pw = document.getElementById('pw');
    const icon = document.getElementById('pw-icon');
    if (pw.type === 'password') { pw.type = 'text'; icon.textContent = 'visibility'; }
    else { pw.type = 'password'; icon.textContent = 'visibility_off'; }
}
</script>
</body>
</html>
