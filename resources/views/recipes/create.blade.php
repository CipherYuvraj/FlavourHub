<x-layouts.app title="Create New Recipe">
<div class="pt-28 pb-16 px-5 md:px-16 max-w-[860px] mx-auto">

    <div class="mb-8">
        <a href="{{ route('recipes.index') }}" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors font-label-sm text-label-sm mb-4">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Recipes
        </a>
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Create New Recipe</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Share your culinary creation with the FlavorHub community.</p>
    </div>

    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="bg-error-container border border-error/30 text-on-error-container rounded-xl p-4">
            <p class="font-label-sm text-label-sm mb-2 font-bold">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="font-body-md text-body-md text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Card 1: Basic Info --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow space-y-5">
            <h2 class="font-title-md text-title-md text-on-surface">Basic Information</h2>

            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Recipe Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Creamy Truffle Pasta"
                       class="form-input @error('title') border-error @enderror" required>
                @error('title')<p class="text-error text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="font-label-sm text-label-sm text-on-surface block mb-2">Description *</label>
                <textarea name="description" rows="3" placeholder="Describe your recipe in a few sentences..."
                          class="form-input resize-none @error('description') border-error @enderror" required>{{ old('description') }}</textarea>
                @error('description')<p class="text-error text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Cooking Time (mins) *</label>
                    <input type="number" name="cooking_time" value="{{ old('cooking_time', 30) }}" min="1" max="480"
                           class="form-input @error('cooking_time') border-error @enderror" required>
                </div>
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Difficulty *</label>
                    <select name="difficulty" class="form-input @error('difficulty') border-error @enderror" required>
                        @foreach(['Easy', 'Medium', 'Hard'] as $d)
                            <option value="{{ $d }}" {{ old('difficulty') === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-label-sm text-label-sm text-on-surface block mb-2">Cuisine Type *</label>
                    <select name="cuisine_type" class="form-input @error('cuisine_type') border-error @enderror" required>
                        @foreach($cuisines as $c)
                            <option value="{{ $c }}" {{ old('cuisine_type') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Card 2: Image --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <h2 class="font-title-md text-title-md text-on-surface mb-4">Recipe Photo</h2>
            <div id="drop-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-8 text-center cursor-pointer hover:border-primary/50 transition-colors">
                <span class="material-symbols-outlined text-[48px] text-on-surface-variant/50 block mb-3">add_photo_alternate</span>
                <p class="font-body-md text-body-md text-on-surface-variant mb-2">Click or drag to upload a photo</p>
                <p class="font-label-sm text-label-sm text-on-surface-variant/60">JPEG, PNG, WebP — max 5MB</p>
                <input type="file" name="image" accept="image/*" id="image-input" class="hidden">
                <img id="image-preview" src="" alt="Preview" class="hidden mt-4 mx-auto max-h-48 rounded-xl object-cover">
            </div>
            @error('image')<p class="text-error text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        {{-- Card 3: Ingredients --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-title-md text-title-md text-on-surface">Ingredients</h2>
                <button type="button" onclick="addIngredient()" class="flex items-center gap-1 text-primary font-label-sm text-label-sm hover:underline">
                    <span class="material-symbols-outlined text-[16px]">add</span> Add
                </button>
            </div>
            <div id="ingredients-container" class="space-y-3">
                @php $ingredients = old('ingredients', ['', '']) @endphp
                @foreach($ingredients as $idx => $ing)
                <div class="flex gap-2 ingredient-row">
                    <input type="text" name="ingredients[]" value="{{ $ing }}"
                           placeholder="e.g. 2 cups all-purpose flour"
                           class="form-input flex-1">
                    <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error transition-colors px-2 {{ $idx < 2 ? 'invisible' : '' }}">
                        <span class="material-symbols-outlined text-[20px]">remove_circle</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Card 4: Instructions --}}
        <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/30 p-6 atmospheric-shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-title-md text-title-md text-on-surface">Instructions</h2>
                <button type="button" onclick="addStep()" class="flex items-center gap-1 text-primary font-label-sm text-label-sm hover:underline">
                    <span class="material-symbols-outlined text-[16px]">add</span> Add Step
                </button>
            </div>
            <div id="steps-container" class="space-y-3">
                @php $instructions = old('instructions', ['', '']) @endphp
                @foreach($instructions as $idx => $step)
                <div class="flex gap-3 step-row">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center font-label-sm text-label-sm mt-3 step-num">{{ $idx + 1 }}</span>
                    <textarea name="instructions[]" rows="2" placeholder="Describe this step..."
                              class="form-input flex-1 resize-none">{{ $step }}</textarea>
                    <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error transition-colors px-1 {{ $idx < 2 ? 'invisible' : '' }}">
                        <span class="material-symbols-outlined text-[20px]">remove_circle</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex gap-3 justify-end">
            <a href="{{ route('recipes.index') }}" class="btn-outline py-3">Cancel</a>
            <button type="submit" class="btn-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">publish</span>
                Publish Recipe
            </button>
        </div>
    </form>
</div>

<script>
// Image upload preview
const dropZone = document.getElementById('drop-zone');
const imgInput = document.getElementById('image-input');
const preview = document.getElementById('image-preview');

dropZone.addEventListener('click', () => imgInput.click());
imgInput.addEventListener('change', showPreview);
dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-primary'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-primary'));
dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-primary');
    if (e.dataTransfer.files[0]) {
        imgInput.files = e.dataTransfer.files;
        showPreview();
    }
});

function showPreview() {
    const file = imgInput.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => { preview.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(file);
    }
}

function addIngredient() {
    const c = document.getElementById('ingredients-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2 ingredient-row';
    div.innerHTML = `<input type="text" name="ingredients[]" placeholder="e.g. 1 tsp salt" class="form-input flex-1">
        <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error transition-colors px-2">
            <span class="material-symbols-outlined text-[20px]">remove_circle</span>
        </button>`;
    c.appendChild(div);
}

function addStep() {
    const c = document.getElementById('steps-container');
    const num = c.querySelectorAll('.step-row').length + 1;
    const div = document.createElement('div');
    div.className = 'flex gap-3 step-row';
    div.innerHTML = `<span class="flex-shrink-0 w-7 h-7 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center font-label-sm text-label-sm mt-3 step-num">${num}</span>
        <textarea name="instructions[]" rows="2" placeholder="Describe this step..." class="form-input flex-1 resize-none"></textarea>
        <button type="button" onclick="removeRow(this)" class="text-on-surface-variant hover:text-error transition-colors px-1">
            <span class="material-symbols-outlined text-[20px]">remove_circle</span>
        </button>`;
    c.appendChild(div);
}

function removeRow(btn) {
    btn.closest('[class*="-row"]').remove();
    // Re-number steps
    document.querySelectorAll('.step-num').forEach((el, i) => el.textContent = i + 1);
}
</script>
</x-layouts.app>
