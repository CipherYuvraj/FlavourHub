<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Recipe $recipe)
    {
        // Check if user already reviewed
        $existing = Review::where('user_id', auth()->id())
            ->where('recipe_id', $recipe->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this recipe.');
        }

        Review::create([
            'user_id'   => auth()->id(),
            'recipe_id' => $recipe->id,
            'rating'    => $request->rating,
            'comment'   => $request->comment,
        ]);

        return back()->with('success', 'Review submitted! Thank you. ⭐');
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($request->only('rating', 'comment'));

        return back()->with('success', 'Review updated!');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
