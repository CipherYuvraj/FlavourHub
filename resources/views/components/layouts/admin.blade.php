<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — Admin | FlavorHub' : 'Admin Dashboard — FlavorHub' }}</title>
    {{-- Dark mode init: runs before CSS to prevent flash --}}
    <script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}</script>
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
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-error bg-error-container px-2 py-0.5 rounded-full uppercase">Admin</span>
            <button onclick="document.getElementById('admin-mobile-menu').classList.toggle('hidden')" class="text-on-surface-variant p-2">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </nav>

    {{-- Mobile Dropdown Menu --}}
    <div id="admin-mobile-menu" class="hidden md:hidden fixed top-16 left-0 right-0 z-40 bg-surface-container-lowest border-b border-surface-variant/30 shadow-lg p-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">manage_accounts</span>Users
        </a>
        <a href="{{ route('admin.recipes.index') }}" class="sidebar-link {{ request()->routeIs('admin.recipes.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">restaurant</span>Recipes
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">rate_review</span>Reviews
        </a>
        <a href="{{ route('dashboard') }}" class="sidebar-link">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>User Dashboard
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:text-red-600 hover:bg-red-500/10">
                <span class="material-symbols-outlined text-[20px]">logout</span>Logout
            </button>
        </form>
    </div>

    {{-- Admin Sidebar (Desktop) --}}
    <aside class="hidden md:flex flex-col w-[280px] fixed h-screen top-0 left-0 bg-surface-container-lowest border-r border-surface-variant/20 pt-8 pb-8 px-6 atmospheric-shadow z-40">

        {{-- Logo + Admin Badge --}}
        <div class="mb-8">
            <a href="{{ route('home') }}" class="font-display-xl text-headline-lg text-primary tracking-tight block mb-1">FlavorHub</a>
            <span class="inline-flex items-center gap-1 text-xs font-bold text-error bg-error-container px-2.5 py-0.5 rounded-full uppercase tracking-wide">
                <span class="material-symbols-outlined text-[12px]">shield</span>
                Admin Panel
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 flex flex-col gap-1">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider px-2 mb-2 text-xs">Management</p>

            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.dashboard') ? 'icon-filled' : '' }}">admin_panel_settings</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.users.*') ? 'icon-filled' : '' }}">manage_accounts</span>
                <span>Manage Users</span>
            </a>
            <a href="{{ route('admin.recipes.index') }}" class="sidebar-link {{ request()->routeIs('admin.recipes.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.recipes.*') ? 'icon-filled' : '' }}">restaurant</span>
                <span>Manage Recipes</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.reviews.*') ? 'icon-filled' : '' }}">rate_review</span>
                <span>Manage Reviews</span>
            </a>
        </nav>

        {{-- Bottom Section --}}
        <div class="mt-auto border-t border-surface-variant/20 pt-6 space-y-1">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider px-2 mb-2 text-xs">Account</p>

            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                <span>User Dashboard</span>
            </a>

            <button onclick="toggleDark()" id="theme-toggle-btn" class="sidebar-link">
                <span id="theme-icon" class="material-symbols-outlined text-[20px]">dark_mode</span>
                <span>Toggle Theme</span>
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:text-red-600 hover:bg-red-500/10">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Logout</span>
                </button>
            </form>

            {{-- Admin Mini Profile --}}
            <div class="flex items-center gap-3 mt-4 px-4">
                <img src="{{ auth()->user()->profile_photo_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-error/40">
                <div class="min-w-0">
                    <p class="font-body-md font-semibold text-on-surface text-sm truncate">{{ auth()->user()->name }}</p>
                    <p class="font-label-sm text-error text-xs font-bold uppercase">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 md:ml-[280px] pt-20 md:pt-8 px-5 md:px-10 pb-10 w-full">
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

        function toggleDark() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);
            const icon = document.getElementById('theme-icon');
            if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const icon = document.getElementById('theme-icon');
            if (icon && localStorage.getItem('darkMode') === 'true') {
                icon.textContent = 'light_mode';
            }
        });
    </script>
</body>
</html>
