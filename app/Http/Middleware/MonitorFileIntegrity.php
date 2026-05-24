<?php

namespace App\Http\Middleware;

use App\Services\FileIntegrityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * FILE INTEGRITY MONITORING MIDDLEWARE
 * 
 * Mengecek integritas file kritis sebelum request diproses
 * Jika ada perubahan unauthorized, system akan:
 * 1. Log security alert
 * 2. Block request
 * 3. Notify administrator
 */
class MonitorFileIntegrity
{
    public function __construct(protected FileIntegrityService $fileIntegrity)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Jalankan integrity check
        $anomaly = $this->fileIntegrity->checkForSuspiciousActivity();

        // Jika ada anomali, block request
        if ($anomaly !== null) {
            \Illuminate\Support\Facades\Log::alert('File integrity violation - request blocked', [
                'method' => $request->method(),
                'path' => $request->path(),
                'ip' => $request->ip(),
                'modified_files' => $anomaly['modified'] ?? [],
            ]);

            // Return 403 Forbidden
            return response()->json([
                'error' => 'System integrity check failed',
                'message' => 'Critical system files have been modified. Please contact administrator.',
                'severity' => 'CRITICAL',
            ], 403);
        }

        return $next($request);
    }
}
