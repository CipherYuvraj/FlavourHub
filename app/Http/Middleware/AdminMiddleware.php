<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 *
 * Protects admin routes. Only users with role='admin' can pass through.
 * Banned admins are also blocked (edge case safety).
 * Everyone else gets redirected to the user dashboard with an error message.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Must be authenticated first
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user is admin
        if (!$user->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Access denied. You do not have admin privileges.');
        }

        // Optional: block banned admins too
        if ($user->is_banned) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been suspended.');
        }

        return $next($request);
    }
}
