<x-layouts.app title="Home">

{{-- ───── HERO SECTION ───── --}}
<section class="relative w-full overflow-hidden" style="min-height: 70vh;">
    {{-- Background image --}}
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1400&auto=format&fit=crop&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"></div>

    {{-- Hero content --}}
    <div class="relative z-10 flex flex-col items-start justify-end h-full px-5 md:px-16 max-w-[1280px] mx-auto pt-32 pb-12 md:pb-20" style="min-height:70vh">
        <span class="inline-block px-3 py-1 mb-4 rounded-full bg-primary text-on-primary font-label-sm text-label-sm tracking-wider uppercase">
            Featured
        </span>
        <h1 class="font-display-xl text-headline-lg-mobile md:text-display-xl text-white mb-3 max-w-2xl text-balance">
            Discover & Share <br class="hidden md:block">Amazing Recipes
        </h1>
        <p class="font-body-lg text-body-lg text-white/80 mb-6 max-w-xl hidden md:block">
            Join thousands of culinary creators. Browse thousands of recipes, rate your favorites, and share your best dishes with the world.
        </p>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('recipes.index') }}" class="btn-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">explore</span>
                Explore Recipes
            </a>
            @guest
            <a href="{{ route('register') }}" class="px-6 py-3 bg-white/15 backdrop-blur-sm text-white border border-white/30 font-semibold rounded-full hover:bg-white/25 transition-all">
                Join for Free
            </a>
            @endguest
        </div>
    </div>
</section>

<div class="pt-8 pb-20 px-5 md:px-16 max-w-[1280px] mx-auto">

    {{-- ───── SEARCH BAR ───── --}}
    <div class="mb-10 -mt-8 relative z-20">
        <form action="{{ route('recipes.index') }}" method="GET"
              class="flex items-center gap-3 bg-surface-container-lowest rounded-2xl shadow-[0_8px_30px_rgba(0,0,0,0.08)] border border-surface-variant/30 px-5 py-4">
            <span class="material-symbols-outlined text-on-surface-variant text-[24px]">search</span>
            <input type="text" name="search" placeholder="Search recipes by name, cuisine, or ingredient..."
                   class="flex-1 bg-transparent border-none focus:ring-0 outline-none font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60">
            <button type="submit" class="btn-primary py-2 px-5 text-sm">
                Search
            </button>
        </form>
    </div>

    {{-- ───── CATEGORIES ───── --}}
    <section class="mb-12">
        <h2 class="font-title-md text-title-md text-on-surface mb-5">Explore by Category</h2>
        @php
        $categoryImages = [
            'Italian'       => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200&auto=format&fit=crop&q=60',
            'Mexican'       => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=200&auto=format&fit=crop&q=60',
            'Asian'         => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=200&auto=format&fit=crop&q=60',
            'Mediterranean' => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=200&auto=format&fit=crop&q=60',
            'American'      => 'https://images.unsplash.com/photo-1550547660-d9450f859349?w=200&auto=format&fit=crop&q=60',
            'Indian'        => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=200&auto=format&fit=crop&q=60',
            'French'        => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=200&auto=format&fit=crop&q=60',
            'Japanese'      => 'https://images.unsplash.com/photo-1617196034738-26c5f7c977ce?w=200&auto=format&fit=crop&q=60',
        ];
        @endphp
        <div class="flex overflow-x-auto gap-5 pb-3 snap-x scrollbar-hide">
            @foreach($categories as $cat)
            <a href="{{ route('recipes.index', ['cuisine' => $cat]) }}"
               class="flex-none snap-start group cursor-pointer text-center">
                <div class="w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden border-2 border-transparent group-hover:border-primary/30 transition-all duration-300 shadow-card group-hover:shadow-card-hover">
                    <img src="{{ $categoryImages[$cat] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200' }}"
                         alt="{{ $cat }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                         loading="lazy">
                </div>
                <p class="mt-2 font-label-sm text-label-sm text-on-surface-variant group-hover:text-primary transition-colors">{{ $cat }}</p>
            </a>
            @endforeach
        </div>
    </section>

    {{-- ───── TRENDING RECIPES ───── --}}
    <section class="mb-12">
        <div class="flex justify-between items-end mb-5">
            <h2 class="font-title-md text-title-md text-on-surface">Trending Recipes</h2>
            <a href="{{ route('recipes.index') }}" class="font-label-sm text-label-sm text-primary hover:underline">View All</a>
        </div>

        @if($trending->isEmpty())
            <div class="text-center py-16 text-on-surface-variant">
                <span class="material-symbols-outlined text-[48px] mb-3 block">restaurant</span>
                <p class="font-body-md">No recipes yet. <a href="{{ route('recipes.create') }}" class="text-primary underline">Be the first!</a></p>
            </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            @foreach($trending as $recipe)
                <x-recipe-card :recipe="$recipe" />
            @endforeach
        </div>
        @endif
    </section>

    {{-- ───── TOP RATED ───── --}}
    @if($topRated->count() > 0)
    <section class="mb-12">
        <div class="flex justify-between items-end mb-5">
            <h2 class="font-title-md text-title-md text-on-surface">Top Rated</h2>
            <a href="{{ route('recipes.index', ['sort' => 'rating']) }}" class="font-label-sm text-label-sm text-primary hover:underline">See More</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            @foreach($topRated as $recipe)
            <a href="{{ route('recipes.show', $recipe) }}"
               class="group relative rounded-xl overflow-hidden shadow-card hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1">
                <div class="aspect-square">
                    <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="absolute top-2 right-2 bg-[#FFF9C4]/90 backdrop-blur-md px-2 py-1 rounded-full flex items-center gap-1 shadow-sm">
                    <span class="material-symbols-outlined icon-filled text-amber-700" style="font-size:14px">star</span>
                    <span class="font-label-sm text-label-sm text-amber-900">{{ number_format($recipe->reviews_avg_rating, 1) }}</span>
                </div>
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-4 pt-12">
                    <h3 class="font-title-md text-title-md text-white mb-1 line-clamp-2">{{ $recipe->title }}</h3>
                    <p class="font-label-sm text-label-sm text-white/70 flex items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size:12px">schedule</span>
                        {{ $recipe->formatted_time }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ───── CTA SECTION ───── --}}
    @guest
    <section class="rounded-2xl overflow-hidden relative">
        <div class="absolute inset-0 bg-gradient-to-br from-primary to-primary-container opacity-90"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6 px-8 py-12 text-white">
            <div>
                <h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg mb-2">Ready to share your recipes?</h2>
                <p class="font-body-lg text-body-lg text-white/80 max-w-lg">Join FlavorHub and start sharing your culinary creations with thousands of food lovers.</p>
            </div>
            <a href="{{ route('register') }}"
               class="flex-shrink-0 px-8 py-4 bg-white text-primary font-semibold rounded-full hover:bg-primary-fixed transition-colors shadow-lg">
                Get Started Free
            </a>
        </div>
    </section>
    @endguest
</div>

</x-layouts.app>
