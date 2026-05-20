<x-layouts.dashboard title="My Reviews">
<div class="animate-fade-in">
    <header class="mb-8">
        <h1 class="font-headline-lg text-headline-lg text-on-surface">My Reviews</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">{{ $reviews->total() }} reviews written</p>
    </header>

    @if($reviews->isEmpty())
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 p-16 text-center atmospheric-shadow">
        <span class="material-symbols-outlined text-[64px] text-outline-variant block mb-4">star</span>
        <h3 class="font-title-md text-title-md text-on-surface mb-2">No reviews yet</h3>
        <a href="{{ route('recipes.index') }}" class="btn-primary inline-flex items-center gap-2 mt-4">Explore Recipes</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($reviews as $review)
        <div class="bg-surface-container-lowest rounded-xl p-5 border border-surface-variant/30 atmospheric-shadow">
            <div class="flex items-start justify-between gap-4">
                <div class="flex gap-4">
                    <img src="{{ $review->recipe->image_url }}" alt="{{ $review->recipe->title }}" class="w-16 h-16 rounded-lg object-cover shrink-0">
                    <div>
                        <a href="{{ route('recipes.show', $review->recipe) }}" class="font-title-md text-title-md text-on-surface hover:text-primary transition-colors">
                            {{ $review->recipe->title }}
                        </a>
                        <div class="flex items-center gap-2 mt-1">
                            <x-star-rating :rating="$review->rating" size="sm" />
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($review->comment)
                        <p class="font-body-md text-body-md text-on-surface-variant mt-2 text-sm">{{ $review->comment }}</p>
                        @endif
                    </div>
                </div>
                <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-on-surface-variant hover:text-error transition-colors">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @if($reviews->hasPages())
    <div class="mt-8 flex justify-center">{{ $reviews->links() }}</div>
    @endif
    @endif
</div>
</x-layouts.dashboard>
