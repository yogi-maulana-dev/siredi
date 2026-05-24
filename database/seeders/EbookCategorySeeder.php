<?php

namespace Database\Seeders;

use App\Models\EbookCategory;
use Illuminate\Database\Seeder;

class EbookCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ilmu Komputer',         'icon' => '💻', 'color' => 'blue'],
            ['name' => 'Matematika & Sains',     'icon' => '🔬', 'color' => 'green'],
            ['name' => 'Ekonomi & Bisnis',       'icon' => '📊', 'color' => 'amber'],
            ['name' => 'Hukum',                  'icon' => '⚖️',  'color' => 'indigo'],
            ['name' => 'Kedokteran & Kesehatan', 'icon' => '🏥', 'color' => 'red'],
            ['name' => 'Teknik',                 'icon' => '⚙️',  'color' => 'orange'],
            ['name' => 'Sastra & Bahasa',        'icon' => '📝', 'color' => 'purple'],
            ['name' => 'Pendidikan',             'icon' => '🎓', 'color' => 'teal'],
            ['name' => 'Sosial & Politik',       'icon' => '🏛️', 'color' => 'slate'],
            ['name' => 'Agama & Filsafat',       'icon' => '📿', 'color' => 'emerald'],
        ];

        foreach ($categories as $i => $cat) {
            EbookCategory::firstOrCreate(
                ['name' => $cat['name']],
                array_merge($cat, [
                    'slug'      => \Illuminate\Support\Str::slug($cat['name']) . '-' . ($i + 1),
                    'is_active' => true,
                    'order'     => $i,
                ])
            );
        }
    }
}
