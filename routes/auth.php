<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes (not logged in) ──────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Rate-limit login: 5 attempts per minute per IP to prevent brute force
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // Rate-limit password reset requests: 5 per minute per IP
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email')
        ->middleware('throttle:5,1');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// ─── Authenticated Routes ───────────────────────────────────────────────────

Route::middleware('auth')->group(function () {

    // ── OTP Email Verification ──────────────────────────────────────
    // This is now the primary verification flow (6-digit code)

    // Show the OTP input page (replaces default "check inbox" page)
    Route::get('verify-email', [OtpVerificationController::class, 'show'])
        ->name('verification.notice');

    // Submit OTP code → verify email
    Route::post('verify-email/otp', [OtpVerificationController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('verification.otp.verify');

    // ── Signed Link Verification (backup — clicking link in email) ──
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Resend verification email (generates new OTP)
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // ── Password & Session ──────────────────────────────────────────
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

// ─── Signed Routes (no auth required — cancel registration from email) ────

// "Not me?" button in verification email — deletes unverified account
// Uses Laravel signed URLs so the link can't be forged or tampered with
Route::get('register/cancel/{user}', [OtpVerificationController::class, 'cancelRegistration'])
    ->middleware('signed')
    ->name('registration.cancel');
