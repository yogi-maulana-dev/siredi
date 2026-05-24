<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $collections = [
            [
                'name' => 'Tugas Akhir',
                'description' => 'Tugas Akhir Mahasiswa',
                'order' => 1,
            ],
            [
                'name' => 'TA Artikel Ilmiah',
                'description' => 'Tugas Akhir dalam bentuk Artikel Ilmiah',
                'order' => 2,
            ],
            [
                'name' => 'TA Laporan Proyek',
                'description' => 'Tugas Akhir dalam bentuk Laporan Proyek',
                'order' => 3,
            ],
            [
                'name' => 'TA Buku Ber-ISBN',
                'description' => 'Tugas Akhir dalam bentuk Buku dengan ISBN',
                'order' => 4,
            ],
            [
                'name' => 'TA Purwarupa/Karya HKI',
                'description' => 'Tugas Akhir dalam bentuk Purwarupa atau Karya Hak Cipta Intelektual',
                'order' => 5,
            ],
            [
                'name' => 'Artikel',
                'description' => 'Artikel Penelitian',
                'order' => 6,
            ],
            [
                'name' => 'Buku',
                'description' => 'Buku atau Bab Buku',
                'order' => 7,
            ],
            [
                'name' => 'Prosiding',
                'description' => 'Prosiding Konferensi atau Seminar',
                'order' => 8,
            ],
        ];

        foreach ($collections as $collection) {
            Collection::create([
                'name' => $collection['name'],
                'slug' => Str::slug($collection['name']),
                'description' => $collection['description'],
                'order' => $collection['order'],
                'is_active' => true,
            ]);
        }
    }
}
