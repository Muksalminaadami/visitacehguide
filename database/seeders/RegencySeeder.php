<?php

namespace Database\Seeders;

use App\Models\Regency;
use Illuminate\Database\Seeder;

class RegencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regencies = [
            [
                'name' => 'Kota Banda Aceh',
                'slug' => 'banda-aceh',
                'description' => 'Ibu kota Provinsi Aceh dan pusat wisata religi, sejarah tsunami, kuliner kopi, serta gerbang transportasi menuju Sabang dan Aceh Besar.',
            ],
            [
                'name' => 'Kota Sabang',
                'slug' => 'sabang',
                'description' => 'Kota kepulauan di ujung barat Indonesia (Pulau Weh) yang terkenal dengan wisata bahari, terumbu karang Pulau Rubiah, dan Tugu Nol Kilometer.',
            ],
            [
                'name' => 'Kabupaten Aceh Besar',
                'slug' => 'aceh-besar',
                'description' => 'Wilayah penyangga Banda Aceh yang membentang di pesisir Samudra Hindia hingga pegunungan Seulawah dengan deretan pantai dan situs sejarah Aceh.',
            ],
            [
                'name' => 'Kabupaten Aceh Tengah',
                'slug' => 'aceh-tengah',
                'description' => 'Kawasan dataran tinggi Gayo berhawa sejuk di sekitar Kota Takengon yang menawarkan panorama Danau Lut Tawar dan perkebunan kopi Arabika.',
            ],
        ];

        foreach ($regencies as $regency) {
            Regency::query()->updateOrCreate(
                ['slug' => $regency['slug']],
                $regency
            );
        }
    }
}
