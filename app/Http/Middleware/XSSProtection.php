<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class XSSProtection
{
    /**
     * Sanitasi input untuk mencegah XSS attack.
     * Membersihkan tag HTML berbahaya pada form input.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip untuk binary/file uploads
        if ($request->isMethod('post') && $request->hasFile('file')) {
            return $next($request);
        }

        // Sanitasi semua input kecuali untuk file uploads
        $input = $request->all();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                // Remove script tags dan event handlers
                $value = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i', '', $value);
                $value = preg_replace('/on\w+\s*=\s*["\']?[^"\']*["\']?/i', '', $value);
                
                // Remove potentially dangerous HTML
                $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
