<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EbookCategory extends Model
{
    protected $fillable = [
        'parent_id', 'name', 'slug', 'description',
        'icon', 'color', 'is_active', 'order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn ($m) => $m->slug ??= Str::slug($m->name));
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(EbookCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(EbookCategory::class, 'parent_id');
    }

    public function ebooks(): HasMany
    {
        return $this->hasMany(Ebook::class, 'category_id');
    }

    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeRoot($q)   { return $q->whereNull('parent_id'); }

    public function getRouteKeyName(): string { return 'slug'; }
}
