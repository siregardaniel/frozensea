<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ikan',
                'description' => 'Fillet dan potongan ikan laut pilihan yang dibekukan cepat (IQF) untuk menjaga kesegaran dan nutrisi.',
            ],
            [
                'name' => 'Udang',
                'description' => 'Udang windu, vannamei, dan udang kupas beku berkualitas ekspor, siap diolah untuk berbagai hidangan.',
            ],
            [
                'name' => 'Cumi',
                'description' => 'Cumi tube kupas bersih dan cumi ring segar beku dengan tekstur kenyal alami tanpa bahan pengawet.',
            ],
            [
                'name' => 'Kepiting',
                'description' => 'Kaki kepiting dan rajungan beku kaya daging manis, higienis dan praktis disajikan.',
            ],
            [
                'name' => 'Kerang',
                'description' => 'Scallop dan kerang pilihan yang telah dibersihkan dan dibekukan langsung dari perairan dingin.',
            ],
            [
                'name' => 'Seafood lainnya',
                'description' => 'Paket campuran seafood beku dan aneka hasil laut legal pilihan untuk kebutuhan rumah tangga dan kuliner.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
