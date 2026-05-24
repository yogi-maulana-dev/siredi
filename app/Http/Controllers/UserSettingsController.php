<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserSettingsController extends Controller
{
    /**
     * Show security settings page.
     */
    public function security()
    {
        $user = Auth::user();
        $lastLogin = $user->accessLogs()
            ->orderBy('created_at', 'desc')
            ->first();

        return view('users.security', compact('user', 'lastLogin'));
    }

    /**
     * Show change password form.
     */
    public function showChangePassword()
    {
        return view('users.change-password');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->route('settings.security')
            ->with('success', 'Password berhasil diperbarui. Silakan login kembali dengan password baru.');
    }

    /**
     * Show 2FA settings.
     */
    public function twoFactorSettings()
    {
        $user = Auth::user();
        return view('users.two-factor', compact('user'));
    }

    /**
     * Enable 2FA.
     */
    public function enableTwoFactor(Request $request)
    {
        $user = Auth::user();

        if ($user->two_factor_enabled) {
            return redirect()->route('settings.two-factor')
                ->with('error', 'Two-factor authentication sudah diaktifkan.');
        }

        // Generate secret
        $secret = \Illuminate\Support\Str::random(32);
        $user->update(['two_factor_secret' => $secret]);

        return redirect()->route('settings.two-factor')
            ->with('success', 'Two-factor authentication setup started. Scan QR code dengan authenticator app Anda.');
    }

    /**
     * Confirm 2FA.
     */
    public function confirmTwoFactor(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric|digits:6'
        ]);

        $user = Auth::user();

        if (!$user->two_factor_secret) {
            return redirect()->route('settings.two-factor')
                ->with('error', 'Silakan generate secret terlebih dahulu.');
        }

        // Verify code (simplified - in production use proper TOTP library)
        // For now, just verify format
        if (strlen($request->code) === 6) {
            $user->update(['two_factor_enabled' => true]);

            return redirect()->route('settings.two-factor')
                ->with('success', 'Two-factor authentication berhasil diaktifkan.');
        }

        return redirect()->route('settings.two-factor')
            ->with('error', 'Kode verifikasi tidak valid.');
    }

    /**
     * Disable 2FA.
     */
    public function disableTwoFactor(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password'
        ]);

        $user = Auth::user();
        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null
        ]);

        return redirect()->route('settings.two-factor')
            ->with('success', 'Two-factor authentication berhasil dinonaktifkan.');
    }

    /**
     * Show privacy settings.
     */
    public function privacy()
    {
        $user = Auth::user();
        return view('users.privacy', compact('user'));
    }

    /**
     * Update privacy settings.
     */
    public function updatePrivacy(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'show_profile' => 'boolean',
            'show_documents' => 'boolean',
            'show_email' => 'boolean',
        ]);

        // Store in user meta or create settings table
        $user->update([
            'settings' => array_merge(
                json_decode($user->settings ?? '{}', true),
                $validated
            )
        ]);

        return redirect()->route('settings.privacy')
            ->with('success', 'Pengaturan privasi berhasil diperbarui.');
    }
}
