<x-layouts.app :title="$recipe->title">

{{-- ───── HERO BANNER ───── --}}
<header class="relative w-full overflow-hidden" style="height: 520px; min-height: 400px;">
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('{{ $recipe->image_url }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent"></div>

    {{-- Recipe meta over hero --}}
    <div class="absolute bottom-0 w-full px-5 md:px-16 pb-8 max-w-[1280px] mx-auto left-0 right-0">
        <div class="flex flex-wrap gap-2 mb-3">
            <span class="inline-flex items-center px-3 py-1 bg-surface-container/80 backdrop-blur-md rounded-full font-label-sm text-label-sm text-on-surface-variant">
                {{ $recipe->cuisine_type }}
            </span>
            <span class="inline-flex items-center px-3 py-1 bg-surface-container/80 backdrop-blur-md rounded-full font-label-sm text-label-sm text-on-surface-variant">
                {{ $recipe->difficulty }}
            </span>
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-container/80 backdrop-blur-md rounded-full font-label-sm text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[14px]">schedule</span>
                {{ $recipe->formatted_time }}
            </span>
        </div>
        <h1 class="font-display-xl text-headline-lg-mobile md:text-display-xl text-on-background mb-4">{{ $recipe->title }}</h1>
        <div class="flex items-center justify-between flex-wrap gap-4">
            {{-- Author --}}
            <div class="flex items-center gap-3">
                <img src="{{ $recipe->user->profile_photo_url }}"
                     alt="{{ $recipe->user->name }}"
                     class="w-12 h-12 rounded-full border-2 border-surface-container object-cover">
                <div>
                    <p class="font-title-md text-title-md text-on-surface">{{ $recipe->user->name }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Recipe Author</p>
                </div>
            </div>
            {{-- Actions & Rating summary --}}
            <div class="flex items-center gap-4 flex-wrap">
                @if(auth()->check() && auth()->id() === $recipe->user_id)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('recipes.edit', $recipe) }}" class="btn-outline py-1.5 px-4 text-sm bg-surface-container/80 backdrop-blur-md text-on-surface border-surface-variant hover:bg-surface-variant">
                            <span class="material-symbols-outlined text-[16px] mr-1">edit</span> Edit
                        </a>
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this recipe?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-outline py-1.5 px-4 text-sm border-error/50 text-error bg-surface-container/80 backdrop-blur-md hover:bg-error-container">
                                <span class="material-symbols-outlined text-[16px] mr-1">delete</span> Delete
                            </button>
                        </form>
                    </div>
                @endif
                <div class="flex items-center gap-2 bg-secondary-container/50 backdrop-blur-md px-4 py-2 rounded-full">
                    <span class="material-symbols-outlined icon-filled text-amber-500 text-[20px]">star</span>
                    <span class="font-title-md text-title-md text-on-background">
                        {{ $recipe->reviews_avg_rating ? number_format($recipe->reviews_avg_rating, 1) : '—' }}
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">({{ $recipe->reviews_count }} reviews)</span>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ───── MAIN CONTENT ───── --}}
<main class="max-w-[1280px] mx-auto px-5 md:px-16 py-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter">

    {{-- Left: Ingredients + Instructions --}}
    <div class="lg:col-span-8 space-y-10">

        {{-- Description --}}
        <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">{{ $recipe->description }}</p>

        {{-- Ingredients --}}
        <section>
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Ingredients</h2>
                <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-3 py-1 rounded-full">
                    {{ count($recipe->ingredients) }} items
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($recipe->ingredients as $ingredient)
                <label class="flex items-center p-4 bg-surface rounded-xl border border-surface-variant cursor-pointer hover:border-outline-variant transition-colors atmospheric-shadow group">
                    <input type="checkbox" class="h-5 w-5 text-primary rounded border-surface-variant focus:ring-primary transition-all mr-3">
                    <span class="font-body-md text-body-md text-on-surface group-hover:text-primary transition-colors">{{ $ingredient }}</span>
                </label>
                @endforeach
            </div>
        </section>

        {{-- Instructions --}}
        <section>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">Instructions</h2>
            <div class="space-y-5 border-l-2 border-surface-variant ml-4 pl-8 relative">
                @foreach($recipe->instructions as $i => $step)
                <div class="relative">
                    <div class="absolute -left-[43px] top-0 w-8 h-8 rounded-full flex items-center justify-center font-title-md text-sm
                        {{ $i === 0 ? 'bg-primary-container text-white glowing-shadow' : 'bg-surface-container text-on-surface-variant border border-surface-variant' }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="bg-surface p-6 rounded-xl border border-surface-variant atmospheric-shadow">
                        <p class="font-body-md text-body-md text-on-surface-variant">{{ $step }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- Reviews Section --}}
        <section>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">Reviews</h2>

            {{-- Write a Review --}}
            @auth
                @if(!$userReview)
                <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 mb-6 atmospheric-shadow">
                    <h3 class="font-title-md text-title-md text-on-surface mb-4">Write a Review</h3>
                    <form action="{{ route('reviews.store', $recipe) }}" method="POST" class="space-y-4">
                        @csrf
                        {{-- Star picker --}}
                        <div>
                            <label class="font-label-sm text-label-sm text-on-surface block mb-2">Your Rating</label>
                            <div class="flex gap-2" id="star-picker">
                                @for($s = 1; $s <= 5; $s++)
                                <label class="cursor-pointer group">
                                    <input type="radio" name="rating" value="{{ $s }}" class="sr-only" required>
                                    <span class="material-symbols-outlined transition-all duration-200 text-outline-variant group-hover:text-amber-400" style="font-size:32px">star</span>
                                </label>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <label class="font-label-sm text-label-sm text-on-surface block mb-2">Comment <span class="text-on-surface-variant font-normal">(optional)</span></label>
                            <textarea name="comment" rows="3" maxlength="1000"
                                      placeholder="Share your experience with this recipe..."
                                      class="form-input resize-none">{{ old('comment') }}</textarea>
                            @error('comment')<p class="text-error text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn-primary text-sm py-2.5 px-6">
                            Submit Review
                        </button>
                    </form>
                </div>
                @else
                {{-- User's existing review --}}
                <div class="bg-primary-container/10 border border-primary/20 rounded-xl p-5 mb-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-label-sm text-label-sm text-primary mb-1">Your review</p>
                            <x-star-rating :rating="$userReview->rating" size="sm" />
                            <p class="font-body-md text-body-md text-on-surface mt-2">{{ $userReview->comment }}</p>
                        </div>
                        <form action="{{ route('reviews.destroy', $userReview) }}" method="POST" onsubmit="return confirm('Delete your review?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-on-surface-variant hover:text-error transition-colors">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            @else
                <div class="bg-surface-container rounded-xl p-6 mb-6 text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        <a href="{{ route('login') }}" class="text-primary font-semibold">Login</a> to write a review.
                    </p>
                </div>
            @endauth

            {{-- All Reviews --}}
            @forelse($recipe->reviews->where('user_id', '!=', auth()->id()) as $review)
            <div class="bg-surface-container-lowest rounded-xl p-5 border border-surface-variant/30 atmospheric-shadow mb-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}"
                             class="w-10 h-10 rounded-full object-cover border border-outline-variant/30">
                        <div>
                            <p class="font-body-md font-semibold text-on-surface text-sm">{{ $review->user->name }}</p>
                            <x-star-rating :rating="$review->rating" size="sm" />
                        </div>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @if($review->comment)
                <p class="font-body-md text-body-md text-on-surface-variant">{{ $review->comment }}</p>
                @endif
            </div>
            @empty
            <p class="text-center font-body-md text-body-md text-on-surface-variant py-8">No reviews yet. Be the first!</p>
            @endforelse
        </section>
    </div>

    {{-- Right: Sticky Sidebar --}}
    <div class="lg:col-span-4">
        <div class="sticky top-24 bg-surface p-6 rounded-xl border border-surface-variant atmospheric-shadow space-y-3">

            {{-- Favorite button --}}
            @auth
            <form action="{{ route('favorites.store', $recipe) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-4 flex items-center justify-center gap-2 rounded-lg font-title-md text-title-md transition-all duration-200 hover:scale-[1.02]
                    {{ $isFavorited ? 'bg-gradient-to-r from-primary to-primary-container text-white glowing-shadow' : 'bg-gradient-to-r from-primary to-primary-container text-white glowing-shadow' }}">
                    <span class="material-symbols-outlined {{ $isFavorited ? 'icon-filled' : '' }}">bookmark</span>
                    <span>{{ $isFavorited ? 'Saved' : 'Save Recipe' }}</span>
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="w-full py-3 px-4 bg-gradient-to-r from-primary to-primary-container text-white font-title-md text-title-md rounded-lg flex items-center justify-center gap-2 hover:scale-[1.02] transition-transform glowing-shadow">
                <span class="material-symbols-outlined">bookmark</span>
                Save Recipe
            </a>
            @endauth

            {{-- Edit / Delete (owner) --}}
            @auth
            @if(auth()->id() === $recipe->user_id)
            <a href="{{ route('recipes.edit', $recipe) }}"
               class="w-full py-3 px-4 border border-outline text-primary font-title-md text-title-md rounded-lg flex items-center justify-center gap-2 hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined">edit</span>
                Edit Recipe
            </a>
            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recipe?')">
                @csrf @method('DELETE')
                <button type="submit" class="w-full py-3 px-4 border border-error/40 text-error font-title-md text-title-md rounded-lg flex items-center justify-center gap-2 hover:bg-error/5 transition-colors">
                    <span class="material-symbols-outlined">delete</span>
                    Delete Recipe
                </button>
            </form>
            @endif
            @endauth

            <hr class="border-surface-variant">

            {{-- Quick Stats --}}
            <div class="bg-surface-container-low p-4 rounded-lg space-y-3">
                <h4 class="font-title-md text-title-md text-on-surface">Recipe Stats</h4>
                <div class="flex justify-between items-center font-label-sm text-label-sm text-on-surface-variant">
                    <span>Cuisine</span>
                    <span class="text-on-surface font-semibold">{{ $recipe->cuisine_type }}</span>
                </div>
                <div class="flex justify-between items-center font-label-sm text-label-sm text-on-surface-variant">
                    <span>Difficulty</span>
                    <span class="text-on-surface font-semibold">{{ $recipe->difficulty }}</span>
                </div>
                <div class="flex justify-between items-center font-label-sm text-label-sm text-on-surface-variant">
                    <span>Cooking Time</span>
                    <span class="text-on-surface font-semibold">{{ $recipe->formatted_time }}</span>
                </div>
                <div class="flex justify-between items-center font-label-sm text-label-sm text-on-surface-variant">
                    <span>Total Ingredients</span>
                    <span class="text-on-surface font-semibold">{{ count($recipe->ingredients) }}</span>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- ───── RELATED RECIPES ───── --}}
