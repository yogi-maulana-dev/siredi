<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * COLLECTION MODEL
 * 
 * Merepresentasikan koleksi/kategori dokumen dalam repository
 * 
 * Collections digunakan untuk:
 * - OAI Sets (partisi data untuk external indexing)
 * - Sidebar filtering di frontend
 * - Organizational structure
 * 
 * Contoh collections:
 * - Tesis/Tugas Akhir
 * - Jurnal
 * - Buku
 * - Prosiding
 * - Laporan Penelitian
 */
class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'type',
        'order',
        'is_active',
        'oai_set_spec',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope: koleksi aktif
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
     * Relationship: Get documents in this collection
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'collection_id');
    }

    /**
     * Generate OAI set spec jika belum ada
     */
    public function ensureOaiSetSpec(): string
    {
        if (!$this->oai_set_spec) {
            $this->oai_set_spec = 'collection_' . str($this->slug)->slug();
            $this->save();
        }

        return $this->oai_set_spec;
    }
}
