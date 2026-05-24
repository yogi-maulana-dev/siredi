<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Perencanaan Wilayah dan Kota',
                'description' => 'Program Studi Perencanaan Wilayah dan Kota',
                'order' => 1,
            ],
            [
                'name' => 'Teknik Sipil',
                'description' => 'Program Studi Teknik Sipil',
                'order' => 2,
            ],
            [
                'name' => 'Teknik Geofisika',
                'description' => 'Program Studi Teknik Geofisika',
                'order' => 3,
            ],
            [
                'name' => 'Teknik Informatika',
                'description' => 'Program Studi Teknik Informatika',
                'order' => 4,
            ],
            [
                'name' => 'Teknik Arsitektur',
                'description' => 'Program Studi Teknik Arsitektur',
                'order' => 5,
            ],
            [
                'name' => 'Farmasi',
                'description' => 'Program Studi Farmasi',
                'order' => 6,
            ],
            [
                'name' => 'Matematika',
                'description' => 'Program Studi Matematika',
                'order' => 7,
            ],
            [
                'name' => 'Teknologi Pangan',
                'description' => 'Program Studi Teknologi Pangan',
                'order' => 8,
            ],
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'name' => $subject['name'],
                'slug' => Str::slug($subject['name']),
                'description' => $subject['description'],
                'order' => $subject['order'],
                'is_active' => true,
            ]);
        }
    }
}
