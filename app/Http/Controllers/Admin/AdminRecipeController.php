<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * AdminRecipeController
 *
 * Admin-only controller for managing all recipes across the platform.
 * Admins can delete any recipe regardless of ownership.
 */
class AdminRecipeController extends Controller
{
    /**
     * Display all recipes with search, filter, and pagination.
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
                  ->orWhere('cuisine_type', 'like', "%{$search}%");
            });
        }

        // Filter by cuisine
        if ($cuisine = $request->cuisine) {
            $query->where('cuisine_type', $cuisine);
        }

        $recipes = $query->latest()->paginate(20)->withQueryString();

        $cuisines = ['Italian', 'Mexican', 'Asian', 'Mediterranean', 'American', 'Indian', 'French', 'Japanese', 'Thai', 'Greek'];

        return view('admin.recipes.index', compact('recipes', 'cuisines'));
    }

    /**
     * Delete any recipe (admin has no ownership restriction).
     * Also removes the associated image from storage.
     */
    public function destroy(Recipe $recipe)
    {
        // Delete uploaded image if it exists locally
        if ($recipe->image && !str_starts_with($recipe->image, 'http')) {
            Storage::disk('public')->delete($recipe->image);
        }

        $title = $recipe->title;
        $recipe->delete();

        return back()->with('success', "Recipe \"{$title}\" has been deleted.");
    }
}
