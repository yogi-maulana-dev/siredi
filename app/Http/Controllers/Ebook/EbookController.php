<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookCategory;
use App\Models\EbookFavorite;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Ebook::with(['category'])->active()->latest();

        if ($s = $request->search) $query->search($s);
        if ($c = $request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $c));
        }
        if ($request->year) $query->where('publication_year', $request->year);

        $ebooks     = $query->paginate(12)->withQueryString();
        $categories = EbookCategory::root()->active()->withCount('ebooks')->orderBy('order')->get();
        $featured   = Ebook::active()->featured()->take(4)->get();

        return view('ebooks.index', compact('ebooks','categories','featured'));
    }

    public function show(Request $request, string $slug)
    {
        $ebook = Ebook::with(['category','user'])->active()->where('slug', $slug)->firstOrFail();
        $ebook->incrementView();

        $isFavorited = false;
        $activeLoan  = null;
        if (auth()->check()) {
            $isFavorited = EbookFavorite::where('user_id', auth()->id())
                ->where('ebook_id', $ebook->id)->exists();
            $activeLoan  = $ebook->activeLoanForUser(auth()->id());
        }

        ActivityLog::record('view', "Lihat e-book: {$ebook->title}", $ebook);

        $related = Ebook::active()
            ->where('category_id', $ebook->category_id)
            ->where('id', '!=', $ebook->id)
            ->take(4)->get();

        return view('ebooks.show', compact('ebook','isFavorited','activeLoan','related'));
    }

    public function toggleFavorite(Ebook $ebook)
    {
        abort_unless(auth()->check(), 401);

        $existing = EbookFavorite::where('user_id', auth()->id())
            ->where('ebook_id', $ebook->id)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['favorited' => false, 'message' => 'Dihapus dari favorit']);
        }

        EbookFavorite::create(['user_id' => auth()->id(), 'ebook_id' => $ebook->id]);
        return response()->json(['favorited' => true, 'message' => 'Ditambahkan ke favorit']);
    }

    public function favorites()
    {
        $ebooks = Ebook::whereHas('favorites', fn($q) => $q->where('user_id', auth()->id()))
            ->with('category')->paginate(12);
        return view('ebooks.favorites', compact('ebooks'));
    }
}
