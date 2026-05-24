<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * REPOSITORY DOCUMENT REST API V1
 *
 * Endpoints:
 *   GET /api/v1/documents             - List dokumen published (paginated)
 *   GET /api/v1/documents/{slug}      - Detail dokumen
 *   GET /api/v1/documents/stats       - Statistik repository
 */
class DocumentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Document::with(['user:id,name', 'category:id,name'])
            ->where('status', 'published');

        if ($s = $request->query('search'))     $query->search($s);
        if ($t = $request->query('type'))       $query->where('doc_type', $t);
        if ($y = $request->query('year'))       $query->where('publication_year', $y);
        if ($p = $request->query('program'))    $query->where('study_program', $p);

        $perPage = min((int) $request->query('per_page', 15), 50);
        $docs    = $query->latest('published_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $docs->through(fn($d) => $this->transform($d)),
            'meta'    => [
                'current_page' => $docs->currentPage(),
                'total_pages'  => $docs->lastPage(),
                'total'        => $docs->total(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $doc = Document::with(['user:id,name', 'category:id,name', 'subjects:id,name'])
            ->where('slug', $slug)->where('status', 'published')->first();

        if (!$doc) {
            return response()->json(['success' => false, 'message' => 'Dokumen tidak ditemukan'], 404);
        }

        $doc->increment('view_count');

        return response()->json([
            'success' => true,
            'data'    => $this->transform($doc, full: true),
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total_published'  => Document::where('status', 'published')->count(),
                'total_downloads'  => Document::sum('download_count'),
                'total_views'      => Document::sum('view_count'),
                'by_type'          => Document::selectRaw('doc_type, COUNT(*) as total')
                                              ->whereNotNull('doc_type')
                                              ->groupBy('doc_type')
                                              ->pluck('total', 'doc_type'),
                'by_year'          => Document::selectRaw('publication_year, COUNT(*) as total')
                                              ->whereNotNull('publication_year')
                                              ->groupBy('publication_year')
                                              ->orderByDesc('publication_year')
                                              ->limit(10)
                                              ->pluck('total', 'publication_year'),
            ],
        ]);
    }

    private function transform(Document $d, bool $full = false): array
    {
        $base = [
            'id'               => $d->id,
            'uuid'             => $d->uuid,
            'title'            => $d->title,
            'slug'             => $d->slug,
            'authors'          => $d->authors,
            'abstract'         => $full ? $d->abstract : \Illuminate\Support\Str::limit($d->abstract ?? '', 200),
            'publication_year' => $d->publication_year,
            'doc_type'         => $d->doc_type,
            'study_program'    => $d->study_program,
            'faculty'          => $d->faculty,
            'supervisor'       => $d->supervisor,
            'keywords'         => $d->keywords ? array_map('trim', explode(',', $d->keywords)) : [],
            'language'         => $d->language,
            'category'         => $d->category?->name,
            'uploaded_by'      => $d->user?->name,
            'published_at'     => $d->published_at?->toIso8601String(),
            'stats'            => [
                'view_count'     => $d->view_count,
                'download_count' => $d->download_count,
            ],
            'detail_url'       => url('/document/'.$d->slug),
        ];

        if ($full) {
            $base['description']  = $d->description;
            $base['isbn_doi']     = $d->isbn_doi;
            $base['rights']       = $d->rights;
            $base['file_type']    = $d->file_type;
            $base['file_size']    = $d->file_size;
            $base['subjects']     = $d->subjects?->pluck('name') ?? [];
        }

        return $base;
    }
}
