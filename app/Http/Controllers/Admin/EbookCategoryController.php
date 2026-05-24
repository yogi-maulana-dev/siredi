<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EbookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EbookCategoryController extends Controller
{
    public function index()
    {
        $categories = EbookCategory::root()->with('children','ebooks')->orderBy('order')->get();
        return view('admin.ebook-categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = EbookCategory::root()->active()->orderBy('name')->get();
        return view('admin.ebook-categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'parent_id'   => 'nullable|exists:ebook_categories,id',
            'description' => 'nullable|string|max:500',
            'icon'        => 'nullable|string|max:50',
            'color'       => 'nullable|string|max:20',
            'order'       => 'nullable|integer|min:0',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        EbookCategory::create($data);
        return redirect()->route('admin.ebook-categories.index')->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(EbookCategory $ebookCategory)
    {
        $parents = EbookCategory::root()->active()->where('id', '!=', $ebookCategory->id)->orderBy('name')->get();
        return view('admin.ebook-categories.edit', compact('ebookCategory','parents'));
    }

    public function update(Request $request, EbookCategory $ebookCategory)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'parent_id'   => 'nullable|exists:ebook_categories,id',
            'description' => 'nullable|string|max:500',
            'icon'        => 'nullable|string|max:50',
            'color'       => 'nullable|string|max:20',
            'order'       => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
        ]);
        $ebookCategory->update($data);
        return redirect()->route('admin.ebook-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(EbookCategory $ebookCategory)
    {
        if ($ebookCategory->ebooks()->count() > 0) {
            return back()->with('error', 'Kategori masih memiliki e-book.');
        }
        $ebookCategory->delete();
        return redirect()->route('admin.ebook-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
