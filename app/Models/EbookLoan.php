<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EbookLoan extends Model
{
    protected $fillable = [
        'user_id','ebook_id','borrowed_at','due_date',
        'returned_at','status','loan_code','notes',
        'approved_by','approved_at',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date'    => 'datetime',
        'returned_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn ($m) => $m->loan_code ??= strtoupper('LN-' . Str::random(8)));
    }

    public function user(): BelongsTo     { return $this->belongsTo(User::class); }
    public function ebook(): BelongsTo    { return $this->belongsTo(Ebook::class); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }

    // ── Scopes ─────────────────────────────────────────────────
    public function scopeActive($q)   { return $q->where('status', 'active'); }
    public function scopeOverdue($q)  { return $q->where('status', 'active')->where('due_date', '<', now()); }
    public function scopeReturned($q) { return $q->where('status', 'returned'); }

    // ── Helpers ────────────────────────────────────────────────
    public function isActive(): bool    { return $this->status === 'active' && $this->due_date >= now(); }
    public function isOverdue(): bool   { return $this->status === 'active' && $this->due_date < now(); }
    public function isReturned(): bool  { return $this->status === 'returned'; }

    public function getDaysRemainingAttribute(): int
    {
        return max(0, now()->diffInDays($this->due_date, false));
    }

    public function markReturned(): bool
    {
        return $this->update(['status' => 'returned', 'returned_at' => now()]);
    }
}
