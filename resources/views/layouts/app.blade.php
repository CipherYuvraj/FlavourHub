<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — FlavorHub' : 'FlavorHub — Share & Discover Amazing Recipes' }}</title>
    <meta name="description" content="{{ $description ?? 'FlavorHub is a recipe sharing platform where culinary creators share, rate, and discover amazing recipes from around the world.' }}">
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

        // Dark mode toggle
        const html = document.documentElement;
        const dm = localStorage.getItem('darkMode');
        if (dm === 'true') html.classList.add('dark');

        function toggleDark() {
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);
        }
    </script>
</body>
</html>
