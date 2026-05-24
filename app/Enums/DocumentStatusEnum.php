<?php

namespace App\Enums;

/**
 * DOCUMENT STATUS ENUM
 * 
 * Workflow status untuk dokumen dalam repository
 */
enum DocumentStatusEnum: string
{
    // Draft - Disimpan tapi belum diajukan
    case DRAFT = 'draft';
    
    // Submitted - Menunggu approval dari librarian
    case SUBMITTED = 'submitted';
    
    // Published - Sudah aktif dan bisa diakses publik
    case PUBLISHED = 'published';
    
    // Archived - Tersimpan tapi tidak ditampilkan di listing
    case ARCHIVED = 'archived';
    
    // Rejected - Ditolak oleh librarian (butuh revisi)
    case REJECTED = 'rejected';

    /**
     * Dapatkan label readable
     */
    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Draf',
            self::SUBMITTED => 'Menunggu Approval',
            self::PUBLISHED => 'Dipublikasikan',
            self::ARCHIVED => 'Arsip',
            self::REJECTED => 'Ditolak',
        };
    }

    /**
     * Dapatkan badge color untuk UI
     */
    public function badgeColor(): string
    {
        return match($this) {
            self::DRAFT => 'secondary',
            self::SUBMITTED => 'info',
            self::PUBLISHED => 'success',
            self::ARCHIVED => 'dark',
            self::REJECTED => 'danger',
        };
    }

    /**
     * Check apakah status ini bisa di-publish
     */
    public function canPublish(): bool
    {
        return $this === self::SUBMITTED || $this === self::DRAFT;
    }

    /**
     * Check apakah status ini visible di public
     */
    public function isPublic(): bool
    {
        return $this === self::PUBLISHED;
    }
}
