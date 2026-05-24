<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing menus
        Menu::query()->delete();

        // Beranda (Public)
        Menu::create([
            'label' => 'Beranda',
            'icon' => 'fas fa-home',
            'route' => 'home',
            'permission' => null,
            'order' => 1,
            'parent_id' => null,
            'is_active' => true,
        ]);

        // E-Library (Public)
        Menu::create([
            'label' => 'E-Library',
            'icon' => 'fas fa-book',
            'route' => 'ebooks.index',
            'permission' => null,
            'order' => 2,
            'parent_id' => null,
            'is_active' => true,
        ]);

        // Tentang (About) - Public
        Menu::create([
            'label' => 'Tentang',
            'icon' => 'fas fa-info-circle',
            'route' => 'about',
            'permission' => null,
            'order' => 3,
            'parent_id' => null,
            'is_active' => true,
        ]);

        // Admin Menu (Parent) - visible to admin dan lecturer
        $adminMenu = Menu::create([
            'label' => 'Admin',
            'icon' => 'fas fa-cog',
            'route' => null,
            'permission' => 'admin,lecturer',
            'order' => 4,
            'parent_id' => null,
            'is_active' => true,
        ]);

        // Admin - Manajemen Dokumen (Lecturer)
        Menu::create([
            'label' => 'Manajemen Dokumen',
            'icon' => 'fas fa-file',
            'route' => 'admin.documents.index',
            'permission' => 'lecturer',
            'order' => 1,
            'parent_id' => $adminMenu->id,
            'is_active' => true,
        ]);

        // Admin - Upload Dokumen (Lecturer)
        Menu::create([
            'label' => 'Upload Dokumen',
            'icon' => 'fas fa-plus',
            'route' => 'admin.documents.create',
            'permission' => 'lecturer',
            'order' => 2,
            'parent_id' => $adminMenu->id,
            'is_active' => true,
        ]);

        // Admin - Manajemen User (Admin only)
        Menu::create([
            'label' => 'Manajemen User',
            'icon' => 'fas fa-users',
            'route' => 'admin.users.index',
            'permission' => 'admin',
            'order' => 3,
            'parent_id' => $adminMenu->id,
            'is_active' => true,
        ]);

        // Admin - Access Logs (Admin only)
        Menu::create([
            'label' => 'Access Logs',
            'icon' => 'fas fa-history',
            'route' => 'admin.access-logs.index',
            'permission' => 'admin',
            'order' => 4,
            'parent_id' => $adminMenu->id,
            'is_active' => true,
        ]);

        // Admin - Manajemen Menu (Admin only)
        Menu::create([
            'label' => 'Manajemen Menu',
            'icon' => 'fas fa-bars',
            'route' => 'admin.menus.index',
            'permission' => 'admin',
            'order' => 5,
            'parent_id' => $adminMenu->id,
            'is_active' => true,
        ]);
    }
}
