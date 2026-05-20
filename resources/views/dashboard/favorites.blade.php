<x-layouts.dashboard title="Favorites">
<div class="animate-fade-in">
    <header class="mb-8">
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Saved Recipes</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">{{ $favorites->total() }} recipes saved</p>
    </header>

    @if($favorites->isEmpty())
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 p-16 text-center atmospheric-shadow">
        <span class="material-symbols-outlined text-[64px] text-outline-variant block mb-4">favorite</span>
        <h3 class="font-title-md text-title-md text-on-surface mb-2">No saved recipes yet</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-6">Browse recipes and tap the heart to save them here.</p>
        <a href="{{ route('recipes.index') }}" class="btn-primary inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">explore</span> Browse Recipes
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
        @foreach($favorites as $recipe)
        <div class="recipe-card group">
            <div class="relative h-52 overflow-hidden">
                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute top-3 right-3 bg-white/85 backdrop-blur-md rounded-full px-2 py-1 flex items-center gap-1 shadow-sm">
                    <span class="material-symbols-outlined icon-filled text-amber-400" style="font-size:14px">star</span>
                    <span class="font-label-sm text-label-sm text-on-surface">
                        {{ $recipe->reviews_avg_rating ? number_format($recipe->reviews_avg_rating, 1) : 'New' }}
                    </span>
                </div>
                {{-- Remove from favorites --}}
                <form action="{{ route('favorites.store', $recipe) }}" method="POST" class="absolute top-3 left-3">
                    @csrf
                    <button type="submit" class="bg-white/85 backdrop-blur-md rounded-full p-1.5 text-primary shadow-sm hover:bg-error-container transition-colors" title="Remove from favorites">
                        <span class="material-symbols-outlined icon-filled text-[20px]">favorite</span>
                    </button>
                </form>
            </div>
            <div class="p-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="{{ match($recipe->difficulty) { 'Easy' => 'badge-easy', 'Medium' => 'badge-medium', 'Hard' => 'badge-hard', default => 'badge-easy' } }}">{{ $recipe->difficulty }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size:14px">schedule</span>
                        {{ $recipe->formatted_time }}
                    </span>
                </div>
                <h3 class="font-title-md text-title-md text-on-surface group-hover:text-primary transition-colors mb-1">
                    <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
                </h3>
                <p class="font-label-sm text-label-sm text-on-surface-variant">by {{ $recipe->user->name }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @if($favorites->hasPages())
    <div class="mt-8 flex justify-center">{{ $favorites->links() }}</div>
    @endif
    @endif
</div>
</x-layouts.dashboard>
