<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Document;
use App\Models\Ebook;
use App\Models\EbookLoan;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stat Cards ──────────────────────────────────────────
        $stats = [
            'total_users'      => User::count(),
            'total_documents'  => Document::count(),
            'total_ebooks'     => Ebook::count(),
            'total_loans'      => EbookLoan::count(),
            'pending_approval' => Document::where('status', 'submitted')->count(),
            'active_loans'     => EbookLoan::where('status', 'active')->count(),
            'overdue_loans'    => EbookLoan::where('status', 'active')
                                    ->where('due_date', '<', now())->count(),
            'new_users_month'  => User::where('created_at', '>=', now()->startOfMonth())->count(),
            'total_views'      => Document::sum('view_count') + Ebook::sum('view_count'),
            'total_downloads'  => Document::sum('download_count') + Ebook::sum('download_count'),
        ];

        // ── Documents per type ──────────────────────────────────
        $docByType = Document::select('doc_type', DB::raw('count(*) as total'))
            ->whereNotNull('doc_type')
            ->groupBy('doc_type')
            ->pluck('total', 'doc_type');

        // ── Monthly documents last 6 months ────────────────────
        $monthlyDocs = collect();
        $monthlyLoans = collect();
        $chartLabels  = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartLabels[]   = $m->format('M Y');
            $monthlyDocs[]   = Document::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count();
            $monthlyLoans[]  = EbookLoan::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count();
        }

        // ── Activity last 7 days ────────────────────────────────
        $last7Days    = [];
        $activityData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i);
            $last7Days[]    = $d->format('M d');
            $activityData[] = ActivityLog::whereDate('created_at', $d)->count();
        }

        // ── Recent activities ───────────────────────────────────
        $recentActivities = ActivityLog::with('user')->latest()->take(10)->get();

        // ── Popular ebooks ──────────────────────────────────────
        $popularEbooks = Ebook::with('category')->active()->orderByDesc('loan_count')->take(5)->get();

        // ── Pending documents ───────────────────────────────────
        $pendingDocs = Document::with(['user','category'])->where('status', 'submitted')->latest()->take(5)->get();

        // ── Users by role ───────────────────────────────────────
        $usersByRole = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')->pluck('total', 'role');

        // ── Recent users ────────────────────────────────────────
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats','docByType','chartLabels','monthlyDocs','monthlyLoans',
            'last7Days','activityData',
            'recentActivities','popularEbooks','pendingDocs',
            'usersByRole','recentUsers'
        ));
    }
}
