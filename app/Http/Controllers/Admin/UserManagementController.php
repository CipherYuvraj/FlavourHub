<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * UserManagementController
 *
 * Admin-only controller for managing platform users.
 * - List all users with their stats
 * - Toggle ban/unban status
 * - Delete users and all their content
 */
class UserManagementController extends Controller
{
    /**
     * Display a paginated list of all users with their stats.
     */
    public function index(Request $request)
    {
        $query = User::withCount(['recipes', 'reviews']);

        // Search by name or email
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($role = $request->role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Toggle a user's ban status.
     * Admins cannot ban other admins for safety.
     */
    public function toggleBan(User $user)
    {
        // Prevent banning admin accounts
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot ban an admin account.');
        }

        $user->update(['is_banned' => !$user->is_banned]);

        $action = $user->is_banned ? 'banned' : 'unbanned';
        return back()->with('success', "User {$user->name} has been {$action}.");
    }

    /**
     * Delete a user and all their associated content.
     * Admins cannot delete other admin accounts.
     */
    public function destroy(User $user)
    {
        // Prevent deleting admin accounts
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete an admin account.');
        }

        // Laravel cascades deletes via DB foreign key constraints
        // Recipes, reviews, favorites are deleted automatically
        $userName = $user->name;
        $user->delete();

        return back()->with('success', "User \"{$userName}\" and all their content has been deleted.");
    }
}
