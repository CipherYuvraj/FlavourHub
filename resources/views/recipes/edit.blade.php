<x-layouts.app :title="'Edit: ' . $recipe->title">
<div class="pt-28 pb-16 px-5 md:px-16 max-w-[860px] mx-auto">

    <div class="mb-8">
        <a href="{{ route('recipes.show', $recipe) }}" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors font-label-sm text-label-sm mb-4">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Recipe
        </a>
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Edit Recipe</h1>
    </div>

    <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        @if($errors->any())
        <div class="bg-error-container border border-error/30 text-on-error-container rounded-xl p-4">
            @foreach($errors->all() as $error)
                <p class="font-body-md text-body-md text-sm">• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        {{-- Basic Info --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow space-y-5">
            <h2 class="font-title-md text-title-md text-on-surface">Basic Information</h2>
            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Title *</label>
                <input type="text" name="title" value="{{ old('title', $recipe->title) }}" class="form-input" required>
            </div>
            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Description *</label>
                <textarea name="description" rows="3" class="form-input resize-none" required>{{ old('description', $recipe->description) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Cooking Time (mins)</label>
                    <input type="number" name="cooking_time" value="{{ old('cooking_time', $recipe->cooking_time) }}" min="1" max="480" class="form-input" required>
                </div>
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Difficulty</label>
                    <select name="difficulty" class="form-input" required>
                        @foreach(['Easy', 'Medium', 'Hard'] as $d)
                            <option value="{{ $d }}" {{ old('difficulty', $recipe->difficulty) === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Cuisine Type</label>
                    <select name="cuisine_type" class="form-input" required>
                        @foreach($cuisines as $c)
                            <option value="{{ $c }}" {{ old('cuisine_type', $recipe->cuisine_type) === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Image --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <h2 class="font-title-md text-title-md text-on-surface mb-4">Recipe Photo</h2>
            @if($recipe->image)
            <div class="mb-4">
                <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Current photo:</p>
                <img src="{{ $recipe->image_url }}" alt="Current" class="h-32 rounded-xl object-cover">
            </div>
            @endif
            <div id="drop-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-6 text-center cursor-pointer hover:border-primary/50 transition-colors">
                <span class="material-symbols-outlined text-[36px] text-on-surface-variant/50 block mb-2">add_photo_alternate</span>
                <p class="font-body-md text-body-md text-on-surface-variant text-sm">Upload a new photo (optional)</p>
                <input type="file" name="image" accept="image/*" id="image-input" class="hidden">
                <img id="image-preview" src="" alt="Preview" class="hidden mt-3 mx-auto max-h-40 rounded-xl object-cover">
            </div>
        </div>

        {{-- Ingredients --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-title-md text-title-md text-on-surface">Ingredients</h2>
                <button type="button" onclick="addIngredient()" class="flex items-center gap-1 text-primary font-label-sm text-label-sm hover:underline">
                    <span class="material-symbols-outlined text-[16px]">add</span> Add
                </button>
            </div>
            <div id="ingredients-container" class="space-y-3">
                @foreach(old('ingredients', $recipe->ingredients) as $idx => $ing)
                <div class="flex gap-2 ingredient-row">
                    <input type="text" name="ingredients[]" value="{{ $ing }}" placeholder="Ingredient..." class="form-input flex-1">
                    <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error px-2 {{ $idx < 2 ? 'invisible' : '' }}">
                        <span class="material-symbols-outlined text-[20px]">remove_circle</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Instructions --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-title-md text-title-md text-on-surface">Instructions</h2>
                <button type="button" onclick="addStep()" class="flex items-center gap-1 text-primary font-label-sm text-label-sm hover:underline">
                    <span class="material-symbols-outlined text-[16px]">add</span> Add Step
                </button>
            </div>
            <div id="steps-container" class="space-y-3">
                @foreach(old('instructions', $recipe->instructions) as $idx => $step)
                <div class="flex gap-3 step-row">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center font-label-sm text-label-sm mt-3 step-num">{{ $idx + 1 }}</span>
                    <textarea name="instructions[]" rows="2" class="form-input flex-1 resize-none">{{ $step }}</textarea>
                    <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error px-1 {{ $idx < 2 ? 'invisible' : '' }}">
                        <span class="material-symbols-outlined text-[20px]">remove_circle</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('recipes.show', $recipe) }}" class="btn-outline py-3">Cancel</a>
            <button type="submit" class="btn-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Save Changes
            </button>
        </div>
    </form>
</div>

<script>
const dropZone = document.getElementById('drop-zone');
const imgInput = document.getElementById('image-input');
const preview = document.getElementById('image-preview');
dropZone.addEventListener('click', () => imgInput.click());
imgInput.addEventListener('change', () => {
    const file = imgInput.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => { preview.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(file);
    }
});
function addIngredient() {
    const c = document.getElementById('ingredients-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2 ingredient-row';
    div.innerHTML = `<input type="text" name="ingredients[]" placeholder="Ingredient..." class="form-input flex-1">
        <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error px-2"><span class="material-symbols-outlined text-[20px]">remove_circle</span></button>`;
    c.appendChild(div);
}
function addStep() {
    const c = document.getElementById('steps-container');
    const num = c.querySelectorAll('.step-row').length + 1;
    const div = document.createElement('div');
    div.className = 'flex gap-3 step-row';
    div.innerHTML = `<span class="flex-shrink-0 w-7 h-7 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center font-label-sm text-label-sm mt-3 step-num">${num}</span>
        <textarea name="instructions[]" rows="2" class="form-input flex-1 resize-none"></textarea>
        <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error px-1"><span class="material-symbols-outlined text-[20px]">remove_circle</span></button>`;
    c.appendChild(div);
}
function removeRow(btn) {
    btn.closest('[class*="-row"]').remove();
    document.querySelectorAll('.step-num').forEach((el, i) => el.textContent = i + 1);
}
</script>
</x-layouts.app>
