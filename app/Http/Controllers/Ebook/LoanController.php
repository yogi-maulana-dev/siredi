<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookLoan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /** Daftar peminjaman aktif user */
    public function index()
    {
        $loans = EbookLoan::with(['ebook.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('ebooks.loans', compact('loans'));
    }

    /** Pinjam e-book */
    public function borrow(Ebook $ebook)
    {
        abort_unless(auth()->check(), 401);

        // Cek sudah ada pinjaman aktif
        $existing = EbookLoan::where('user_id', auth()->id())
            ->where('ebook_id', $ebook->id)
            ->where('status', 'active')
            ->where('due_date', '>=', now())
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam e-book ini.');
        }

        $loan = EbookLoan::create([
            'user_id'     => auth()->id(),
            'ebook_id'    => $ebook->id,
            'borrowed_at' => now(),
            'due_date'    => now()->addDays($ebook->loan_duration_days),
            'status'      => 'active',
            'approved_by' => null,
        ]);

        $ebook->increment('loan_count');
        ActivityLog::record('borrow', "Pinjam e-book: {$ebook->title}", $loan);

        return redirect()->route('ebooks.reader', $ebook->slug)
            ->with('success', "Berhasil meminjam \"{$ebook->title}\". Tersedia hingga {$loan->due_date->format('d M Y')}.");
    }

    /** Kembalikan e-book */
    public function returnLoan(EbookLoan $loan)
    {
        abort_unless($loan->user_id === auth()->id(), 403);

        $loan->markReturned();
        ActivityLog::record('return', "Kembalikan e-book: {$loan->ebook->title}", $loan);

        return back()->with('success', 'E-book berhasil dikembalikan.');
    }
}
