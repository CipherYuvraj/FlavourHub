<x-layouts.dashboard title="My Recipes">
<div class="animate-fade-in">
    <header class="flex justify-between items-center mb-8">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">My Recipes</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">{{ $recipes->total() }} recipes published</p>
        </div>
        <a href="{{ route('recipes.create') }}" class="btn-primary flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">add</span> New Recipe
        </a>
    </header>

    @if($recipes->isEmpty())
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 p-16 text-center atmospheric-shadow">
        <span class="material-symbols-outlined text-[64px] text-outline-variant block mb-4">restaurant</span>
        <h3 class="font-title-md text-title-md text-on-surface mb-2">No recipes yet</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-6">Start sharing your culinary creations!</p>
        <a href="{{ route('recipes.create') }}" class="btn-primary inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span> Create First Recipe
        </a>
    </div>
    @else
    <div class="bg-surface-container-lowest rounded-xl atmospheric-shadow border border-surface-variant/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container/50">
                    <tr class="border-b border-surface-variant/40">
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Recipe</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden md:table-cell">Cuisine</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden lg:table-cell">Difficulty</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden lg:table-cell">Rating</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden xl:table-cell">Reviews</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden xl:table-cell">Created</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recipes as $r)
                    <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-surface-container shrink-0">
                                    <img src="{{ $r->image_url }}" alt="{{ $r->title }}" class="w-full h-full object-cover">
                                </div>
                                <a href="{{ route('recipes.show', $r) }}" class="font-body-md font-medium text-on-surface hover:text-primary transition-colors group-hover:text-primary">
                                    {{ $r->title }}
                                </a>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-on-surface-variant text-sm hidden md:table-cell">{{ $r->cuisine_type }}</td>
                        <td class="py-4 px-6 hidden lg:table-cell">
                            <span class="{{ match($r->difficulty) { 'Easy' => 'badge-easy', 'Medium' => 'badge-medium', 'Hard' => 'badge-hard', default => 'badge-easy' } }}">
                                {{ $r->difficulty }}
                            </span>
                        </td>
                        <td class="py-4 px-6 hidden lg:table-cell">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined icon-filled text-amber-400" style="font-size:14px">star</span>
                                <span class="font-label-sm text-label-sm text-on-surface">
                                    {{ $r->reviews_avg_rating ? number_format($r->reviews_avg_rating, 1) : '—' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-on-surface-variant text-sm hidden xl:table-cell">{{ $r->reviews_count }}</td>
                        <td class="py-4 px-6 text-on-surface-variant text-sm hidden xl:table-cell">{{ $r->created_at->format('M d, Y') }}</td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('recipes.show', $r) }}" class="text-on-surface-variant hover:text-primary transition-colors" title="View">
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </a>
                                <a href="{{ route('recipes.edit', $r) }}" class="text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                                <form action="{{ route('recipes.destroy', $r) }}" method="POST" onsubmit="return confirm('Delete &quot;{{ $r->title }}&quot;?')">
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
        @if($recipes->hasPages())
        <div class="p-4 border-t border-surface-variant/20 flex justify-center">
            {{ $recipes->links() }}
        </div>
        @endif
    </div>
    @endif
</div>
</x-layouts.dashboard>
