<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Key RBAC logic:
     * Gate::before() runs BEFORE any policy check.
     * If the user is an admin, it returns true immediately,
     * bypassing all ownership checks in RecipePolicy/ReviewPolicy.
     *
     * This means admins can edit/delete ANY recipe or review
     * without any additional code in the policies.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            if ($user->isAdmin()) {
                return true; // Admin bypasses all policy checks
            }
        });
    }
}
