@props(['recipe', 'showFavorite' => false])

{{-- Recipe Card matching recipeListingPage.html reference --}}
<div class="recipe-card">
    {{-- Image area --}}
    <div class="relative h-56 overflow-hidden">
        <img src="{{ $recipe->image_url }}"
             alt="{{ $recipe->title }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
             loading="lazy">

        {{-- Gradient overlay on hover --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>

        {{-- Rating badge --}}
        <div class="absolute top-3 right-3 bg-white/85 backdrop-blur-md rounded-full px-2 py-1 flex items-center gap-1 shadow-sm">
            <span class="material-symbols-outlined icon-filled text-amber-400" style="font-size:14px">star</span>
            <span class="font-label-sm text-label-sm text-on-surface">
                {{ $recipe->reviews_avg_rating ? number_format($recipe->reviews_avg_rating, 1) : 'New' }}
            </span>
        </div>

        {{-- Favorite button --}}
        @auth
        <form action="{{ route('favorites.store', $recipe) }}" method="POST" class="absolute top-3 left-3">
            @csrf
            @php
                $isFav = auth()->user()->favorites()->where('recipe_id', $recipe->id)->exists();
            @endphp
            <button type="submit"
                    class="bg-white/85 backdrop-blur-md rounded-full p-1.5 flex items-center justify-center shadow-sm transition-colors {{ $isFav ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    title="{{ $isFav ? 'Remove from favorites' : 'Save recipe' }}">
                <span class="material-symbols-outlined text-[20px] {{ $isFav ? 'icon-filled' : '' }}">favorite</span>
            </button>
        </form>
        @endauth
    </div>

    {{-- Card body --}}
    <div class="p-4">
        <div class="flex items-center gap-2 mb-2">
            {{-- Difficulty badge --}}
            @php
                $badge = match($recipe->difficulty) {
                    'Easy'   => 'badge-easy',
                    'Medium' => 'badge-medium',
                    'Hard'   => 'badge-hard',
                    default  => 'badge-easy',
                };
            @endphp
            <span class="{{ $badge }}">{{ $recipe->difficulty }}</span>

            {{-- Cooking time --}}
            <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:14px">schedule</span>
                {{ $recipe->formatted_time }}
            </span>

            {{-- Reviews count --}}
            @if(isset($recipe->reviews_count) && $recipe->reviews_count > 0)
            <span class="font-label-sm text-label-sm text-on-surface-variant ml-auto flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:14px">chat_bubble</span>
                {{ $recipe->reviews_count }}
            </span>
            @endif
        </div>

        <h3 class="font-title-md text-title-md text-on-surface mb-1 group-hover:text-primary transition-colors line-clamp-2">
            <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
        </h3>

        <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mt-1">
            <span class="material-symbols-outlined" style="font-size:14px">person</span>
            {{ $recipe->user->name ?? 'Unknown Chef' }}
        </p>
    </div>
</div>
