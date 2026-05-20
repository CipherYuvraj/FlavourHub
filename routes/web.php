<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Recipes (public browse — no login needed)
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

// ─── Authenticated Routes ────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard (User)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/recipes', [DashboardController::class, 'recipes'])->name('dashboard.recipes');
    Route::get('/dashboard/reviews', [DashboardController::class, 'reviews'])->name('dashboard.reviews');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Recipe CRUD
    // 'verified' middleware: user must have verified their email to create/edit recipes
    Route::get('/recipes/create', [RecipeController::class, 'create'])
        ->middleware('verified')
        ->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])
        ->middleware('verified')
        ->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');

    // Reviews — 'verified' required to submit a new review
    Route::post('/recipes/{recipe}/reviews', [ReviewController::class, 'store'])
        ->middleware('verified')
        ->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Favorites
    Route::post('/favorites/{recipe}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
});

// Public recipe show — wildcard LAST so it never swallows named segments above
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

// Breeze auth routes (login, register, forgot-password, etc.)
require __DIR__.'/auth.php';

// Admin routes (auth + admin middleware applied inside admin.php)
require __DIR__.'/admin.php';
