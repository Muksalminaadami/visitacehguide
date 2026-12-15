<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wisata Bahari',
                'slug' => 'wisata-bahari',
                'icon' => 'waves',
                'description' => 'Destinasi pantai, pulau kecil, serta spot snorkeling dan diving di perairan Aceh.',
            ],
            [
                'name' => 'Wisata Sejarah & Tsunami',
                'slug' => 'wisata-sejarah-tsunami',
                'icon' => 'landmark',
                'description' => 'Situs edukasi kebencanaan tsunami 2004, museum, benteng, dan rumah tokoh sejarah Aceh.',
            ],
            [
                'name' => 'Wisata Alam & Dataran Tinggi',
                'slug' => 'wisata-alam-dataran-tinggi',
                'icon' => 'mountain',
                'description' => 'Panorama danau vulkanik, puncak perbukitan Gayo, air terjun, dan bentang alam pegunungan.',
            ],
            [
                'name' => 'Wisata Religi',
                'slug' => 'wisata-religi',
                'icon' => 'moon',
                'description' => 'Masjid bersejarah dan pusat peradaban Islam di Serambi Mekkah.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
