<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with(['user','category'])
            ->where('status', 'submitted')
            ->latest();

        if ($s = $request->search) {
            $query->where(fn($q) => $q->where('title','ilike',"%$s%")->orWhere('authors','ilike',"%$s%"));
        }
        if ($request->doc_type) {
            $query->where('doc_type', $request->doc_type);
        }

        $documents = $query->paginate(15)->withQueryString();

        return view('admin.approvals.index', compact('documents'));
    }

    public function show(Document $document)
    {
        return view('admin.approvals.show', compact('document'));
    }

    public function approve(Request $request, Document $document)
    {
        $request->validate(['notes' => 'nullable|string|max:500']);

        $document->update([
            'status'      => 'published',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'published_at'=> now(),
        ]);

        ActivityLog::record('approve', "Approve dokumen: {$document->title}", $document, [
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.approvals.index')->with('success', "Dokumen \"{$document->title}\" berhasil dipublish.");
    }

    public function reject(Request $request, Document $document)
    {
        $request->validate(['rejection_reason' => 'required|string|max:1000']);

        $document->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        ActivityLog::record('reject', "Tolak dokumen: {$document->title}", $document, [
            'reason' => $request->rejection_reason,
        ]);

        return redirect()->route('admin.approvals.index')->with('success', "Dokumen \"{$document->title}\" ditolak.");
    }

    public function bulkApprove(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:documents,id'])['ids'];

        Document::whereIn('id', $ids)->where('status', 'submitted')->update([
            'status'      => 'published',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'published_at'=> now(),
        ]);

        return back()->with('success', count($ids) . ' dokumen berhasil diapprove.');
    }
}
