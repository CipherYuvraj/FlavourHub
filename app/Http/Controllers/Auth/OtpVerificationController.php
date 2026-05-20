<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * OtpVerificationController
 *
 * Handles the 6-digit OTP verification flow:
 *  - show()               → display the OTP input page
 *  - verify()             → check submitted OTP, mark email verified
 *  - cancelRegistration() → delete an unverified account (signed URL from email)
 */
class OtpVerificationController extends Controller
{
    /**
     * Show the OTP entry page.
     * This replaces the default "check your inbox" verification notice.
     */
    public function show(Request $request)
    {
        // If already verified, redirect to dashboard
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify the submitted OTP code.
     * On success → marks email verified, clears OTP, redirects to dashboard.
     * On failure → back with error.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ], [
            'otp.required' => 'Please enter the 6-digit code.',
            'otp.size'     => 'The code must be exactly 6 digits.',
            'otp.regex'    => 'The code must contain only numbers.',
        ]);

        $user = $request->user();

        // Already verified — nothing to do
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        // Check OTP validity (correct code + not expired)
        if (! $user->isValidOtp($request->otp)) {
            // Show user-friendly error depending on why it failed
            if ($user->email_otp !== $request->otp) {
                return back()->withErrors(['otp' => 'Invalid code. Please check and try again.']);
            }
            return back()->withErrors(['otp' => 'This code has expired. Please request a new one.']);
        }

        // ✅ OTP is correct — mark email as verified
        $user->markEmailAsVerified();

        // Clear OTP so it can't be reused
        $user->clearOtp();

        return redirect()->route('dashboard')
            ->with('success', '🎉 Email verified! Welcome to FlavorHub, ' . $user->name . '!');
    }

    /**
     * Cancel registration — called via signed URL in the email ("Not me?" button).
     * Deletes the unverified user account for security.
     */
    public function cancelRegistration(Request $request, User $user)
    {
        // Only allow cancellation of unverified accounts
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('home')
                ->with('error', 'This account is already verified and cannot be cancelled.');
        }

        $user->delete();

        return redirect()->route('register')
            ->with('success', 'Account registration has been cancelled. Your data has been removed.');
    }
}
