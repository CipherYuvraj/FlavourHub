<x-layouts.app title="Explore Recipes">

<div class="pt-28 pb-16 px-5 md:px-16 max-w-[1280px] mx-auto">

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-1">
                Explore Recipes
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Discover amazing recipes from around the world.
            </p>
        </div>

        {{-- Sort --}}
        <form method="GET" action="{{ route('recipes.index') }}" class="flex items-center gap-2" id="sort-form">
            @foreach(request()->except('sort') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <div class="flex items-center bg-surface-container-low rounded-lg px-4 py-2 border border-surface-variant/30 gap-2">
                <span class="font-label-sm text-label-sm text-on-surface-variant">Sort by:</span>
                <select name="sort" onchange="document.getElementById('sort-form').submit()"
                        class="bg-transparent border-none font-body-md text-body-md text-on-surface focus:ring-0 outline-none cursor-pointer p-0">
                    <option value="latest"  {{ request('sort') === 'latest'  ? 'selected' : '' }}>Latest</option>
                    <option value="rating"  {{ request('sort') === 'rating'  ? 'selected' : '' }}>Highest Rated</option>
                    <option value="time"    {{ request('sort') === 'time'    ? 'selected' : '' }}>Quickest</option>
                    <option value="oldest"  {{ request('sort') === 'oldest'  ? 'selected' : '' }}>Oldest</option>
                </select>
            </div>
        </form>
    </div>

    <div class="flex flex-col lg:flex-row gap-gutter">

        {{-- ───── FILTER SIDEBAR ───── --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <form method="GET" action="{{ route('recipes.index') }}" id="filter-form">
                {{-- Preserve sort --}}
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="bg-surface-container-lowest rounded-xl p-6 shadow-atmospheric border border-surface-variant/30 sticky top-24">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="font-title-md text-title-md text-on-surface">Filters</h2>
                        <a href="{{ route('recipes.index') }}" class="font-label-sm text-label-sm text-primary hover:underline">Clear all</a>
                    </div>

                    {{-- Search --}}
                    <div class="mb-5">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant mb-3 uppercase tracking-wider">Search</h3>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Recipe name..."
                                   class="w-full pl-9 pr-3 py-2 border border-outline-variant rounded-lg font-body-md text-body-md text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 bg-surface-container-lowest">
                        </div>
                    </div>

                    <div class="h-px bg-surface-variant/50 mb-5"></div>

                    {{-- Cuisine --}}
                    <div class="mb-5">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant mb-3 uppercase tracking-wider">Cuisine Type</h3>
                        <div class="space-y-2">
                            @foreach($cuisines as $c)
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" name="cuisine" value="{{ $c }}"
                                       {{ request('cuisine') === $c ? 'checked' : '' }}
                                       onchange="document.getElementById('filter-form').submit()"
                                       class="text-primary border-outline-variant focus:ring-primary">
                                <span class="font-body-md text-body-md text-on-surface group-hover:text-primary transition-colors text-sm">{{ $c }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="h-px bg-surface-variant/50 mb-5"></div>

                    {{-- Difficulty --}}
                    <div class="mb-5">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant mb-3 uppercase tracking-wider">Difficulty</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Easy', 'Medium', 'Hard'] as $diff)
                            <label>
                                <input type="radio" name="difficulty" value="{{ $diff }}"
                                       {{ request('difficulty') === $diff ? 'checked' : '' }}
                                       onchange="document.getElementById('filter-form').submit()"
                                       class="sr-only">
                                <span class="px-3 py-1 rounded-full border cursor-pointer font-label-sm text-label-sm transition-colors block
                                    {{ request('difficulty') === $diff
                                        ? 'border-primary bg-primary/10 text-primary'
                                        : 'border-outline-variant text-on-surface hover:border-primary hover:text-primary' }}">
                                    {{ $diff }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2 bg-primary text-on-primary font-label-sm text-label-sm rounded-lg hover:bg-surface-tint transition-colors">
                        Apply Filters
                    </button>
                </div>
            </form>
        </aside>

        {{-- ───── RECIPE GRID ───── --}}
        <div class="flex-1">
            @if($recipes->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[64px] mb-4 text-outline-variant">search_off</span>
                    <h3 class="font-title-md text-title-md text-on-surface mb-2">No recipes found</h3>
                    <p class="font-body-md text-body-md text-center max-w-sm">Try adjusting your filters or search terms.</p>
                    <a href="{{ route('recipes.index') }}" class="mt-4 btn-primary text-sm py-2 px-5">Clear Filters</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter animate-fade-in">
                    @foreach($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($recipes->hasPages())
                <div class="mt-10 flex justify-center items-center gap-2">
                    {{-- Prev --}}
                    @if($recipes->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-surface-variant text-on-surface-variant/40 cursor-not-allowed">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </span>
                    @else
                        <a href="{{ $recipes->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-surface-variant text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </a>
                    @endif

                    @foreach($recipes->getUrlRange(1, $recipes->lastPage()) as $page => $url)
                        @if($page == $recipes->currentPage())
                            <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-body-md text-body-md shadow-glowing">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-surface-variant text-on-surface hover:border-primary hover:text-primary transition-colors font-body-md text-body-md">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($recipes->hasMorePages())
                        <a href="{{ $recipes->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-surface-variant text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </a>
                    @else
                        <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-surface-variant text-on-surface-variant/40 cursor-not-allowed">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </span>
                    @endif
                </div>
                @endif
            @endif
        </div>
    </div>
</div>

</x-layouts.app>
