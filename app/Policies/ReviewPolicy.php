<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

/**
 * ReviewPolicy
 *
 * Controls who can update or delete reviews.
 * - Admins can manage ALL reviews (via Gate::before in AppServiceProvider)
 * - Regular users can only manage their OWN reviews
 */
class ReviewPolicy
{
    /**
     * Admins bypass all policy checks (handled by Gate::before).
     * This method handles regular user authorization.
     */
    public function update(User $user, Review $review): bool
    {
        return $user->id === $review->user_id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->id === $review->user_id;
    }
}
