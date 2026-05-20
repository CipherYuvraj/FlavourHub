<x-layouts.dashboard title="Dashboard">
<div class="animate-fade-in">
    {{-- Page Header --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="font-display-xl text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Welcome back, {{ Str::words(auth()->user()->name, 1, '') }}!
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Here's what's happening in your kitchen today.</p>
        </div>
        <a href="{{ route('recipes.create') }}"
           class="btn-primary flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            New Recipe
        </a>
    </header>

    {{-- ───── STATS GRID ───── --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-8">
        @php
        $stats = [
            ['icon' => 'menu_book',   'label' => 'Total Recipes',   'value' => $totalRecipes,   'trend' => 'View all', 'link' => route('dashboard.recipes')],
            ['icon' => 'favorite',    'label' => 'Total Likes',      'value' => number_format($totalLikes),   'trend' => 'All time'],
            ['icon' => 'star',        'label' => 'Avg. Rating',      'value' => $avgRating ?: '—', 'trend' => 'Across all recipes'],
            ['icon' => 'chat_bubble', 'label' => 'Total Reviews',    'value' => $totalReviews,   'trend' => 'View all', 'link' => route('dashboard.reviews')],
        ];
        @endphp
        @foreach($stats as $stat)
        <div class="glass-panel atmospheric-shadow rounded-xl p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-primary-container/20 rounded-bl-full -mr-4 -mt-4 transition-transform duration-500 group-hover:scale-110"></div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined">{{ $stat['icon'] }}</span>
                </div>
                <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase">{{ $stat['label'] }}</h3>
            </div>
            <p class="text-[36px] font-bold text-on-surface leading-none mb-1">{{ $stat['value'] }}</p>
            <p class="font-label-sm text-label-sm text-primary mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">trending_up</span>
                @if(isset($stat['link']))
                    <a href="{{ $stat['link'] }}" class="hover:underline">{{ $stat['trend'] }}</a>
                @else
                    {{ $stat['trend'] }}
                @endif
            </p>
        </div>
        @endforeach
    </section>

    {{-- ───── COMPLEX LAYOUT ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">

        {{-- Left: Tables (spans 2) --}}
        <div class="lg:col-span-2 flex flex-col gap-stack-md">

            {{-- Recent Recipes Table --}}
            <section class="bg-surface-container-lowest rounded-xl atmospheric-shadow border border-surface-variant/20 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-title-md text-title-md text-on-surface">Recent Recipes</h2>
                    <a href="{{ route('dashboard.recipes') }}" class="text-primary font-label-sm text-label-sm uppercase hover:underline">View All</a>
                </div>

                @if($recentRecipes->isEmpty())
                <div class="text-center py-10">
                    <span class="material-symbols-outlined text-[40px] text-outline-variant block mb-2">restaurant</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">No recipes yet.</p>
                    <a href="{{ route('recipes.create') }}" class="btn-primary text-sm py-2 px-4 mt-3 inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">add</span> Create First Recipe
                    </a>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-variant/40">
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Recipe</th>
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden sm:table-cell">Cuisine</th>
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden md:table-cell">Rating</th>
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentRecipes as $r)
                            <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-surface-container shrink-0">
                                            <img src="{{ $r->image_url }}" alt="{{ $r->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <a href="{{ route('recipes.show', $r) }}" class="font-body-md font-medium text-on-surface hover:text-primary transition-colors text-sm truncate max-w-[160px]">
                                            {{ $r->title }}
                                        </a>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-on-surface-variant text-sm hidden sm:table-cell">{{ $r->cuisine_type }}</td>
                                <td class="py-4 px-4 hidden md:table-cell">
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined icon-filled text-amber-400 text-[14px]">star</span>
                                        <span class="font-label-sm text-label-sm text-on-surface">
                                            {{ $r->reviews_avg_rating ? number_format($r->reviews_avg_rating, 1) : '—' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('recipes.edit', $r) }}" class="text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="{{ route('recipes.destroy', $r) }}" method="POST" onsubmit="return confirm('Delete {{ $r->title }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-on-surface-variant hover:text-error transition-colors" title="Delete">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </section>

            {{-- Favorites quick grid --}}
            <section>
                <h2 class="font-title-md text-title-md text-on-surface mb-4">Saved Recipes</h2>
                @php $savedRecipes = auth()->user()->favorites()->with('user')->withAvg('reviews','rating')->limit(4)->get(); @endphp
                @if($savedRecipes->isEmpty())
                <div class="bg-surface-container-lowest rounded-xl p-6 border border-surface-variant/20 text-center">
                    <span class="material-symbols-outlined text-[32px] text-outline-variant block mb-2">favorite</span>
                    <p class="font-body-md text-body-md text-on-surface-variant text-sm">No saved recipes yet. Browse and save your favorites!</p>
                    <a href="{{ route('recipes.index') }}" class="text-primary font-label-sm text-label-sm hover:underline mt-2 block">Browse Recipes →</a>
                </div>
                @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($savedRecipes as $fav)
                    <a href="{{ route('recipes.show', $fav) }}" class="group relative rounded-xl overflow-hidden aspect-square atmospheric-shadow">
                        <img src="{{ $fav->image_url }}" alt="{{ $fav->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-3">
                            <h3 class="text-white font-semibold text-xs truncate">{{ $fav->title }}</h3>
                        </div>
                    </a>
                    @endforeach
                    <a href="{{ route('favorites.index') }}" class="group relative rounded-xl overflow-hidden aspect-square bg-primary-container/10 border border-primary/20 flex flex-col items-center justify-center hover:bg-primary-container/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-[28px]">explore</span>
                        <p class="font-label-sm text-label-sm text-on-surface text-xs mt-1">View All</p>
                    </a>
                </div>
                @endif
            </section>
        </div>

        {{-- Right: Activity Feed --}}
        <div class="lg:col-span-1">
            <section class="bg-surface-container-lowest rounded-xl atmospheric-shadow border border-surface-variant/20 p-6 h-full">
                <h2 class="font-title-md text-title-md text-on-surface mb-6">Recent Activity</h2>

                @if($recentActivity->isEmpty())
                <p class="font-body-md text-body-md text-on-surface-variant text-sm text-center py-8">No activity yet. Publish a recipe to start!</p>
                @else
                <div class="relative border-l border-surface-variant/40 ml-3 space-y-7">
                    @foreach($recentActivity as $act)
                    <div class="relative pl-6">
                        <div class="absolute -left-[5px] top-1 w-2.5 h-2.5 rounded-full bg-primary ring-4 ring-white"></div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">{{ $act->created_at->diffForHumans() }}</p>
                        <p class="font-body-md text-on-surface text-sm">
                            <strong>{{ $act->user->name }}</strong> reviewed your
                            <a href="{{ route('recipes.show', $act->recipe) }}" class="text-primary hover:underline">{{ $act->recipe->title }}</a>
                        </p>
                        @if($act->comment)
                        <div class="mt-2 bg-surface p-3 rounded-lg border border-surface-variant/20 text-sm text-on-surface-variant italic line-clamp-2">
                            "{{ $act->comment }}"
                        </div>
                        @endif
                        <div class="flex items-center gap-0.5 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="material-symbols-outlined {{ $i <= $act->rating ? 'icon-filled text-amber-400' : 'text-outline-variant' }}" style="font-size:12px">star</span>
                            @endfor
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('dashboard.reviews') }}" class="w-full mt-6 py-3 flex justify-center rounded-lg border border-surface-variant text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider hover:bg-surface-variant/20 transition-colors">
                    View All Activity
                </a>
                @endif
            </section>
        </div>
    </div>
</div>
</x-layouts.dashboard>
