<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * EBOOK REST API V1
 *
 * Endpoints:
 *   GET  /api/v1/ebooks                 - List ebooks (paginated, filterable)
 *   GET  /api/v1/ebooks/{slug}          - Detail ebook
 *   GET  /api/v1/ebooks/categories      - List kategori
 *
 * Auth: optional via Sanctum (Bearer token) untuk endpoint terotorisasi
 * Format: JSON
 */
class EbookApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ebook::with(['category:id,name,slug,icon'])->active();

        if ($s = $request->query('search'))   $query->search($s);
        if ($c = $request->query('category')) $query->whereHas('category', fn($q) => $q->where('slug', $c));
        if ($y = $request->query('year'))     $query->where('publication_year', $y);

        $perPage = min((int) $request->query('per_page', 15), 50);
        $ebooks  = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $ebooks->through(fn($b) => $this->transform($b)),
            'meta'    => [
                'current_page' => $ebooks->currentPage(),
                'total_pages'  => $ebooks->lastPage(),
                'total'        => $ebooks->total(),
                'per_page'     => $ebooks->perPage(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $ebook = Ebook::with(['category', 'user:id,name'])->active()->where('slug', $slug)->first();

        if (!$ebook) {
            return response()->json(['success' => false, 'message' => 'E-Book tidak ditemukan'], 404);
        }

        $ebook->incrementView();

        return response()->json([
            'success' => true,
            'data'    => $this->transform($ebook, full: true),
        ]);
    }

    public function categories(): JsonResponse
    {
        $cats = EbookCategory::active()->root()
            ->withCount('ebooks')->orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data'    => $cats->map(fn($c) => [
                'id'          => $c->id,
                'name'        => $c->name,
                'slug'        => $c->slug,
                'icon'        => $c->icon,
                'description' => $c->description,
                'total'       => $c->ebooks_count,
            ]),
        ]);
    }

    private function transform(Ebook $b, bool $full = false): array
    {
        $base = [
            'id'               => $b->id,
            'uuid'             => $b->uuid,
            'title'            => $b->title,
            'slug'             => $b->slug,
            'author'           => $b->author,
            'publisher'        => $b->publisher,
            'isbn'             => $b->isbn,
            'publication_year' => $b->publication_year,
            'language'         => $b->language,
            'file_type'        => $b->file_type,
            'file_size_human'  => $b->file_size_human,
            'total_pages'      => $b->total_pages,
            'cover_url'        => $b->cover_image ? asset('storage/'.$b->cover_image) : null,
            'category'         => $b->category ? [
                'name' => $b->category->name,
                'slug' => $b->category->slug,
                'icon' => $b->category->icon,
            ] : null,
            'is_featured'      => $b->is_featured,
            'require_loan'     => $b->require_loan,
            'stats'            => [
                'view_count'     => $b->view_count,
                'download_count' => $b->download_count,
                'loan_count'     => $b->loan_count,
            ],
            'detail_url'       => route('ebooks.show', $b->slug),
        ];

        if ($full) {
            $base['description']         = $b->description;
            $base['loan_duration_days']  = $b->loan_duration_days;
            $base['uploaded_by']         = $b->user?->name;
            $base['created_at']          = $b->created_at?->toIso8601String();
            $base['qr_code_url']         = app(\App\Services\QrCodeService::class)->url($b);
        }

        return $base;
    }
}
