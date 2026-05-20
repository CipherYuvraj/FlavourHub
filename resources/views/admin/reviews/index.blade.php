<x-layouts.admin title="Manage Reviews">
<div class="animate-fade-in">

    {{-- Header --}}
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">Manage Reviews</h1>
            <p class="font-body-md text-on-surface-variant mt-1">{{ $reviews->total() }} reviews across all recipes</p>
        </div>
    </header>

    {{-- Search / Filter --}}
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by user, recipe, or comment..."
               class="form-input max-w-xs py-2 px-4 text-sm rounded-full">
        <select name="rating" class="form-input max-w-[140px] py-2 px-4 text-sm rounded-full">
            <option value="">All Ratings</option>
            @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
            @endfor
        </select>
        <button type="submit" class="btn-primary py-2 px-5 text-sm">Search</button>
        @if(request()->hasAny(['search','rating']))
            <a href="{{ route('admin.reviews.index') }}" class="btn-outline py-2 px-4 text-sm">Clear</a>
        @endif
    </form>

    {{-- Reviews Table --}}
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 atmospheric-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-surface-variant/40 bg-surface-container/50">
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">Reviewer</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden sm:table-cell">Recipe</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">Rating</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden md:table-cell">Comment</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden lg:table-cell">Date</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors">
                        {{-- Reviewer --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}"
                                     class="w-8 h-8 rounded-full object-cover shrink-0 border border-surface-variant/30">
                                <p class="font-body-md font-medium text-on-surface text-sm">{{ $review->user->name }}</p>
                            </div>
                        </td>
                        {{-- Recipe --}}
                        <td class="py-3 px-4 hidden sm:table-cell">
                            <a href="{{ route('recipes.show', $review->recipe) }}" target="_blank"
                               class="text-sm text-primary hover:underline truncate max-w-[150px] block">
                                {{ $review->recipe->title }}
                            </a>
                        </td>
                        {{-- Star Rating --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="material-symbols-outlined text-[14px] {{ $i <= $review->rating ? 'icon-filled text-amber-400' : 'text-surface-variant' }}">star</span>
                                @endfor
                                <span class="text-xs text-on-surface-variant ml-1">{{ $review->rating }}/5</span>
                            </div>
                        </td>
                        {{-- Comment --}}
                        <td class="py-3 px-4 hidden md:table-cell">
                            <p class="text-sm text-on-surface-variant truncate max-w-[200px]">
                                {{ $review->comment ?: '—' }}
                            </p>
                        </td>
                        {{-- Date --}}
                        <td class="py-3 px-4 text-on-surface-variant text-xs hidden lg:table-cell">
                            {{ $review->created_at->format('M j, Y') }}
                        </td>
                        {{-- Delete Action --}}
                        <td class="py-3 px-4">
                            <div class="flex justify-end">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                      onsubmit="return confirm('Delete this review by {{ addslashes($review->user->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-error hover:text-error/70 transition-colors" title="Delete Review">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-[40px] block mb-2">rate_review</span>
                            No reviews found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        @if($reviews->hasPages())
        <div class="px-4 py-3 border-t border-surface-variant/20">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>

</div>
</x-layouts.admin>
