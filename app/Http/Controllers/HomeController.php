<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Trending: highest likes
        $trending = Recipe::with('user')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('likes_count')
            ->limit(6)
            ->get();

        // Top rated: highest avg rating with at least 1 review
        $topRated = Recipe::with('user')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->limit(8)
            ->get()
            ->filter(fn($r) => $r->reviews_count > 0)
            ->take(4);

        $categories = ['Italian', 'Mexican', 'Asian', 'Mediterranean', 'American', 'Indian', 'French', 'Japanese'];

        return view('pages.home', compact('trending', 'topRated', 'categories'));
    }

    public function about()
    {
        return view('pages.about');
    }
}
