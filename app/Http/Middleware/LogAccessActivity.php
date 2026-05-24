<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AccessLog;

class LogAccessActivity
{
    /**
     * Log semua aktivitas akses untuk audit trail dan security monitoring.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Hanya log untuk route tertentu (API & protected routes)
        if ($this->shouldLog($request)) {
            try {
                AccessLog::create([
                    'user_id' => Auth::id(),
                    'ip_address' => $request->ip(),
                    'user_agent' => substr($request->userAgent() ?? '', 0, 255),
                    'action' => $this->getAction($request),
                    'endpoint' => $request->path(),
                ]);
            } catch (\Exception $e) {
                // Fail silently untuk tidak mengganggu aplikasi
                Log::error('Access logging failed: ' . $e->getMessage());
            }
        }

        return $response;
    }

    /**
     * Tentukan apakah request harus di-log.
     */
    protected function shouldLog(Request $request): bool
    {
        // Log untuk admin routes dan downloads
        $logPaths = [
            'admin/*',
            'api/*',
            'document/*/download',
        ];

        foreach ($logPaths as $path) {
            if ($request->is($path)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tentukan tipe action dari request.
     */
    protected function getAction(Request $request): string
    {
        if ($request->is('*/download')) {
            return 'download';
        }

        return match ($request->method()) {
            'GET' => 'view',
            default => 'unknown',
        };
    }
}
