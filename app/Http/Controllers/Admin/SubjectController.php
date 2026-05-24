<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects.
     */
    public function index()
    {
        $subjects = Subject::withCount('documents')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create()
    {
        return view('admin.subjects.create');
    }

    /**
     * Store a newly created subject.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subjects',
            'description' => 'nullable|string|max:1000',
            'code' => 'nullable|string|max:50|unique:subjects',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Subject::create($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subjek berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a subject.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Update the subject.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name,' . $subject->id,
            'description' => 'nullable|string|max:1000',
            'code' => 'nullable|string|max:50|unique:subjects,code,' . $subject->id,
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $subject->update($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subjek berhasil diperbarui.');
    }

    /**
     * Delete the subject.
     */
    public function destroy(Subject $subject)
    {
        if ($subject->documents()->count() > 0) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Tidak bisa menghapus subjek yang masih memiliki dokumen.');
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subjek berhasil dihapus.');
    }
}
