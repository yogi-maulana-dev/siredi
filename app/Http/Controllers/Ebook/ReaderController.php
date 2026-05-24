<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookLoan;
use App\Models\ReadingHistory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReaderController extends Controller
{
    /** PDF Reader page */
    public function show(string $slug)
    {
        $ebook = Ebook::active()->where('slug', $slug)->firstOrFail();
        abort_unless(auth()->check(), 401, 'Login diperlukan untuk membaca e-book.');

        // Cek akses (loan aktif atau tidak require loan)
        if ($ebook->require_loan) {
            $loan = EbookLoan::where('user_id', auth()->id())
                ->where('ebook_id', $ebook->id)
                ->where('status', 'active')
                ->where('due_date', '>=', now())
                ->firstOrFail();
        }

        // Load reading history
        $history = ReadingHistory::where('user_id', auth()->id())
            ->where('ebook_id', $ebook->id)->first();

        ActivityLog::record('read', "Baca e-book: {$ebook->title}", $ebook);

        return view('ebooks.reader', compact('ebook','history'));
    }

    /** Serve PDF secara aman (ganti direct URL ke storage) */
    public function servePdf(string $slug)
    {
        $ebook = Ebook::active()->where('slug', $slug)->firstOrFail();
        abort_unless(auth()->check(), 401);

        if ($ebook->require_loan) {
            $exists = EbookLoan::where('user_id', auth()->id())
                ->where('ebook_id', $ebook->id)
                ->where('status', 'active')
                ->where('due_date', '>=', now())->exists();
            abort_unless($exists, 403, 'Pinjam e-book terlebih dahulu.');
        }

        $path = storage_path('app/ebooks/' . $ebook->file_name);
        abort_unless(file_exists($path), 404);

        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $ebook->slug . '.pdf"',
            'X-Frame-Options'     => 'SAMEORIGIN',
        ]);
    }

    /** Save reading progress */
    public function saveProgress(Request $request, Ebook $ebook)
    {
        abort_unless(auth()->check(), 401);

        $data = $request->validate([
            'page'        => 'required|integer|min:1',
            'total_pages' => 'required|integer|min:1',
        ]);

        ReadingHistory::updateProgress(auth()->id(), $ebook->id, $data['page'], $data['total_pages']);

        return response()->json(['success' => true]);
    }
}
