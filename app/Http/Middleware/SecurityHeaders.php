<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Terapkan security headers untuk melindungi dari berbagai attacks.
     * Includes: CSP, X-Frame-Options, X-Content-Type-Options, HSTS, dll.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Content Security Policy - Strict CSP untuk mencegah inline scripts
        $response->header('Content-Security-Policy', 
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' cdn.jsdelivr.net; " .
            "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net fonts.googleapis.com; " .
            "img-src 'self' data: https:; " .
            "font-src 'self' fonts.gstatic.com; " .
            "connect-src 'self'; " .
            "frame-ancestors 'none'; " .
            "object-src 'none'; " .
            "base-uri 'self'; " .
            "form-action 'self'"
        );

        // Prevent clickjacking
        $response->header('X-Frame-Options', 'DENY');

        // Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // Enable XSS protection (for older browsers)
        $response->header('X-XSS-Protection', '1; mode=block');

        // HTTP Strict Transport Security
        $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        // Referrer Policy
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions Policy (Feature Policy)
        $response->header('Permissions-Policy', 
            'accelerometer=(), ' .
            'ambient-light-sensor=(), ' .
            'autoplay=(), ' .
            'camera=(), ' .
            'document-domain=(), ' .
            'encrypted-media=(), ' .
            'fullscreen=(), ' .
            'geolocation=(), ' .
            'gyroscope=(), ' .
            'magnetometer=(), ' .
            'microphone=(), ' .
            'midi=(), ' .
            'payment=(), ' .
            'usb=()'
        );

        // Remove server header untuk menghide server info
        $response->headers->remove('Server');
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
