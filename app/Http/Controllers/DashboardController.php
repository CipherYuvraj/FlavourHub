<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Stats
        $totalRecipes   = $user->recipes()->count();
        $totalLikes     = $user->recipes()->sum('likes_count');
        $avgRating      = round($user->recipes()
            ->join('reviews', 'recipes.id', '=', 'reviews.recipe_id')
            ->avg('reviews.rating') ?? 0, 1);
        $totalReviews   = Review::whereIn('recipe_id', $user->recipes()->pluck('id'))->count();
        $favoritesCount = $user->favorites()->count();

        // Recent recipes
        $recentRecipes = $user->recipes()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->limit(5)
            ->get();

        // Recent activity: reviews on user's recipes
        $recentActivity = Review::with(['user', 'recipe'])
            ->whereIn('recipe_id', $user->recipes()->pluck('id'))
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'totalRecipes', 'totalLikes', 'avgRating',
            'totalReviews', 'favoritesCount', 'recentRecipes', 'recentActivity'
        ));
    }

    public function recipes()
    {
        $recipes = auth()->user()->recipes()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->paginate(10);

        return view('dashboard.recipes', compact('recipes'));
    }

    public function reviews()
    {
        $reviews = Review::with('recipe')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('dashboard.reviews', compact('reviews'));
    }
}
