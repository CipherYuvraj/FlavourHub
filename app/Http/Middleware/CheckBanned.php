<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckBanned Middleware
 *
 * Runs on all authenticated routes to prevent banned users from accessing the platform.
 * If a logged-in user is banned, they are logged out and redirected to login
 * with a clear error message.
 *
 * Applied globally to the 'web' middleware group via bootstrap/app.php.
 */
class CheckBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only check authenticated users
        if (Auth::check() && Auth::user()->is_banned) {
            // Log them out immediately
            Auth::logout();

            // Invalidate and regenerate session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your account has been suspended. Please contact support if you believe this is an error.');
        }

        return $next($request);
    }
}
