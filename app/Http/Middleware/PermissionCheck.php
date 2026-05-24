<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class PermissionCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        // If no user is authenticated, redirect to login
        if (!Auth::check()) {
            return redirect('login');
        }

        /** @var User $user */
        $user = Auth::user();

        // If no permissions are specified, allow all authenticated users
        if (empty($permissions)) {
            return $next($request);
        }

        // Check if user has any of the required permissions
        foreach ($permissions as $permission) {
            // Trim whitespace from permission name
            $permission = trim($permission);
            if ($user->hasPermissionTo($permission)) {
                return $next($request);
            }
        }

        // User does not have required permission
        abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
