<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentStoreRequest;
use App\Models\Document;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read User $user
 */
class DocumentController extends Controller
{
    /**
     * Authorize: hanya admin dan lecturer yang bisa upload
     * Note: Middleware applied via routes/web.php using role:admin,lecturer
     */
    public function __construct()
    {
        //
    }

    /**
     * Tampilkan dashboard dengan list documents yang diupload user.
     */
    public function index()
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($authUser->hasRole('admin')) {
            // Admin bisa lihat semua documents
            $documents = Document::with('category')
                ->latest()
                ->paginate(15);
        } else {
            // Lecturer hanya bisa lihat documents yang mereka upload
            $userId = $authUser->id ?? Auth::id();
            $documents = Document::where('user_id', $userId)
                ->with('category')
                ->latest()
                ->paginate(15);
        }

        return view('admin.documents.index', compact('documents'));
    }

    /**
     * Form untuk upload/create dokumen baru.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.documents.create', compact('categories'));
    }

    /**
     * Store document dengan validasi ketat pada file upload.
     * 
     * Security checks:
     * - File type validation (MIME type check)
     * - File size limit
     * - Virus/malware scan (optional: dapat ditambahkan dengan ClamAV)
     * - Rename file dengan UUID untuk mencegah path traversal
     * - Simpan di private storage bukan public
     */
    public function store(DocumentStoreRequest $request)
    {
        try {
            $validated = $request->validated();

            // Handle file upload dengan security checks
            $file = $request->file('file');
            
            // Generate UUID untuk nama file
            $uuid = Str::uuid();
            $fileName = $uuid . '.' . $file->getClientOriginalExtension();
            
            // Calculate file hash untuk integrity check
            $fileHash = hash('sha256', file_get_contents($file->getRealPath()));

            // Simpan file ke private storage (bukan public!)
            $filePath = $file->storeAs(
                'documents',
                $fileName,
                'private'
            );

            if (!$filePath) {
                throw new \Exception('Failed to store file');
            }

            // Buat record document di database
            $document = Document::create([
                'uuid' => $uuid,
                'user_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title'] . '-' . Str::random(5)),
                'abstract' => $validated['abstract'] ?? null,
                'authors' => $validated['authors'] ?? null,
                'keywords' => $validated['keywords'] ?? null,
                'publication_year' => $validated['publication_year'] ?? null,
                'file_name' => $fileName,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'file_hash' => $fileHash,
                'status' => 'draft',
            ]);

            // Publish immediately jika user adalah admin
            /** @var User $authUser */
            $authUser = Auth::user();
            if ($authUser->hasRole('admin')) {
                $document->update([
                    'status' => 'published',
                    'published_at' => now(),
                ]);
            }

            return redirect()
                ->route('admin.documents.show', $document)
                ->with('success', 'Document uploaded successfully. ' . 
                    ($authUser->hasRole('lecturer') ? 'Waiting for admin approval.' : 'Published!'));

        } catch (\Exception $e) {
            Log::error('Document upload failed: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Failed to upload document. Please try again.');
        }
    }

    /**
     * Tampilkan detail dokumen.
     */
    public function show(Document $document)
    {
        // Authorization: owner atau admin bisa lihat
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($document->user_id !== $authUser->id && !$authUser->hasRole('admin')) {
            abort(403, 'Unauthorized to view this document');
        }

        return view('admin.documents.show', compact('document'));
    }

    /**
     * Tampilkan form edit dokumen.
     */
    public function edit(Document $document)
    {
        // Authorization: owner atau admin bisa edit
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($document->user_id !== $authUser->id && !$authUser->hasRole('admin')) {
            abort(403, 'Unauthorized to edit this document');
        }

        $categories = Category::all();
        return view('admin.documents.edit', compact('document', 'categories'));
    }

    /**
     * Update document metadata.
     */
    public function update(Request $request, Document $document)
    {
        // Authorization: user bisa edit own documents, admin bisa edit semua
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($document->user_id !== $authUser->id && !$authUser->hasRole('admin')) {
            abort(403);
        }

        // If only updating status (from publish button), allow partial update
        if ($request->has('status') && !$request->has('title')) {
            if (!$authUser->hasRole('admin')) {
                abort(403, 'Only admin can change document status');
            }
            
            $document->update([
                'status' => $request->input('status'),
                'published_at' => $request->input('status') === 'published' ? now() : null,
            ]);
            
            return back()->with('success', 'Document published successfully');
        }

        // Full validation for metadata updates
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'nullable|string',
            'authors' => 'nullable|string',
            'keywords' => 'nullable|string',
            'publication_year' => 'nullable|integer|min:1900|max:' . now()->year,
            'category_id' => 'required|exists:categories,id',
            'status' => $authUser->hasRole('admin') ? 'nullable|in:draft,published,archived' : null,
        ]);

        $document->update($validated);

        return back()->with('success', 'Document updated successfully');
    }

    /**
     * Delete document (soft delete).
     */
    public function destroy(Document $document)
    {
        // Authorization
        /** @var User $authUser */
        $authUser = Auth::user();
        if ($document->user_id !== $authUser->id && !$authUser->hasRole('admin')) {
            abort(403);
        }

        $document->delete();

        return back()->with('success', 'Document deleted successfully');
    }
}
