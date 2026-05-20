<x-layouts.app title="About FlavorHub">
<div class="pt-28 pb-20 px-5 md:px-16 max-w-[1280px] mx-auto">

    {{-- Hero --}}
    <div class="text-center mb-16">
        <h1 class="font-display-xl text-headline-lg-mobile md:text-display-xl text-on-surface mb-4">About FlavorHub</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            FlavorHub is a community-driven recipe sharing platform built for passionate home cooks, culinary students, and food lovers around the world.
        </p>
    </div>

    {{-- Feature cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-16">
        @php
        $features = [
            ['icon' => 'share',        'title' => 'Share Your Recipes',    'desc' => 'Upload your favorite dishes with step-by-step instructions and beautiful photos.'],
            ['icon' => 'star',         'title' => 'Rate & Review',         'desc' => 'Help the community discover the best recipes with honest ratings and reviews.'],
            ['icon' => 'favorite',     'title' => 'Save Favorites',        'desc' => 'Build your personal recipe collection by saving dishes you love.'],
        ];
        @endphp
        @foreach($features as $f)
        <div class="bg-surface-container-lowest rounded-xl p-8 border border-surface-variant/30 atmospheric-shadow text-center hover:-translate-y-1 transition-transform duration-300">
            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mx-auto mb-5">
                <span class="material-symbols-outlined icon-filled text-[28px]">{{ $f['icon'] }}</span>
            </div>
            <h3 class="font-title-md text-title-md text-on-surface mb-3">{{ $f['title'] }}</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">{{ $f['desc'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- CTA --}}
    @guest
    <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-primary to-primary-container text-center py-16 px-8">
        <h2 class="font-headline-lg text-headline-lg text-white mb-4">Ready to start cooking?</h2>
        <p class="font-body-lg text-body-lg text-white/80 mb-8">Join thousands of culinary creators sharing their passion.</p>
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary font-semibold rounded-full hover:bg-primary-fixed transition-colors shadow-lg">
            <span class="material-symbols-outlined text-[20px]">person_add</span>
            Create Free Account
        </a>
    </div>
    @endguest
</div>
</x-layouts.app>
