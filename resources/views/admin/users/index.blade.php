<x-layouts.admin title="Manage Users">
<div class="animate-fade-in">

    {{-- Header --}}
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface">Manage Users</h1>
            <p class="font-body-md text-on-surface-variant mt-1">{{ $users->total() }} users registered on FlavorHub</p>
        </div>
    </header>

    {{-- Search / Filter Bar --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by name or email..."
               class="form-input max-w-xs py-2 px-4 text-sm rounded-full">
        <select name="role" class="form-input max-w-[140px] py-2 px-4 text-sm rounded-full">
            <option value="">All Roles</option>
            <option value="user"  {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="btn-primary py-2 px-5 text-sm">Search</button>
        @if(request()->hasAny(['search','role']))
            <a href="{{ route('admin.users.index') }}" class="btn-outline py-2 px-4 text-sm">Clear</a>
        @endif
    </form>

    {{-- Users Table --}}
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/20 atmospheric-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-surface-variant/40 bg-surface-container/50">
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">User</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden md:table-cell">Email</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs">Role</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden sm:table-cell">Verified</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden lg:table-cell">Recipes</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs hidden lg:table-cell">Reviews</th>
                        <th class="py-3 px-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-xs text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="border-b border-surface-variant/20 hover:bg-surface/50 transition-colors {{ $user->is_banned ? 'opacity-60' : '' }}">
                        {{-- User Info --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                     class="w-9 h-9 rounded-full object-cover border border-surface-variant/30 shrink-0">
                                <div>
                                    <p class="font-body-md font-semibold text-on-surface text-sm">{{ $user->name }}</p>
                                    @if($user->is_banned)
                                        <span class="text-[10px] font-bold text-error bg-error-container px-1.5 py-0.5 rounded-full">BANNED</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        {{-- Email --}}
                        <td class="py-3 px-4 text-on-surface-variant text-sm hidden md:table-cell">{{ $user->email }}</td>
                        {{-- Role Badge --}}
                        <td class="py-3 px-4">
                            @if($user->isAdmin())
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-error bg-error-container px-2 py-0.5 rounded-full uppercase">
                                    <span class="material-symbols-outlined text-[10px]">shield</span> Admin
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full uppercase">User</span>
                            @endif
                        </td>
                        {{-- Email Verified --}}
                        <td class="py-3 px-4 hidden sm:table-cell">
                            @if($user->email_verified_at)
                                <span class="material-symbols-outlined text-green-500 text-[20px]" title="Email verified">verified</span>
                            @else
                                <span class="material-symbols-outlined text-amber-500 text-[20px]" title="Email not verified">pending</span>
                            @endif
                        </td>
                        {{-- Recipe Count --}}
                        <td class="py-3 px-4 text-on-surface text-sm font-medium hidden lg:table-cell">{{ $user->recipes_count }}</td>
                        {{-- Review Count --}}
                        <td class="py-3 px-4 text-on-surface text-sm font-medium hidden lg:table-cell">{{ $user->reviews_count }}</td>
                        {{-- Actions --}}
                        <td class="py-3 px-4">
                            <div class="flex justify-end items-center gap-2">
                                {{-- Ban / Unban --}}
                                @if(!$user->isAdmin())
                                <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="{{ $user->is_banned ? 'text-green-600 hover:text-green-700' : 'text-amber-600 hover:text-amber-700' }} transition-colors"
                                            title="{{ $user->is_banned ? 'Unban User' : 'Ban User' }}">
                                        <span class="material-symbols-outlined text-[18px]">{{ $user->is_banned ? 'lock_open' : 'block' }}</span>
                                    </button>
                                </form>
                                {{-- Delete --}}
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Delete {{ addslashes($user->name) }} and ALL their content? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-error hover:text-error/70 transition-colors" title="Delete User">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                                @else
                                    <span class="text-xs text-on-surface-variant italic">Protected</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-[40px] block mb-2">group_off</span>
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        @if($users->hasPages())
        <div class="px-4 py-3 border-t border-surface-variant/20">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>
</x-layouts.admin>
