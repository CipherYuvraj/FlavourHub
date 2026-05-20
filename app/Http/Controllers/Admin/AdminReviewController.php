<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

/**
 * AdminReviewController
 *
 * Admin-only controller for managing all reviews across the platform.
 * Admins can delete any review regardless of who wrote it.
 */
class AdminReviewController extends Controller
{
    /**
     * Display all reviews with search and pagination.
     */
    public function index(Request $request)
    {
        $query = Review::with(['user', 'recipe']);

        // Search by user name, recipe title, or comment
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('recipe', fn($r) => $r->where('title', 'like', "%{$search}%"))
                  ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        // Filter by star rating
        if ($rating = $request->rating) {
            $query->where('rating', $rating);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Delete any review (admin has no ownership restriction).
     */
    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review has been deleted successfully.');
    }
}
