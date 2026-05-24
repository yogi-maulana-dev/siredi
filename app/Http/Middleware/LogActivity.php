<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * LOG ACTIVITY MIDDLEWARE
 *
 * Catat aktivitas otomatis: login, logout, dan akses route penting.
 * Untuk audit log & forensik keamanan.
 */
class LogActivity
{
    /** Route names yang akan dicatat */
    private array $loggedRoutes = [
        'login', 'logout',
        'documents.show', 'documents.download',
        'ebooks.show', 'ebooks.borrow', 'ebooks.return', 'ebooks.reader',
        'admin.dashboard', 'admin.users.index',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $routeName = $request->route()?->getName();

        if ($routeName && $this->shouldLog($routeName) && $response->getStatusCode() < 400) {
            $action = $this->actionFromRoute($routeName);

            try {
                ActivityLog::create([
                    'user_id'     => auth()->id(),
                    'action'      => $action,
                    'description' => $this->descFromRoute($routeName, $request),
                    'ip_address'  => $request->ip(),
                    'user_agent'  => $request->userAgent(),
                    'properties'  => [
                        'route'  => $routeName,
                        'method' => $request->method(),
                        'params' => $request->route()?->parameters() ?? [],
                    ],
                ]);
            } catch (\Throwable $e) {
                // Silent fail biar tidak ganggu request user
                \Log::warning('ActivityLog failed: ' . $e->getMessage());
            }
        }

        return $response;
    }

    private function shouldLog(string $routeName): bool
    {
        foreach ($this->loggedRoutes as $pattern) {
            if (str_starts_with($routeName, $pattern)) return true;
        }
        return false;
    }

    private function actionFromRoute(string $route): string
    {
        return match(true) {
            str_contains($route, 'login')    => 'login',
            str_contains($route, 'logout')   => 'logout',
            str_contains($route, 'download') => 'download',
            str_contains($route, 'borrow')   => 'borrow',
            str_contains($route, 'return')   => 'return',
            str_contains($route, 'reader')   => 'read',
            str_contains($route, 'show')     => 'view',
            default                          => 'access',
        };
    }

    private function descFromRoute(string $route, Request $request): string
    {
        $action = $this->actionFromRoute($route);
        $target = collect($request->route()?->parameters() ?? [])->first();
        $name   = is_object($target) ? ($target->title ?? $target->name ?? $target->slug ?? '') : ($target ?? '');
        return ucfirst($action) . ($name ? ": {$name}" : '');
    }
}
