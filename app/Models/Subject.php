<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * SUBJECT MODEL
 * 
 * Merepresentasikan subject/keyword terkontrol
 * 
 * Subjects digunakan untuk:
 * - Tagging dokumen dengan keywords terkontrol
 * - Dublin Core dc:subject field
 * - Sidebar filtering di frontend
 * - Structured categorization
 * 
 * Contoh subjects:
 * - Program Studi (Informatika, Teknik Sipil, etc)
 * - Research Areas (Machine Learning, IoT, etc)
 * - Keywords (database, distributed systems, etc)
 */
class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Dokumen dengan subject ini
     */
    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_subject');
    }

    /**
     * Scope: subject aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Scope: Ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Dapatkan jumlah dokumen dengan subject ini
     */
    public function getDocumentCountAttribute(): int
    {
        return $this->documents()->where('status', 'published')->count();
    }

    /**
     * Get document count dengan subject ini
     */
    public function getPublishedCountAttribute(): int
    {
        return $this->documents()->where('status', 'published')->count();
    }

    /**
     * Get routes key name untuk slug
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
