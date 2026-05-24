<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Ebook extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid','user_id','category_id','title','slug','author',
        'publisher','isbn','publication_year','language',
        'description','cover_image','file_name','file_type',
        'file_size','file_hash','total_pages','qr_code',
        'watermark_enabled','is_active','is_featured',
        'allow_download','require_loan','loan_duration_days',
        'view_count','download_count','loan_count','status',
    ];

    protected $casts = [
        'watermark_enabled' => 'boolean',
        'is_active'         => 'boolean',
        'is_featured'       => 'boolean',
        'allow_download'    => 'boolean',
        'require_loan'      => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($m) {
            $m->uuid ??= (string) Str::uuid();
            $m->slug ??= Str::slug($m->title) . '-' . Str::random(4);
        });
    }

    // ── Relations ──────────────────────────────────────────────
    public function user(): BelongsTo     { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(EbookCategory::class, 'category_id'); }
    public function loans(): HasMany      { return $this->hasMany(EbookLoan::class); }
    public function favorites(): HasMany  { return $this->hasMany(EbookFavorite::class); }
    public function histories(): HasMany  { return $this->hasMany(ReadingHistory::class); }
    public function shelfItems(): HasMany { return $this->hasMany(EbookShelfItem::class); }

    // Active loan for a specific user
    public function activeLoanForUser(int $userId): ?EbookLoan
    {
        return $this->loans()
            ->where('user_id', $userId)
            ->whereIn('status', ['active'])
            ->where('due_date', '>=', now())
            ->first();
    }

    // ── Scopes ─────────────────────────────────────────────────
    public function scopeActive($q)    { return $q->where('is_active', true); }
    public function scopeFeatured($q)  { return $q->where('is_featured', true); }
    public function scopeSearch($q, $s){
        return $q->where(fn($qq) => $qq
            ->where('title', 'ilike', "%$s%")
            ->orWhere('author', 'ilike', "%$s%")
            ->orWhere('description', 'ilike', "%$s%")
            ->orWhere('isbn', 'ilike', "%$s%")
        );
    }

    // ── Helpers ────────────────────────────────────────────────
    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }

    public function incrementView(): void
    {
        $this->timestamps = false;
        $this->increment('view_count');
        $this->timestamps = true;
    }

    public function getRouteKeyName(): string { return 'slug'; }
}
