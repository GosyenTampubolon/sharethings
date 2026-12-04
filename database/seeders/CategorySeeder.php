<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Barang elektronik seperti kamera, laptop, speaker, dan lainnya.',
            ],
            [
                'name' => 'Kendaraan',
                'slug' => 'kendaraan',
                'description' => 'Berbagai kendaraan yang dapat disewakan.',
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'slug' => 'peralatan-rumah-tangga',
                'description' => 'Peralatan rumah tangga untuk kebutuhan sehari-hari.',
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Peralatan olahraga seperti raket, bola, dan lainnya.',
            ],
            [
                'name' => 'Outdoor dan Camping',
                'slug' => 'outdoor-camping',
                'description' => 'Perlengkapan untuk kegiatan alam dan camping.',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian dan perlengkapan fashion.',
            ],
            [
                'name' => 'Alat Musik',
                'slug' => 'alat-musik',
                'description' => 'Alat musik seperti gitar, keyboard, dan lainnya.',
            ],
            [
                'name' => 'Lainnya',
                'slug' => 'lainnya',
                'description' => 'Kategori barang lainnya.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
