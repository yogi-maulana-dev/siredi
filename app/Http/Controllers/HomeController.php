<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Landing page dengan search dan filter functionality.
     */
    public function index(Request $request)
    {
        $query = Document::query()->published()->with(['user', 'category']);

        // Search functionality dengan proper escaping
        if ($request->filled('search')) {
            $search = $request->input('search');
            // Menggunakan Eloquent scope yang sudah di-define di model
            $query->search($search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $categoryId = (int) $request->input('category');
            $query->byCategory($categoryId);
        }

        // Filter by year
        if ($request->filled('year')) {
            $year = (int) $request->input('year');
            $query->whereYear('publication_year', $year);
        }

        // Pagination
        $documents = $query->latest('published_at')->paginate(12);

        // Get categories untuk sidebar filter
        $categories = Category::withCount('documents')->get();

        // Get top keywords untuk sidebar (from cached data jika perlu)
        $topKeywords = $this->getTopKeywords();

        return view('repositories', compact('documents', 'categories', 'topKeywords'));
    }

    /**
     * Get top keywords dari documents yang published.
     */
    private function getTopKeywords()
    {
        // Implementasi sederhana - bisa di-optimize dengan caching
        $documents = Document::published()->get();
        $keywords = [];

        foreach ($documents as $doc) {
            if ($doc->keywords) {
                $words = array_map('trim', explode(',', $doc->keywords));
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $keywords[$word] = ($keywords[$word] ?? 0) + 1;
                    }
                }
            }
        }

        // Sort dan limit ke top 20
        arsort($keywords);
        return array_slice($keywords, 0, 20);
    }
}
