<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up — FlavorHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background min-h-screen w-full font-body-md text-on-surface antialiased overflow-x-hidden">
<main class="flex min-h-screen w-full flex-col md:flex-row">

    {{-- LEFT: Form --}}
    <section class="flex w-full md:w-1/2 flex-col justify-center px-8 py-12 md:px-16 bg-surface-container-lowest z-10 relative shadow-[10px_0_30px_rgba(0,0,0,0.02)]">
        <div class="w-full max-w-md mx-auto">
            <div class="mb-8">
                <a href="{{ route('home') }}" class="font-display-xl text-display-xl text-primary tracking-tight mb-2 block">FlavorHub</a>
                <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Create an account</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Join a community of culinary creators and food lovers.</p>
            </div>

            @if ($errors->any())
            <div class="mb-4 text-error bg-error-container border border-error/20 rounded-xl p-4 text-sm">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-on-surface" for="name">Full Name</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" style="font-size:20px">person</span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                               class="w-full rounded-xl border border-surface-variant bg-surface-container-lowest py-3 pl-12 pr-4 font-body-md text-body-md text-on-surface outline-none transition-all focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/40"
                               placeholder="e.g. Julia Child">
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-on-surface" for="email">Email Address</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" style="font-size:20px">mail</span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-surface-variant bg-surface-container-lowest py-3 pl-12 pr-4 font-body-md text-body-md text-on-surface outline-none transition-all focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/40"
                               placeholder="you@example.com">
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-on-surface" for="password">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" style="font-size:20px">lock</span>
                        <input type="password" name="password" id="password" required
                               class="w-full rounded-xl border border-surface-variant bg-surface-container-lowest py-3 pl-12 pr-4 font-body-md text-body-md text-on-surface outline-none transition-all focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/40"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-on-surface" for="password_confirmation">Confirm Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" style="font-size:20px">lock_reset</span>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full rounded-xl border border-surface-variant bg-surface-container-lowest py-3 pl-12 pr-4 font-body-md text-body-md text-on-surface outline-none transition-all focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/40"
                               placeholder="••••••••">
                    </div>
                </div>

                <button type="submit"
                        class="mt-2 w-full rounded-xl bg-gradient-to-r from-primary to-primary-container py-4 font-label-sm text-label-sm text-on-primary shadow-btn transition-all duration-500 hover:scale-[1.02] hover:shadow-glowing focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                    Create Account
                </button>
            </form>

            <p class="mt-8 text-center font-body-md text-body-md text-on-surface-variant">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline transition-colors">Login</a>
            </p>
        </div>
    </section>

    {{-- RIGHT: Visual --}}
    <section class="hidden md:flex w-1/2 relative overflow-hidden bg-gradient-to-br from-secondary-container via-surface-container to-primary-fixed-dim items-center justify-center p-16">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary/20 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-outline-variant/30 rounded-full blur-[100px]"></div>

        <div class="relative w-full max-w-lg aspect-[4/5]">
            {{-- Card 1 --}}
            <div class="absolute top-0 right-0 w-3/4 aspect-[4/5] rounded-[24px] overflow-hidden shadow-[0_20px_50px_rgba(46,49,50,0.15)] transform rotate-3 hover:rotate-0 hover:scale-105 transition-all duration-700 z-10 border border-surface-container-lowest/50">
                <div class="absolute inset-0 bg-cover bg-center"
                     style="background-image: url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80');">
                </div>
                <div class="absolute bottom-0 inset-x-0 h-1/2 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/50 to-transparent flex flex-col justify-end p-6 backdrop-blur-sm">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-title-md text-title-md text-on-primary">Tropical Poke Bowl</h3>
                        <div class="flex items-center gap-1 bg-surface-container-lowest/20 backdrop-blur-md px-3 py-1 rounded-full text-on-primary border border-surface-container-lowest/10">
                            <span class="material-symbols-outlined icon-filled text-amber-300" style="font-size:16px">star</span>
                            <span class="font-label-sm text-label-sm">4.9</span>
                        </div>
                    </div>
                    <p class="font-body-md text-on-primary/80 text-sm line-clamp-2">Fresh, vibrant, and bursting with citrus notes.</p>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="absolute bottom-0 left-0 w-2/3 aspect-square rounded-[24px] overflow-hidden shadow-[0_30px_60px_rgba(153,71,0,0.15)] transform -rotate-6 hover:-rotate-2 hover:scale-105 transition-all duration-700 z-20 border border-surface-container-lowest/50">
                <div class="absolute inset-0 bg-cover bg-center"
                     style="background-image: url('https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&auto=format&fit=crop&q=80');">
                </div>
                <div class="absolute bottom-0 inset-x-0 bg-surface-container-lowest/80 backdrop-blur-xl p-4 border-t border-surface-container-lowest/50 flex items-center justify-between">
                    <div>
                        <h4 class="font-title-md text-title-md text-on-surface text-base">Dark Cacao Tart</h4>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">by Chef Dubois</p>
                    </div>
                    <a href="{{ route('recipes.index') }}" class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-md hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined" style="font-size:18px">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
