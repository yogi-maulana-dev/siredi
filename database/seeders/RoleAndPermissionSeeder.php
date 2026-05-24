<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Seed the application's database dengan roles dan permissions.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        /**
         * ======================================
         * DEFINE PERMISSIONS
         * ======================================
         */

        // Document/Repository
        foreach (['create-document','view-document','edit-document','delete-document','publish-document','download-document','approve-document'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }
        // E-Library
        foreach (['manage-ebooks','borrow-ebook','read-ebook','manage-loans','manage-ebook-categories'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }
        // User & System
        foreach (['manage-users','view-access-logs','manage-categories','backup-database','manage-menus','manage-collections','manage-subjects'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        /**
         * ======================================
         * DEFINE ROLES
         * ======================================
         */

        // ── Admin (Super) ──────────────────────────────────────
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // ── Petugas Perpustakaan (Librarian) ───────────────────
        $librarian = Role::firstOrCreate(['name' => 'librarian']);
        $librarian->syncPermissions([
            'view-document','approve-document','edit-document','publish-document','download-document',
            'manage-ebooks','manage-loans','manage-ebook-categories','manage-categories','manage-subjects','manage-collections',
            'view-access-logs',
        ]);

        // ── Dosen (Lecturer) ───────────────────────────────────
        $lecturer = Role::firstOrCreate(['name' => 'lecturer']);
        $lecturer->syncPermissions([
            'create-document','view-document','edit-document','delete-document','download-document',
            'borrow-ebook','read-ebook',
        ]);

        // ── Mahasiswa ──────────────────────────────────────────
        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa']);
        $mahasiswa->syncPermissions([
            'create-document','view-document','download-document',
            'borrow-ebook','read-ebook',
        ]);

        // ── Visitor (Public) ───────────────────────────────────
        $visitor = Role::firstOrCreate(['name' => 'visitor']);
        $visitor->syncPermissions(['view-document','download-document','read-ebook']);
    }
}
