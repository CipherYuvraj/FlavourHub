<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Toggle favorite on/off for a recipe.
     */
    public function store(Recipe $recipe)
    {
        $user = auth()->user();
        $isFavorited = $user->favorites()->where('recipe_id', $recipe->id)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($recipe->id);
            $message = 'Recipe removed from favorites.';
        } else {
            $user->favorites()->attach($recipe->id);
            $message = 'Recipe saved to favorites! ❤️';
        }

        return back()->with('success', $message);
    }

    /**
     * Show all saved recipes for the authenticated user.
     */
    public function index()
    {
        $favorites = auth()->user()
            ->favorites()
            ->with('user')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('dashboard.favorites', compact('favorites'));
    }
}
