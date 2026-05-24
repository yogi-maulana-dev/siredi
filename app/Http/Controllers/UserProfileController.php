<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    /**
     * Show user profile page.
     */
    public function show()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($validated);

        return redirect()->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show avatar upload form.
     */
    public function uploadAvatar()
    {
        $user = Auth::user();
        return view('users.upload-avatar', compact('user'));
    }

    /**
     * Store avatar.
     */
    public function storeAvatar(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->file('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar_path && \Storage::exists($user->avatar_path)) {
                \Storage::delete($user->avatar_path);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar_path' => $path]);
        }

        return redirect()->route('profile.show')
            ->with('success', 'Avatar berhasil diperbarui.');
    }

    /**
     * Show user activities.
     */
    public function activities()
    {
        $user = Auth::user();
        $activities = $user->accessLogs()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('users.activities', compact('user', 'activities'));
    }
}
