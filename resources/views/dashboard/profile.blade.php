<x-layouts.dashboard title="My Profile">
<div class="animate-fade-in max-w-[1280px] mx-auto">
    <header class="flex justify-between items-center mb-8">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">My Profile</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Manage your public persona and view your recipes.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn-primary flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">edit</span> Edit Profile
        </a>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        
        {{-- Profile Details Card --}}
        <div class="lg:col-span-1">
            <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow text-center">
                <div class="mb-5 relative inline-block">
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-surface-container">
                    <a href="{{ route('profile.edit') }}" class="absolute bottom-0 right-0 w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                    </a>
                </div>
                
                <h2 class="font-title-lg text-title-lg text-on-surface">{{ $user->name }}</h2>
                <p class="font-body-md text-on-surface-variant text-sm mb-4">{{ $user->email }}</p>
                
                <div class="bg-surface-container-low rounded-lg p-4 mb-5 text-left text-on-surface-variant text-sm border border-surface-variant/20 italic">
                    @if($user->bio)
                        "{{ $user->bio }}"
                    @else
                        No bio provided yet. Add one to tell the community about your culinary journey!
                    @endif
                </div>

                <div class="flex justify-between items-center px-4 py-3 bg-surface-container/50 rounded-lg">
                    <div class="text-center">
                        <span class="block font-title-md text-title-md text-on-surface">{{ $user->recipes->count() }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Recipes</span>
                    </div>
                    <div class="text-center">
                        <span class="block font-title-md text-title-md text-on-surface">{{ $user->reviews()->count() ?? 0 }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Reviews</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- User's Recipes --}}
        <div class="lg:col-span-2">
            <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow h-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-title-md text-title-md text-on-surface">Recent Recipes</h3>
                    <a href="{{ route('dashboard.recipes') }}" class="font-label-sm text-label-sm text-primary hover:underline">Manage All</a>
                </div>

                @if($user->recipes->isEmpty())
                <div class="text-center py-12 border-2 border-dashed border-outline-variant/30 rounded-xl">
                    <span class="material-symbols-outlined text-[48px] text-outline-variant block mb-3">restaurant_menu</span>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">You haven't published any recipes yet.</p>
                    <a href="{{ route('recipes.create') }}" class="btn-primary text-sm py-2 px-5 inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">add</span> Create Recipe
                    </a>
                </div>
                @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($user->recipes as $r)
                    <div class="border border-surface-variant/40 rounded-xl overflow-hidden hover:border-surface-variant transition-colors group bg-surface">
                        <div class="flex gap-4 p-3">
                            <div class="w-20 h-20 shrink-0 overflow-hidden rounded-lg">
                                <img src="{{ $r->image_url }}" alt="{{ $r->title }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-body-md font-semibold text-on-surface truncate">
                                        <a href="{{ route('recipes.show', $r) }}" class="hover:text-primary transition-colors">{{ $r->title }}</a>
                                    </h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="font-label-sm text-[11px] text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">{{ $r->cuisine_type }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <div class="flex items-center gap-1 text-on-surface-variant">
                                        <span class="material-symbols-outlined icon-filled text-amber-400 text-[14px]">star</span>
                                        <span class="text-xs font-medium">{{ $r->reviews_avg_rating ? number_format($r->reviews_avg_rating, 1) : '—' }}</span>
                                    </div>
                                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('recipes.edit', $r) }}" class="p-1 text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
</x-layouts.dashboard>
