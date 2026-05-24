<?php

namespace App\Models;

use App\Enums\DocumentStatusEnum;
use App\Traits\HasDublinCore;
use App\Traits\HasOaiMetadata;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * DOCUMENT MODEL
 * 
 * Merepresentasikan dokumen dalam repository digital
 * Mengimplementasikan Dublin Core metadata dan OAI-PMH compliance
 * 
 * Traits:
 * - HasDublinCore: Metadata standardisasi untuk indexing (SINTA, Google Scholar, dll)
 * - HasOaiMetadata: OAI-PMH compliance untuk protocol harvesting
 * - SoftDeletes: Soft delete untuk data retention
 * 
 * Status workflow:
 * - DRAFT: Disimpan tapi belum diajukan
 * - SUBMITTED: Menunggu approval librarian
 * - PUBLISHED: Aktif dan bisa diakses publik
 * - ARCHIVED: Tersimpan tapi tidak di-list
 * - REJECTED: Ditolak, butuh revisi
 */
class Document extends Model
{
    use HasFactory, SoftDeletes, HasDublinCore, HasOaiMetadata;

    protected $fillable = [
        'uuid',
        'user_id',
        'category_id',
        'title',
        'slug',
        'abstract',
        'description',
        'authors',
        'keywords',
        'publication_year',
        'language',
        'type',
        'file_name',
        'file_type',
        'file_size',
        'file_hash',
        'status',
        'rights',
        'isbn_doi',
        'published_at',
    ];

    protected $casts = [
        'status' => DocumentStatusEnum::class,
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ================================================
    // RELATIONSHIPS
    // ================================================

    /**
     * Pemilik dokumen (yang upload)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kategori dokumen
     * 
     * Pemetaan ke tabel categories
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Subjek/keywords terkontrol
     * 
     * Banyak-ke-banyak untuk fleksibilitas kategorisasi
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'document_subject');
    }

    // ================================================
    // SCOPES
    // ================================================

    /**
     * Filter: hanya dokumen yang published dan visible
     */
    public function scopePublished($query)
    {
        return $query->where('status', DocumentStatusEnum::PUBLISHED->value)
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc');
    }

    /**
     * Filter: dokumen berdasarkan category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Filter: dokumen berdasarkan subject
     */
    public function scopeBySubject($query, $subjectId)
    {
        return $query->whereHas('subjects', function ($q) use ($subjectId) {
            $q->where('subject_id', $subjectId);
        });
    }

    /**
     * Filter: dokumen pending approval
     */
    public function scopePending($query)
    {
        return $query->where('status', DocumentStatusEnum::SUBMITTED->value)
            ->orderBy('created_at', 'asc');
    }

    /**
     * Filter: dokumen milik user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Full-text search
     */
    public function scopeSearch($query, $search)
    {
        $search = "%{$search}%";

        return $query->where('title', 'like', $search)
            ->orWhere('abstract', 'like', $search)
            ->orWhere('authors', 'like', $search)
            ->orWhere('keywords', 'like', $search)
            ->orWhere('description', 'like', $search);
    }

    /**
     * Filter: dokumen yang memenuhi Dublin Core compliance
     */
    public function scopeCompliant($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('title')
                ->whereNotNull('authors')
                ->whereNotNull('publication_year')
                ->whereNotNull('abstract');
        });
    }

    // ================================================
    // METHODS
    // ================================================

    /**
     * Check apakah document bisa di-publish
     */
    public function canPublish(): bool
    {
        return $this->status->canPublish();
    }

    /**
     * Publish dokumen (transition ke PUBLISHED status)
     */
    public function publish(): bool
    {
        if ($this->canPublish()) {
            $this->status = DocumentStatusEnum::PUBLISHED;
            $this->published_at = now();
            return $this->save();
        }

        return false;
    }

    /**
     * Reject dokumen (dengan reason)
     */
    public function reject(string $reason = ''): bool
    {
        $this->status = DocumentStatusEnum::REJECTED;
        // TODO: Implement rejection reason logging
        return $this->save();
    }

    /**
     * Archive dokumen
     */
    public function archive(): bool
    {
        $this->status = DocumentStatusEnum::ARCHIVED;
        return $this->save();
    }

    /**
     * Check Dublin Core compliance
     */
    public function checkCompliance(): array
    {
        return $this->validateDublinCoreCompliance();
    }
}
