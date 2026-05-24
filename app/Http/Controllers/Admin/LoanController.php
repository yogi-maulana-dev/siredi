<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EbookLoan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = EbookLoan::with(['user','ebook'])->latest();

        if ($s = $request->search) {
            $query->whereHas('user', fn($q) => $q->where('name','ilike',"%$s%"))
                  ->orWhereHas('ebook', fn($q) => $q->where('title','ilike',"%$s%"));
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Auto-mark overdue
        EbookLoan::where('status','active')->where('due_date','<',now())->update(['status'=>'overdue']);

        $loans = $query->paginate(20)->withQueryString();

        $stats = [
            'active'   => EbookLoan::where('status','active')->count(),
            'overdue'  => EbookLoan::where('status','overdue')->count(),
            'returned' => EbookLoan::where('status','returned')->count(),
        ];

        return view('admin.loans.index', compact('loans','stats'));
    }

    public function returnLoan(EbookLoan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('error', 'Pinjaman sudah dikembalikan.');
        }
        $loan->update(['status' => 'returned', 'returned_at' => now()]);
        ActivityLog::record('return', "Kembalikan e-book: {$loan->ebook->title}", $loan);
        return back()->with('success', 'Pinjaman berhasil ditandai dikembalikan.');
    }

    public function extendLoan(Request $request, EbookLoan $loan)
    {
        $request->validate(['days' => 'required|integer|min:1|max:30']);
        $loan->update(['due_date' => $loan->due_date->addDays($request->days)]);
        return back()->with('success', 'Batas waktu pinjam diperpanjang.');
    }
}
