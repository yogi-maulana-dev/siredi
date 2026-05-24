<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Database\Seeder;
use Database\Seeders\EbookCategorySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run role and permission seeder first
        $this->call([
            RoleAndPermissionSeeder::class,
            MenuSeeder::class,
            CollectionSeeder::class,
            SubjectSeeder::class,
            EbookCategorySeeder::class,
        ]);

        // Create test admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@repository.local',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create test lecturer users
        $lecturer1 = User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'budi.santoso@uml.ac.id',
            'password' => bcrypt('password123'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);
        $lecturer1->assignRole('lecturer');

        // Create test visitor
        $visitor = User::create([
            'name' => 'Test Visitor',
            'email' => 'visitor@repository.local',
            'password' => bcrypt('password123'),
            'role' => 'visitor',
            'is_active' => true,
        ]);
        $visitor->assignRole('visitor');

        // Create sample categories
        Category::factory(5)->create();
    }
}
