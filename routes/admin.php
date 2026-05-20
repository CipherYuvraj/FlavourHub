<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AdminRecipeController;
use App\Http\Controllers\Admin\AdminReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| All routes here are protected by TWO middleware:
| 1. 'auth'  — user must be logged in
| 2. 'admin' — user must have role='admin'
|
| Any non-admin user hitting these routes will be redirected to /dashboard
|
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::post('/{user}/toggle-ban', [UserManagementController::class, 'toggleBan'])->name('toggle-ban');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    // Recipe Management
    Route::prefix('recipes')->name('recipes.')->group(function () {
        Route::get('/', [AdminRecipeController::class, 'index'])->name('index');
        Route::delete('/{recipe}', [AdminRecipeController::class, 'destroy'])->name('destroy');
    });

    // Review Management
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [AdminReviewController::class, 'index'])->name('index');
        Route::delete('/{review}', [AdminReviewController::class, 'destroy'])->name('destroy');
    });
});
