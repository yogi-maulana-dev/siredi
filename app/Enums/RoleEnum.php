<?php

namespace App\Enums;

/**
 * ROLE ENUM - Sistem Hak Akses RBAC
 * 
 * 4 Level Role dengan Hierarchy Permissions
 */
enum RoleEnum: string
{
    // ============================================
    // 1. GUEST - Pengguna Umum (Minimal Access)
    // ============================================
    case GUEST = 'guest';
    
    // ============================================
    // 2. CONTRIBUTOR - Mahasiswa/Dosen (Upload)
    // ============================================
    case CONTRIBUTOR = 'contributor';
    
    // ============================================
    // 3. LIBRARIAN - Admin Perpustakaan (Manage)
    // ============================================
    case LIBRARIAN = 'librarian';
    
    // ============================================
    // 4. SUPER_ADMIN - Tim IT (Full Control)
    // ============================================
    case SUPER_ADMIN = 'super_admin';

    /**
     * Dapatkan label readable untuk UI
     */
    public function label(): string
    {
        return match($this) {
            self::GUEST => 'Pengguna Umum',
            self::CONTRIBUTOR => 'Kontributor',
            self::LIBRARIAN => 'Admin Perpustakaan',
            self::SUPER_ADMIN => 'Super Admin',
        };
    }

    /**
     * Dapatkan deskripsi role
     */
    public function description(): string
    {
        return match($this) {
            self::GUEST => 'Hanya bisa melihat dan mencari dokumen',
            self::CONTRIBUTOR => 'Bisa upload dokumen sendiri',
            self::LIBRARIAN => 'Bisa manage collections, subjects, dan sidebar',
            self::SUPER_ADMIN => 'Kendali penuh terhadap sistem',
        };
    }

    /**
     * Dapatkan permissions untuk role ini
     * 
     * @return array<string> - Array permission strings
     */
    public function permissions(): array
    {
        return match($this) {
            self::GUEST => [
                'view.documents',
                'search.documents',
                'filter.sidebar',
            ],
            
            self::CONTRIBUTOR => [
                // Inherit dari GUEST
                'view.documents',
                'search.documents',
                'filter.sidebar',
                // Plus permissions baru
                'create.documents',
                'update.own_documents',
                'delete.own_documents',
            ],
            
            self::LIBRARIAN => [
                // Inherit dari CONTRIBUTOR
                'view.documents',
                'search.documents',
                'filter.sidebar',
                'create.documents',
                'update.own_documents',
                'delete.own_documents',
                // Plus permissions baru
                'update.all_documents',
                'delete.all_documents',
                'create.collections',
                'update.collections',
                'delete.collections',
                'create.subjects',
                'update.subjects',
                'delete.subjects',
                'manage.sidebar',
                'view.dashboard',
            ],
            
            self::SUPER_ADMIN => [
                // Full permissions
                '*',
            ],
        };
    }

    /**
     * Check apakah role ini memiliki permission tertentu
     * 
     * @param string $permission - Permission string (misal: 'create.documents')
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->permissions();
        
        // Super admin memiliki semua permissions
        if (in_array('*', $permissions)) {
            return true;
        }

        return in_array($permission, $permissions);
    }

    /**
     * Check apakah role ini lebih tinggi dari role lain
     * 
     * @param RoleEnum $other - Role untuk dibandingkan
     * @return bool
     */
    public function isHigherThan(RoleEnum $other): bool
    {
        $hierarchy = [
            self::GUEST => 1,
            self::CONTRIBUTOR => 2,
            self::LIBRARIAN => 3,
            self::SUPER_ADMIN => 4,
        ];

        return $hierarchy[$this->value] > $hierarchy[$other->value];
    }
}
