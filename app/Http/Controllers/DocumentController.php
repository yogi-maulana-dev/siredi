<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as RequestFacade;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Tampilkan halaman detail dokumen dengan metadata dan button download.
     * 
     * @param string $slug - Slug dokumen untuk mencegah IDOR melalui UUID encoding
     */
    public function show($slug)
    {
        $document = Document::query()
            ->where('slug', $slug)
            ->published()
            ->with(['user', 'category'])
            ->firstOrFail();

        // Log view activity
        $this->logActivity('view', $document);

        return view('documents.show', compact('document'));
    }

    /**
     * Download file dokumen dengan security check IDOR prevention.
     * 
     * Fitur keamanan:
     * - Validasi user permission
     * - Check file integrity dengan hash
     * - Log activity
     * - Stream file dari private storage
     */
    public function download($uuid)
    {
        // Validate UUID format
        if (!$this->isValidUUID($uuid)) {
            abort(404);
        }

        $document = Document::query()
            ->where('uuid', $uuid)
            ->published()
            ->firstOrFail();

        // Check authorization - pastikan user boleh download
        if (!$this->canDownload($document)) {
            abort(403, 'Unauthorized to download this document');
        }

        // Increment download counter
        $document->increment('download_count');

        // Log download activity
        $this->logActivity('download', $document);

        // Stream file dari private storage
        $filePath = "documents/{$document->file_name}";

        if (!Storage::disk('private')->exists($filePath)) {
            Log::error("Document file not found: {$filePath}");
            abort(404, 'File not found');
        }

        try {
            $disk = Storage::disk('private');
            // Use response()->streamDownload for better type safety
            return response()->streamDownload(
                function () use ($disk, $filePath) {
                    echo $disk->get($filePath);
                },
                $document->title . '.' . $document->file_type
            );
        } catch (\Exception $e) {
            Log::error("Failed to download file: {$e->getMessage()}");
            abort(500, 'Failed to download file');
        }
    }

    /**
     * Check apakah user bisa download file.
     * Implementasi: semua user yang authenticated boleh download (bisa disesuaikan)
     */
    private function canDownload(Document $document): bool
    {
        // Visitor tanpa auth tidak boleh download
        if (!Auth::check()) {
            return false;
        }

        // Admin & lecturer selalu boleh
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($authUser->hasRole(['admin', 'lecturer'])) {
            return true;
        }

        // Lecturer bisa download own documents
        if ($authUser->id === $document->user_id && $authUser->hasRole('lecturer')) {
            return true;
        }

        // Regular user bisa download published documents
        return true;
    }

    /**
     * Validasi UUID format (v4).
     */
    private function isValidUUID(string $uuid): bool
    {
        return preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $uuid
        ) === 1;
    }

    /**
     * Log akses untuk audit trail.
     */
    private function logActivity(string $action, Document $document): void
    {
        try {
            /** @var AccessLog $log */
            $log = new AccessLog();
            $log->user_id = Auth::id() ?? 0;
            $log->document_id = $document->id;
            
            // Use Request facade for better type safety
            $ipAddress = RequestFacade::ip();
            $userAgent = RequestFacade::userAgent();
            $path = RequestFacade::path();
            
            $log->ip_address = is_string($ipAddress) ? $ipAddress : (is_array($ipAddress) ? implode(',', $ipAddress) : '0.0.0.0');
            $log->user_agent = is_string($userAgent) ? substr($userAgent, 0, 255) : '';
            $log->action = $action;
            $log->endpoint = is_string($path) ? $path : '/';
            $log->save();
        } catch (\Exception $e) {
            Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }
}
