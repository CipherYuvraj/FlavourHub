<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — FlavorHub' : 'FlavorHub — Share & Discover Amazing Recipes' }}</title>
    <meta name="description" content="{{ $description ?? 'FlavorHub is a recipe sharing platform where culinary creators share, rate, and discover amazing recipes from around the world.' }}">
    {{-- Dark mode init: runs before CSS to prevent flash --}}
    <script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md antialiased flex flex-col min-h-screen">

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

    {{-- Email Verification Banner (shown to unverified logged-in users) --}}
    <x-verification-banner />

    {{-- Navbar --}}
    <x-navbar />

    {{-- Main Content --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-footer />

    <script>
        // Auto-dismiss toasts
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
            html.classList.toggle('light', !isDark);
            localStorage.setItem('darkMode', isDark);
            // Update icon
            const icon = document.getElementById('theme-icon');
            if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }

        // Set correct icon on page load
        document.addEventListener('DOMContentLoaded', function() {
            const icon = document.getElementById('theme-icon');
            if (icon && localStorage.getItem('darkMode') === 'true') {
                icon.textContent = 'light_mode';
            }
        });
    </script>
</body>
</html>
