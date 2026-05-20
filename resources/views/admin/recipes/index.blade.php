<x-layouts.admin title="Manage Recipes">
<div class="animate-fade-in">

    {{-- Header --}}
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">Manage Recipes</h1>
            <p class="font-body-md text-on-surface-variant mt-1">{{ $recipes->total() }} recipes on the platform</p>
        </div>
    </header>

    {{-- Search / Filter --}}
    <form method="GET" action="{{ route('admin.recipes.index') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search title or cuisine..."
               class="form-input max-w-xs py-2 px-4 text-sm rounded-full">
        <select name="cuisine" class="form-input max-w-[160px] py-2 px-4 text-sm rounded-full">
            <option value="">All Cuisines</option>
            @foreach($cuisines as $c)
                <option value="{{ $c }}" {{ request('cuisine') === $c ? 'selected' : '' }}>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary py-2 px-5 text-sm">Search</button>
        @if(request()->hasAny(['search','cuisine']))
            <a href="{{ route('admin.recipes.index') }}" class="btn-outline py-2 px-4 text-sm">Clear</a>
        @endif
    </form>

    {{-- Recipes Table --}}
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 atmospheric-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-surface-variant/40 bg-surface-container/50">
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">Recipe</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden sm:table-cell">Author</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden md:table-cell">Cuisine</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden lg:table-cell">Rating</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden lg:table-cell">Reviews</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recipes as $recipe)
                    <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}"
                                     class="w-10 h-10 rounded-lg object-cover shrink-0">
                                <div>
                                    <a href="{{ route('recipes.show', $recipe) }}" target="_blank"
                                       class="font-body-md font-semibold text-on-surface text-sm hover:text-primary transition-colors">
                                        {{ $recipe->title }}
                                    </a>
                                    <p class="text-xs text-on-surface-variant">{{ $recipe->difficulty }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-on-surface-variant text-sm hidden sm:table-cell">{{ $recipe->user->name }}</td>
                        <td class="py-3 px-4 text-on-surface-variant text-sm hidden md:table-cell">{{ $recipe->cuisine_type }}</td>
                        <td class="py-3 px-4 hidden lg:table-cell">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined icon-filled text-amber-400 text-[14px]">star</span>
                                <span class="text-sm text-on-surface">{{ $recipe->reviews_avg_rating ? number_format($recipe->reviews_avg_rating, 1) : '—' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-on-surface text-sm font-medium hidden lg:table-cell">{{ $recipe->reviews_count }}</td>
                        <td class="py-3 px-4">
                            <div class="flex justify-end items-center gap-2">
                                <a href="{{ route('recipes.show', $recipe) }}" target="_blank"
                                   class="text-on-surface-variant hover:text-primary transition-colors" title="View">
                                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                </a>
                                <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST"
                                      onsubmit="return confirm('Delete \'{{ addslashes($recipe->title) }}\'? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-error hover:text-error/70 transition-colors" title="Delete">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-[40px] block mb-2">no_meals</span>
                            No recipes found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recipes->hasPages())
        <div class="px-4 py-3 border-t border-surface-variant/20">
            {{ $recipes->links() }}
        </div>
        @endif
    </div>

</div>
</x-layouts.admin>
