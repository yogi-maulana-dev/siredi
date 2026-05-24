<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * Admin User Management Controller
 */
class UserController extends Controller
{
    /**
     * Tampilkan daftar users
     */
    public function index()
    {
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Update user role
     */
    public function updateRole(Request $request, User $user)
    {
        // Prevent admin dari downgrade diri sendiri
        if ($user->id === Auth::id() && $request->input('role') !== 'admin') {
            return back()->with('error', 'Cannot downgrade your own role');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,lecturer,visitor',
        ]);

        // Update role
        $user->syncRoles([$validated['role']]);
        $user->update(['role' => $validated['role']]);

        return back()->with('success', "User role updated to {$validated['role']}");
    }

    /**
     * Deactivate user account
     */
    public function deactivate(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot deactivate your own account');
        }

        $user->update(['is_active' => false]);

        return back()->with('success', 'User account deactivated');
    }

    /**
     * Activate user account
     */
    public function activate(User $user)
    {
        $user->update(['is_active' => true]);

        return back()->with('success', 'User account activated');
    }
}
