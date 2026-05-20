<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — FlavorHub' : 'Dashboard — FlavorHub' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md antialiased overflow-x-hidden min-h-screen flex">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div id="toast-success" class="toast-success" role="alert">
            <span class="material-symbols-outlined text-green-600 icon-filled">check_circle</span>
            <span class="font-body-md text-body-md">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div id="toast-error" class="toast-success border-red-200" role="alert">
            <span class="material-symbols-outlined text-red-600 icon-filled">error</span>
            <span class="font-body-md text-body-md">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Mobile Top Bar --}}
    <nav class="md:hidden flex justify-between items-center h-16 px-5 w-full fixed top-0 z-50 navbar-glass">
        <a href="{{ route('home') }}" class="font-display-xl text-title-md text-primary tracking-tight">FlavorHub</a>
        <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-on-surface-variant p-2">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </nav>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-menu" class="hidden md:hidden fixed top-16 left-0 right-0 z-40 bg-surface-container-lowest border-b border-surface-variant/30 shadow-lg p-4 space-y-1">
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>Dashboard
        </a>
        <a href="{{ route('dashboard.recipes') }}" class="sidebar-link {{ request()->routeIs('dashboard.recipes') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">restaurant</span>My Recipes
        </a>
        <a href="{{ route('favorites.index') }}" class="sidebar-link {{ request()->routeIs('favorites.index') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">favorite</span>Favorites
        </a>
        <a href="{{ route('dashboard.reviews') }}" class="sidebar-link {{ request()->routeIs('dashboard.reviews') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">star</span>Reviews
        </a>
        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">settings</span>Settings
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:text-red-600">
                <span class="material-symbols-outlined text-[20px]">logout</span>Logout
            </button>
        </form>
    </div>

    {{-- Sidebar (Desktop) --}}
    <aside class="hidden md:flex flex-col w-[280px] fixed h-screen top-0 left-0 bg-surface-container-lowest border-r border-surface-variant/20 pt-8 pb-8 px-6 atmospheric-shadow z-40">
        <a href="{{ route('home') }}" class="font-display-xl text-headline-lg text-primary tracking-tight mb-stack-lg block">FlavorHub</a>

        <nav class="flex-1 flex flex-col gap-1">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('dashboard') ? 'icon-filled' : '' }}">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('dashboard.recipes') }}" class="sidebar-link {{ request()->routeIs('dashboard.recipes') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px]">restaurant</span>
                <span>My Recipes</span>
            </a>
            <a href="{{ route('favorites.index') }}" class="sidebar-link {{ request()->routeIs('favorites.index') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('favorites.index') ? 'icon-filled' : '' }}">favorite</span>
                <span>Favorites</span>
            </a>
            <a href="{{ route('dashboard.reviews') }}" class="sidebar-link {{ request()->routeIs('dashboard.reviews') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('dashboard.reviews') ? 'icon-filled' : '' }}">star</span>
                <span>My Reviews</span>
            </a>
        </nav>

        <div class="mt-auto border-t border-surface-variant/20 pt-6 space-y-1">
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px]">settings</span>
                <span>Settings</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:text-red-600 hover:bg-red-50">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Logout</span>
                </button>
            </form>

            {{-- User Mini Profile --}}
            <div class="flex items-center gap-3 mt-4 px-4">
                <img src="{{ auth()->user()->profile_photo_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-outline-variant/30">
                <div class="min-w-0">
                    <p class="font-body-md font-semibold text-on-surface text-sm truncate">{{ auth()->user()->name }}</p>
                    <p class="font-label-sm text-on-surface-variant text-xs">Chef Member</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 md:ml-[280px] pt-20 md:pt-8 px-5 md:px-16 pb-stack-lg w-full">
        {{ $slot }}
    </main>

    <script>
        setTimeout(() => {
            document.querySelectorAll('[id^="toast-"]').forEach(el => {
                el.style.transition = 'opacity 0.4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            });
        }, 4000);
    </script>
</body>
</html>
