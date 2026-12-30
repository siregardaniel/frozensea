<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            [
                'category_id' => $categories['Ikan'],
                'name' => 'Fillet Salmon Atlantik Norwegia',
                'description' => 'Potongan fillet salmon Atlantik pilihan dengan kulit (skin-on), kaya omega-3, tekstur lembut dan gurih. Dibekukan dengan teknologi IQF segera setelah pemotongan sehingga kualitas sashimi-grade tetap terjaga.',
                'price' => 145000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 24,
                'image' => 'products/salmon-fillet.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['Ikan'],
                'name' => 'Salmon Portion Steak Cut',
                'description' => 'Potongan porsi salmon siap panggang atau pan-sear tanpa tulang kecil. Praktis untuk menu makan malam sehat keluarga maupun meal prep harian.',
                'price' => 89000,
                'weight' => 300,
                'unit' => 'pack',
                'stock' => 18,
                'image' => 'products/salmon-steak.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Ikan'],
                'name' => 'Fillet Ikan Dori Putih Premium',
                'description' => 'Fillet ikan putih tanpa duri dan tanpa kulit, rendah lemak, tidak amis, dan sangat cocok untuk fish & chips, kukus, atau menu anak-anak.',
                'price' => 58000,
                'weight' => 1000,
                'unit' => 'pack',
                'stock' => 30,
                'image' => 'products/fish-fillet.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Udang'],
                'name' => 'Udang Windu Jumbo (Tiger Prawn)',
                'description' => 'Udang windu ukuran jumbo utuh (head-on shell-on) isi 12-15 ekor per kg. Daging padat, manis alami, ideal untuk dibakar, goreng mentega, atau saus padang.',
                'price' => 135000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 20,
                'image' => 'products/tiger-prawn.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['Udang'],
                'name' => 'Udang Vannamei Segar Beku',
                'description' => 'Udang vannamei ukuran sedang (size 30-40), telah disortir dan dicuci bersih sebelum dibekukan. Serbaguna untuk tumisan, sup tom yum, hingga pasta.',
                'price' => 76000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 4, // Stok terbatas demo
                'image' => 'products/vannamei-prawn.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Cumi'],
                'name' => 'Cumi Tube Kupas Bersih',
                'description' => 'Cumi-cumi tabung yang sudah dibersihkan kulit, tinta, dan tulang rawannya. Praktis langsung diiris sesuai kebutuhan tanpa ribet membersihkan.',
                'price' => 68000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 22,
                'image' => 'products/squid-clean.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['Cumi'],
                'name' => 'Cumi Ring Siap Masak',
                'description' => 'Potongan cumi berbentuk cincin seragam dengan tekstur lembut dan tidak alot. Favorit untuk calamari krispi, tumis saus tiram, atau capcay.',
                'price' => 55000,
                'weight' => 400,
                'unit' => 'pack',
                'stock' => 16,
                'image' => 'products/squid-ring.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Kepiting'],
                'name' => 'Kaki Kepiting Raja Beku',
                'description' => 'Kaki kepiting merah beku pilihan yang kaya daging manis bertekstur lembut. Telah dikukus ringan sebelum pembekuan sehingga mudah dipanaskan kembali.',
                'price' => 295000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 8,
                'image' => 'products/king-crab.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['Kepiting'],
                'name' => 'Cluster Kaki Kepiting Laut',
                'description' => 'Set cluster kaki kepiting ukuran sedang untuk hidangan spesial keluarga atau restoran. Dikemas rapat agar kelembapan daging tetap maksimal.',
                'price' => 185000,
                'weight' => 500,
                'unit' => 'pack',
                'stock' => 0, // Stok habis demo (BR-04)
                'image' => 'products/crab-cluster.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Kerang'],
                'name' => 'Hokkaido Sea Scallop Kupas',
                'description' => 'Daging kerang kampak (scallop) ukuran besar tanpa cangkang dengan rasa manis gurih khas laut dingin. Sempurna untuk butter pan-sear.',
                'price' => 165000,
                'weight' => 300,
                'unit' => 'pack',
                'stock' => 14,
                'image' => 'products/scallop.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['Kerang'],
                'name' => 'Kerang & Scallop Assortment',
                'description' => 'Kombinasi kerang kupas pilihan yang telah dibersihkan dari pasir, cocok untuk hotpot, pasta aglio olio, dan sup seafood.',
                'price' => 92000,
                'weight' => 450,
                'unit' => 'pack',
                'stock' => 11,
                'image' => 'products/mussel-mix.jpg',
                'status' => 'Aktif',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['Seafood lainnya'],
                'name' => 'Paket Seafood Mix Komplit',
                'description' => 'Perpaduan praktis salmon, udang windu, scallop, cumi, dan potongan kepiting dalam satu kemasan beku. Hemat untuk steamboat atau paella.',
                'price' => 155000,
                'weight' => 600,
                'unit' => 'pack',
                'stock' => 15,
                'image' => 'products/seafood-mix.jpg',
                'status' => 'Aktif',
                'is_featured' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
