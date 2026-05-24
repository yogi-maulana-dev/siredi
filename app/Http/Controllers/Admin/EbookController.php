<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Ebook::with(['category','user'])->latest();

        if ($s = $request->search) {
            $query->search($s);
        }
        if ($c = $request->category_id) {
            $query->where('category_id', $c);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $ebooks     = $query->paginate(15)->withQueryString();
        $categories = EbookCategory::active()->orderBy('name')->get();

        return view('admin.ebooks.index', compact('ebooks','categories'));
    }

    public function create()
    {
        $categories = EbookCategory::active()->orderBy('name')->get();
        return view('admin.ebooks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'publisher'         => 'nullable|string|max:255',
            'isbn'              => 'nullable|string|max:30|unique:ebooks,isbn',
            'publication_year'  => 'nullable|integer|min:1900|max:' . date('Y'),
            'language'          => 'nullable|string|max:5',
            'description'       => 'nullable|string',
            'category_id'       => 'required|exists:ebook_categories,id',
            'cover_image'       => 'nullable|image|max:2048',
            'file'              => 'required|file|mimes:pdf,epub|max:51200',
            'total_pages'       => 'nullable|integer|min:1',
            'watermark_enabled' => 'boolean',
            'allow_download'    => 'boolean',
            'require_loan'      => 'boolean',
            'loan_duration_days'=> 'integer|min:1|max:365',
            'is_featured'       => 'boolean',
        ]);

        // Handle file upload
        $file     = $request->file('file');
        $fileName = Str::uuid() . '.' . $file->extension();
        $file->storeAs('ebooks', $fileName, 'local');

        $data['user_id']      = auth()->id();
        $data['file_name']    = $fileName;
        $data['file_type']    = $file->extension();
        $data['file_size']    = $file->getSize();
        $data['file_hash']    = hash_file('sha256', $file->getRealPath());
        $data['uuid']         = (string) Str::uuid();
        $data['slug']         = Str::slug($data['title']) . '-' . Str::random(4);

        // Handle cover image
        if ($request->hasFile('cover_image')) {
            $cover            = $request->file('cover_image');
            $coverName        = Str::uuid() . '.' . $cover->extension();
            $cover->storeAs('ebook-covers', $coverName, 'public');
            $data['cover_image'] = 'ebook-covers/' . $coverName;
        }

        $ebook = Ebook::create($data);
        ActivityLog::record('upload', "Upload e-book: {$ebook->title}", $ebook);

        return redirect()->route('admin.ebooks.index')->with('success', 'E-Book berhasil diunggah.');
    }

    public function edit(Ebook $ebook)
    {
        $categories = EbookCategory::active()->orderBy('name')->get();
        return view('admin.ebooks.edit', compact('ebook','categories'));
    }

    public function update(Request $request, Ebook $ebook)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'publisher'         => 'nullable|string|max:255',
            'isbn'              => 'nullable|string|max:30|unique:ebooks,isbn,' . $ebook->id,
            'publication_year'  => 'nullable|integer|min:1900|max:' . date('Y'),
            'language'          => 'nullable|string|max:5',
            'description'       => 'nullable|string',
            'category_id'       => 'required|exists:ebook_categories,id',
            'cover_image'       => 'nullable|image|max:2048',
            'total_pages'       => 'nullable|integer|min:1',
            'watermark_enabled' => 'boolean',
            'allow_download'    => 'boolean',
            'require_loan'      => 'boolean',
            'loan_duration_days'=> 'integer|min:1|max:365',
            'is_featured'       => 'boolean',
            'is_active'         => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($ebook->cover_image) Storage::disk('public')->delete($ebook->cover_image);
            $cover            = $request->file('cover_image');
            $coverName        = Str::uuid() . '.' . $cover->extension();
            $cover->storeAs('ebook-covers', $coverName, 'public');
            $data['cover_image'] = 'ebook-covers/' . $coverName;
        }

        $ebook->update($data);
        ActivityLog::record('update', "Update e-book: {$ebook->title}", $ebook);

        return redirect()->route('admin.ebooks.index')->with('success', 'E-Book berhasil diperbarui.');
    }

    public function destroy(Ebook $ebook)
    {
        ActivityLog::record('delete', "Hapus e-book: {$ebook->title}", $ebook);
        $ebook->delete();
        return redirect()->route('admin.ebooks.index')->with('success', 'E-Book berhasil dihapus.');
    }

    public function toggleActive(Ebook $ebook)
    {
        $ebook->update(['is_active' => !$ebook->is_active]);
        return back()->with('success', 'Status e-book diperbarui.');
    }
}
