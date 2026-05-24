<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * @method void middleware(string $middleware)
 */
class AccessLogController extends Controller
{
    /**
     * Hanya admin yang bisa view access logs
     */
    public function __construct()
    {
        /** @var $this */
        $this->middleware('role:admin');
    }

    /**
     * Tampilkan access logs dengan filter
     */
    public function index(Request $request)
    {
        $query = AccessLog::query()
            ->with(['user', 'document'])
            ->latest();

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $logs = $query->paginate(50);

        // Stats
        $stats = [
            'total_logs' => AccessLog::count(),
            'total_downloads' => AccessLog::where('action', 'download')->count(),
            'total_views' => AccessLog::where('action', 'view')->count(),
            'unique_users' => AccessLog::distinct('user_id')->count(),
        ];

        return view('admin.access-logs.index', compact('logs', 'stats'));
    }

    /**
     * Export logs untuk keperluan audit (optional)
     */
    public function export(Request $request)
    {
        // Implementasi: export ke CSV untuk audit
        $query = AccessLog::query()->with(['user', 'document']);

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $logs = $query->get();

        $filename = 'access_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Timestamp', 'User', 'Email', 'IP Address', 'Action', 'Document', 'Endpoint']);

            // Data rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->user->name ?? 'N/A',
                    $log->user->email ?? 'N/A',
                    $log->ip_address,
                    $log->action,
                    $log->document->title ?? 'N/A',
                    $log->endpoint,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
