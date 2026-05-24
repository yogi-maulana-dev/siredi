<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    /**
     * Display a listing of collections.
     */
    public function index()
    {
        $collections = Collection::withCount('documents')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.collections.index', compact('collections'));
    }

    /**
     * Show the form for creating a new collection.
     */
    public function create()
    {
        return view('admin.collections.create');
    }

    /**
     * Store a newly created collection.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:collections',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Collection::create($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a collection.
     */
    public function edit(Collection $collection)
    {
        return view('admin.collections.edit', compact('collection'));
    }

    /**
     * Update the collection.
     */
    public function update(Request $request, Collection $collection)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:collections,name,' . $collection->id,
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $collection->update($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil diperbarui.');
    }

    /**
     * Delete the collection.
     */
    public function destroy(Collection $collection)
    {
        if ($collection->documents()->count() > 0) {
            return redirect()->route('admin.collections.index')
                ->with('error', 'Tidak bisa menghapus koleksi yang masih memiliki dokumen.');
        }

        $collection->delete();

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil dihapus.');
    }
}
