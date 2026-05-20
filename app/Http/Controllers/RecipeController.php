<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    /**
     * List recipes with search, filter, and sort.
     */
    public function index(Request $request)
    {
        $query = Recipe::with('user')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        // Search by title or cuisine
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('cuisine_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by cuisine
        if ($cuisine = $request->cuisine) {
            $query->where('cuisine_type', $cuisine);
        }

        // Filter by difficulty
        if ($difficulty = $request->difficulty) {
            $query->where('difficulty', $difficulty);
        }

        // Sort
        match ($request->sort) {
            'rating'  => $query->orderByDesc('reviews_avg_rating'),
            'time'    => $query->orderBy('cooking_time'),
            'oldest'  => $query->orderBy('created_at'),
            default   => $query->orderByDesc('created_at'),
        };

        $recipes = $query->paginate(9)->withQueryString();

        $cuisines = ['Italian', 'Mexican', 'Asian', 'Mediterranean', 'American', 'Indian', 'French', 'Japanese', 'Thai', 'Greek'];

        return view('recipes.index', compact('recipes', 'cuisines'));
    }

    /**
     * Show a single recipe with reviews and related recipes.
     */
    public function show(Recipe $recipe)
    {
        $recipe->load(['user', 'reviews.user']);
        $recipe->loadCount('reviews');
        $recipe->loadAvg('reviews', 'rating');

        // Check if current user has favorited
        $isFavorited = auth()->check()
            ? auth()->user()->favorites()->where('recipe_id', $recipe->id)->exists()
            : false;

        // Check if current user already reviewed
        $userReview = auth()->check()
            ? $recipe->reviews->firstWhere('user_id', auth()->id())
            : null;

        // Related recipes (same cuisine, not this one)
        $related = Recipe::where('cuisine_type', $recipe->cuisine_type)
            ->where('id', '!=', $recipe->id)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->limit(3)
            ->get();

        return view('recipes.show', compact('recipe', 'isFavorited', 'userReview', 'related'));
    }

    public function create()
    {
        $cuisines = ['Italian', 'Mexican', 'Asian', 'Mediterranean', 'American', 'Indian', 'French', 'Japanese', 'Thai', 'Greek', 'International'];
        return view('recipes.create', compact('cuisines'));
    }

    public function store(StoreRecipeRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('recipes', 'public');
        }

        // Filter out empty ingredients/instructions
        $data['ingredients'] = array_filter($data['ingredients'], fn($i) => trim($i) !== '');
        $data['instructions'] = array_filter($data['instructions'], fn($i) => trim($i) !== '');

        $recipe = Recipe::create($data);

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Recipe published successfully! 🎉');
    }

    public function edit(Recipe $recipe)
    {
        $this->authorize('update', $recipe);
        $cuisines = ['Italian', 'Mexican', 'Asian', 'Mediterranean', 'American', 'Indian', 'French', 'Japanese', 'Thai', 'Greek', 'International'];
        return view('recipes.edit', compact('recipe', 'cuisines'));
    }

    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        $data = $request->validated();

        // Handle new image
        if ($request->hasFile('image')) {
            if ($recipe->image) {
                Storage::disk('public')->delete($recipe->image);
            }
            $data['image'] = $request->file('image')->store('recipes', 'public');
        }

        $data['ingredients'] = array_values(array_filter($data['ingredients'], fn($i) => trim($i) !== ''));
        $data['instructions'] = array_values(array_filter($data['instructions'], fn($i) => trim($i) !== ''));

        $recipe->update($data);

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Recipe updated successfully!');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorize('delete', $recipe);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Recipe deleted.');
    }
}