@if($related->count() > 0)
<section class="px-5 md:px-16 max-w-[1280px] mx-auto pb-16">
    <h2 class="font-title-md text-title-md text-on-surface mb-5">More {{ $recipe->cuisine_type }} Recipes</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        @foreach($related as $r)
            <x-recipe-card :recipe="$r" />
        @endforeach
    </div>
</section>
@endif

{{-- Star rating JS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = document.querySelectorAll('#star-picker label');
    labels.forEach((label, idx) => {
        const star = label.querySelector('span');
        const radio = label.querySelector('input');
        label.addEventListener('mouseenter', () => {
            labels.forEach((l, i) => {
                l.querySelector('span').style.color = i <= idx ? '#F5A623' : '';
                l.querySelector('span').style.fontVariationSettings = i <= idx ? "'FILL' 1" : "'FILL' 0";
            });
        });
        label.addEventListener('mouseleave', () => {
            const checked = document.querySelector('#star-picker input:checked');
            const checkedIdx = checked ? parseInt(checked.value) - 1 : -1;
            labels.forEach((l, i) => {
                l.querySelector('span').style.color = i <= checkedIdx ? '#F5A623' : '';
                l.querySelector('span').style.fontVariationSettings = i <= checkedIdx ? "'FILL' 1" : "'FILL' 0";
            });
        });
        radio.addEventListener('change', () => {
            labels.forEach((l, i) => {
                l.querySelector('span').style.color = i <= idx ? '#F5A623' : '';
                l.querySelector('span').style.fontVariationSettings = i <= idx ? "'FILL' 1" : "'FILL' 0";
            });
        });
    });
});
</script>

</x-layouts.app>
