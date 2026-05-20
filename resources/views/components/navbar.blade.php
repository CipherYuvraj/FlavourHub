{{-- Navbar Component: glassmorphic, fixed, matches homePage.html reference --}}
<nav class="navbar-glass fixed top-0 w-full z-50 transition-colors duration-300">
    <div class="flex justify-between items-center h-20 px-5 md:px-16 max-w-[1280px] mx-auto">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="font-display-xl text-title-md text-primary tracking-tight">FlavorHub</a>

        {{-- Desktop Nav Links --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}"
               class="font-body-md text-body-md transition-colors duration-300 {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                Home
            </a>
            <a href="{{ route('recipes.index') }}"
               class="font-body-md text-body-md transition-colors duration-300 {{ request()->routeIs('recipes.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                Recipes
            </a>
            <a href="{{ route('about') }}"
               class="font-body-md text-body-md transition-colors duration-300 {{ request()->routeIs('about') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                About
            </a>
        </div>

        {{-- Right side: search + auth buttons --}}
        <div class="flex items-center gap-3">
            {{-- Search (desktop) --}}
            <form action="{{ route('recipes.index') }}" method="GET" class="hidden lg:flex items-center bg-surface-container-low rounded-full px-4 py-2 border border-surface-variant focus-within:border-primary/60 transition-all">
                <span class="material-symbols-outlined text-on-surface-variant mr-2 text-[20px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search recipes..."
                       class="bg-transparent border-none focus:ring-0 text-body-md font-body-md placeholder:text-on-surface-variant w-40 outline-none text-on-surface">
            </form>

            {{-- Dark mode toggle --}}
            <button onclick="toggleDark()" id="theme-toggle-btn" class="p-2 text-on-surface-variant hover:text-primary transition-colors rounded-full hover:bg-surface-container" title="Toggle dark mode">
                <span id="theme-icon" class="material-symbols-outlined text-[20px]">dark_mode</span>
            </button>

            @auth
                {{-- New Recipe FAB (only if verified) --}}
                @if(auth()->user()->hasVerifiedEmail())
                <a href="{{ route('recipes.create') }}"
                   class="hidden md:flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-primary to-primary-container text-on-primary text-label-sm font-label-sm rounded-full shadow-btn hover:scale-105 transition-transform duration-300">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    New Recipe
                </a>
                @endif

                {{-- Admin Panel link (admin only) --}}
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="hidden md:flex items-center gap-1 px-3 py-1.5 text-error bg-error-container text-label-sm font-label-sm rounded-full hover:scale-105 transition-transform duration-300"
                   title="Admin Panel">
                    <span class="material-symbols-outlined text-[16px]">shield</span>
                    Admin
                </a>
                @endif

                {{-- Dashboard Avatar --}}
                <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 p-1 rounded-full border-2 border-outline-variant/50 hover:border-primary/30 transition-all relative">
                    <img src="{{ auth()->user()->profile_photo_url }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-8 h-8 rounded-full object-cover">
                    {{-- Verified badge on avatar --}}
                    @if(auth()->user()->hasVerifiedEmail())
                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 rounded-full border-2 border-surface-container-lowest" title="Email verified"></span>
                    @endif
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden md:block px-4 py-2 text-primary font-label-sm text-label-sm border border-transparent hover:border-primary/20 rounded-full transition-all duration-300">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-5 py-2 bg-gradient-to-r from-primary to-primary-container text-on-primary font-label-sm text-label-sm rounded-full shadow-btn hover:scale-105 transition-transform duration-300">
                    Sign Up
                </a>
            @endauth

            {{-- Mobile menu button --}}
            <button onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
                    class="md:hidden p-2 text-on-surface-variant">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobile-nav" class="hidden md:hidden bg-surface-container-lowest border-t border-surface-variant/30 px-5 py-4 space-y-2">
        <a href="{{ route('home') }}" class="block py-2 text-on-surface-variant hover:text-primary">Home</a>
        <a href="{{ route('recipes.index') }}" class="block py-2 text-on-surface-variant hover:text-primary">Recipes</a>
        <a href="{{ route('about') }}" class="block py-2 text-on-surface-variant hover:text-primary">About</a>
        @auth
            <a href="{{ route('dashboard') }}" class="block py-2 text-on-surface-variant hover:text-primary">Dashboard</a>
            <a href="{{ route('recipes.create') }}" class="block py-2 text-primary font-semibold">+ New Recipe</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block py-2 text-red-500">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block py-2 text-primary">Login</a>
            <a href="{{ route('register') }}" class="block py-2 text-primary font-semibold">Sign Up</a>
        @endauth
    </div>
</nav>
