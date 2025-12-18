<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Jus Arabic Gold',
                'slug' => 'jus-arabic-gold',
                'description' => 'Minuman kesihatan premium yang diperbuat daripada ramuan terpilih dari Timur Tengah. Kaya dengan antioksidan dan nutrien penting untuk kesihatan dan kesejahteraan anda.',
                'intro' => 'Minuman kesihatan premium yang diperbuat daripada ramuan terpilih dari Timur Tengah.',
                'features' => [
                    'Ramuan asli dari Timur Tengah',
                    'Kaya dengan antioksidan',
                    'Baik untuk kesihatan umum',
                    'Tanpa bahan pengawet tiruan',
                ],
                'image' => 'img/produk_img/Jag.jpeg',
                'route_name' => 'products.jus-arabic-gold',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Arabic Gold Massage',
                'slug' => 'arabic-gold-massage',
                'description' => 'Produk urutan premium dengan formula khas dari Timur Tengah. Direka khas untuk melegakan kesakitan otot, meningkatkan peredaran darah, dan memberikan kesan menenangkan.',
                'intro' => 'Produk urutan premium dengan formula khas dari Timur Tengah.',
                'features' => [
                    'Formula tradisional Timur Tengah',
                    'Melegakan kesakitan otot',
                    'Meningkatkan peredaran darah',
                    'Kesan menenangkan',
                ],
                'image' => 'img/produk_img/AGM.jpg',
                'route_name' => 'products.arabic-gold-massage',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Kurma Mariami',
                'slug' => 'kurma-mariami',
                'description' => 'Kurma premium berkualiti tinggi yang kaya dengan nutrien dan serat. Sempurna untuk kesihatan pencernaan, meningkatkan tenaga harian, dan sebagai snek sihat.',
                'intro' => 'Kurma premium berkualiti tinggi yang kaya dengan nutrien dan serat.',
                'features' => [
                    'Kurma premium berkualiti tinggi',
                    'Kaya dengan serat dan nutrien',
                    'Baik untuk pencernaan',
                    'Sumber tenaga semula jadi',
                ],
                'image' => 'img/produk_img/AGKM.webp',
                'route_name' => 'products.kurma-mariami',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
