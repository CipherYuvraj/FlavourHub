<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

/**
 * RecipePolicy
 *
 * Controls who can update or delete recipes.
 * - Admins can manage ALL recipes (via Gate::before in AppServiceProvider)
 * - Regular users can only manage their OWN recipes
 */
class RecipePolicy
{
    /**
     * Admins bypass all policy checks (handled by Gate::before).
     * This method handles regular user authorization.
     */
    public function update(User $user, Recipe $recipe): bool
    {
        return $user->id === $recipe->user_id;
    }

    public function delete(User $user, Recipe $recipe): bool
    {
        return $user->id === $recipe->user_id;
    }
}
