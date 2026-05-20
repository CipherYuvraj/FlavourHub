<x-layouts.dashboard title="Settings">
<div class="animate-fade-in max-w-2xl">
    <header class="mb-8">
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Profile Settings</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Update your personal information and profile photo.</p>
    </header>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @if($errors->any())
        <div class="bg-error-container border border-error/30 rounded-xl p-4">
            @foreach($errors->all() as $e)
                <p class="text-on-error-container text-sm">• {{ $e }}</p>
            @endforeach
        </div>
        @endif

        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow space-y-5">
            {{-- Profile Photo --}}
            <div class="flex items-center gap-5">
                <img src="{{ auth()->user()->profile_photo_url }}"
                     alt="Profile" id="avatar-preview"
                     class="w-20 h-20 rounded-full object-cover border-2 border-outline-variant/30">
                <div>
                    <label class="cursor-pointer btn-outline py-2 px-4 text-sm inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">upload</span>
                        Change Photo
                        <input type="file" name="profile_photo" accept="image/*" class="hidden" id="avatar-input">
                    </label>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">Max 2MB, JPEG/PNG/WebP</p>
                </div>
            </div>

            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-input" required>
            </div>
            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-input" required>
            </div>
            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Bio <span class="text-on-surface-variant font-normal">(optional)</span></label>
                <textarea name="bio" rows="3" maxlength="500"
                          placeholder="Tell the community about yourself..."
                          class="form-input resize-none">{{ old('bio', auth()->user()->bio) }}</textarea>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('dashboard') }}" class="btn-outline py-3">Cancel</a>
            <button type="submit" class="btn-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Save Changes
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('avatar-input').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>
</x-layouts.dashboard>
