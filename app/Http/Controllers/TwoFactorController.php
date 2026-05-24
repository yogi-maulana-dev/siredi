<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * @method void middleware(string $middleware)
 */
class TwoFactorController extends Controller
{
    /**
     * Middleware: auth
     * 
     * @return void
     */
    public function __construct()
    {
        /** @var $this */
        $this->middleware('auth');
    }

    /**
     * Tampilkan halaman verifikasi 2FA
     */
    public function show()
    {
        $user = Auth::user();

        // Check jika user sudah enable 2FA
        if (!$user->two_factor_enabled) {
            return redirect()->route('profile.show')
                ->with('info', 'Two-factor authentication is not enabled for your account');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify 2FA code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = Auth::user();

        // Validasi 2FA code menggunakan TOTP algorithm
        // Implementasi: menggunakan TOTP library seperti Google Authenticator
        
        // Placeholder - seharusnya menggunakan proper TOTP validation
        // Bisa menggunakan package seperti: pragmarx/google2fa

        // Jika valid, lanjutkan session
        // Jika invalid, return error

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Successfully authenticated with 2FA');
    }

    /**
     * Enable 2FA untuk user
     */
    public function enable(Request $request)
    {
        $user = Auth::user();

        // Generate secret key
        // Bisa menggunakan: pragmarx/google2fa
        $secret = 'GENERATED_SECRET_KEY'; // Placeholder

        // Generate QR code URL
        $qrCodeUrl = 'QR_CODE_URL_PLACEHOLDER';

        return view('auth.enable-two-factor', compact('secret', 'qrCodeUrl'));
    }

    /**
     * Confirm 2FA setup
     */
    public function confirmEnable(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
            'secret' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify code against secret
        // Jika valid, update user
        /** @var User $user */
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => encrypt($request->input('secret')),
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Two-factor authentication has been enabled');
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = Auth::user();
        /** @var User $user */
        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
        ]);

        return back()->with('success', 'Two-factor authentication has been disabled');
    }
}
