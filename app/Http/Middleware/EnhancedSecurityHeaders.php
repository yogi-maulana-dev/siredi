<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enhanced Security Headers Middleware
 * Implements comprehensive security headers for defense-in-depth
 */
class EnhancedSecurityHeaders
{
    /**
     * Handle the incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Content Security Policy - Restrict content sources
        $response->header('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' cdn.jsdelivr.net",
            "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net fonts.googleapis.com",
            "font-src 'self' fonts.gstatic.com cdnjs.cloudflare.com",
            "img-src 'self' data: https:",
            "connect-src 'self' https:",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]));

        // Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // Prevent clickjacking
        $response->header('X-Frame-Options', 'DENY');

        // Enable browser XSS protection
        $response->header('X-XSS-Protection', '1; mode=block');

        // Force HTTPS
        $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        // Disable referrer information leakage
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Feature policy / Permissions policy
        $response->header('Permissions-Policy', implode(', ', [
            'geolocation=()',
            'microphone=()',
            'camera=()',
            'payment=()',
        ]));

        // Additional security headers
        $response->header('X-Permitted-Cross-Domain-Policies', 'none');
        $response->header('X-UA-Compatible', 'IE=edge');

        return $response;
    }
}
