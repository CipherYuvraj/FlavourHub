<x-layouts.admin title="Admin Dashboard">
<div class="animate-fade-in">

    {{-- Page Header --}}
    <header class="flex justify-between items-center mb-8">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">Admin Dashboard</h1>
            <p class="font-body-md text-on-surface-variant mt-1">
                Platform overview as of {{ now()->format('F j, Y') }}
            </p>
        </div>
        <a href="{{ route('recipes.index') }}" target="_blank"
           class="btn-outline py-2 px-5 text-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            View Site
        </a>
    </header>

    {{-- ───── STATS GRID ───── --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
        $stats = [
            ['icon' => 'group',        'label' => 'Total Users',    'value' => $totalUsers,   'sub' => "{$adminCount} admins",          'color' => 'text-blue-500'],
            ['icon' => 'menu_book',    'label' => 'Total Recipes',  'value' => $totalRecipes, 'sub' => 'published on platform',         'color' => 'text-primary'],
            ['icon' => 'rate_review',  'label' => 'Total Reviews',  'value' => $totalReviews, 'sub' => 'across all recipes',            'color' => 'text-amber-500'],
            ['icon' => 'verified',     'label' => 'Verified Users', 'value' => $verifiedCount,'sub' => ($totalUsers - $verifiedCount) . ' unverified', 'color' => 'text-green-500'],
        ];
        @endphp

        @foreach($stats as $stat)
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 p-5 atmospheric-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-20 h-20 bg-surface-container rounded-bl-full -mr-4 -mt-4 transition-transform duration-500 group-hover:scale-110"></div>
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-[22px] {{ $stat['color'] }}">{{ $stat['icon'] }}</span>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide text-xs">{{ $stat['label'] }}</p>
            </div>
            <p class="text-3xl font-bold text-on-surface leading-none mb-1">{{ number_format($stat['value']) }}</p>
            <p class="font-label-sm text-label-sm text-on-surface-variant text-xs">{{ $stat['sub'] }}</p>
        </div>
        @endforeach
    </section>

    @if($bannedCount > 0)
    <div class="mb-6 p-4 bg-error-container/30 border border-error/20 rounded-xl flex items-center gap-3">
        <span class="material-symbols-outlined text-error">warning</span>
        <p class="font-body-md text-on-surface">
            <strong class="text-error">{{ $bannedCount }} banned account{{ $bannedCount > 1 ? 's' : '' }}</strong>
            on the platform.
            <a href="{{ route('admin.users.index') }}" class="text-primary underline ml-1">Manage users</a>
        </p>
    </div>
    @endif

    {{-- ───── MAIN TABLES ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Users (spans 1 col) --}}
        <div class="lg:col-span-1">
            <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 atmospheric-shadow p-6 h-full">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="font-title-md text-title-md text-on-surface">Recent Users</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-primary font-label-sm text-xs uppercase hover:underline">View All</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentUsers as $user)
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                             class="w-8 h-8 rounded-full object-cover shrink-0 border border-surface-variant/30">
                        <div class="flex-1 min-w-0">
                            <p class="font-body-md font-semibold text-on-surface text-sm truncate">{{ $user->name }}</p>
                            <p class="font-label-sm text-on-surface-variant text-xs truncate">{{ $user->email }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            @if($user->isAdmin())
                                <span class="text-[10px] font-bold text-error bg-error-container px-1.5 py-0.5 rounded-full uppercase">Admin</span>
                            @else
                                <span class="text-[10px] font-bold text-on-surface-variant bg-surface-container px-1.5 py-0.5 rounded-full uppercase">User</span>
                            @endif
                            @if($user->email_verified_at)
                                <span class="material-symbols-outlined text-[14px] text-green-500" title="Verified">verified</span>
                            @else
                                <span class="material-symbols-outlined text-[14px] text-amber-500" title="Unverified">pending</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Recipes (spans 2 cols) --}}
        <div class="lg:col-span-2">
            <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 atmospheric-shadow p-6">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="font-title-md text-title-md text-on-surface">Recent Recipes</h2>
                    <a href="{{ route('admin.recipes.index') }}" class="text-primary font-label-sm text-xs uppercase hover:underline">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-variant/40">
                                <th class="py-2 px-3 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">Recipe</th>
                                <th class="py-2 px-3 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden sm:table-cell">Author</th>
                                <th class="py-2 px-3 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden md:table-cell">Rating</th>
                                <th class="py-2 px-3 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentRecipes as $recipe)
                            <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors">
                                <td class="py-3 px-3">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}"
                                             class="w-8 h-8 rounded-lg object-cover shrink-0">
                                        <div>
                                            <p class="font-body-md font-medium text-on-surface text-sm truncate max-w-[120px]">{{ $recipe->title }}</p>
                                            <p class="text-xs text-on-surface-variant">{{ $recipe->cuisine_type }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-on-surface-variant text-sm hidden sm:table-cell">{{ $recipe->user->name }}</td>
                                <td class="py-3 px-3 hidden md:table-cell">
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined icon-filled text-amber-400 text-[14px]">star</span>
                                        <span class="text-sm text-on-surface">{{ $recipe->reviews_avg_rating ? number_format($recipe->reviews_avg_rating, 1) : '—' }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST"
                                          onsubmit="return confirm('Delete \'{{ addslashes($recipe->title) }}\'?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-error hover:text-error/70 transition-colors" title="Delete">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
</x-layouts.admin>
