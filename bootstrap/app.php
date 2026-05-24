<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add security middleware globally
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(\App\Http\Middleware\XSSProtection::class);
        $middleware->append(\App\Http\Middleware\LogAccessActivity::class);
        $middleware->append(\App\Http\Middleware\LogActivity::class);

        // Rate limiting middleware
        $middleware->throttleApi('60,1');

        // Route middleware aliases for role-based access
        // These allow Route::middleware('role:admin,lecturer') syntax
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleCheck::class,
            'permission' => \App\Http\Middleware\PermissionCheck::class,
            'enhanced-security' => \App\Http\Middleware\EnhancedSecurityHeaders::class,
        ]);
        
        // Append enhanced security headers to all responses
        $middleware->append(\App\Http\Middleware\EnhancedSecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Suppress PHP 8.5+ deprecation warnings untuk PDO::MYSQL_ATTR_SSL_CA
        // Warning ini akan dihilangkan saat Laravel update mendukung PHP 8.5 fully
        if (PHP_VERSION_ID >= 80500) {
            error_reporting(error_reporting() & ~E_DEPRECATED);
        }

        // Custom exception handling untuk production safety
        $exceptions->render(function (Throwable $e) {
            // Jangan tampilkan stack trace di production
            if (!app()->isLocal()) {
                // Log error untuk debugging internal
                Log::error('Exception occurred', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]);

                // Return generic error response
                return response()->view('errors.500', [], 500);
            }

            // Di development, tampilkan error details
            return null;
        });

        // Report exceptions ke monitoring service (jika dikonfigurasi)
        $exceptions->report(function (Throwable $e) {
            // Bisa ditambahkan Sentry atau monitoring lainnya
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        });
    })->create();
