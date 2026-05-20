<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;

/**
 * AdminController
 *
 * Handles the admin dashboard overview page.
 * Shows platform-wide statistics and recent activity.
 */
class AdminController extends Controller
{
    public function index()
    {
        // Platform-wide statistics
        $totalUsers   = User::count();
        $totalRecipes = Recipe::count();
        $totalReviews = Review::count();
        $adminCount   = User::where('role', 'admin')->count();
        $bannedCount  = User::where('is_banned', true)->count();
        $verifiedCount = User::whereNotNull('email_verified_at')->count();

        // Recent users (last 8)
        $recentUsers = User::latest()->take(8)->get();

        // Recent recipes (last 6)
        $recentRecipes = Recipe::with('user')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalRecipes',
            'totalReviews',
            'adminCount',
            'bannedCount',
            'verifiedCount',
            'recentUsers',
            'recentRecipes'
        ));
    }
}
