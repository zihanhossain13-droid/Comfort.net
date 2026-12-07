<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catId = fn (string $slug) => Category::where('slug', $slug)->value('id');

        $comfortFoam = $catId('comfort-foam');
        $mattress = $catId('mattress');
        $aram = $catId('aram');
        $sleepTime = $catId('sleep-time');

        $products = [
            // Comfort Foam
            ['name' => 'Travel Bed', 'category_id' => $comfortFoam, 'price' => 1450, 'stock' => 30, 'image' => 'images/travel-bed-bag-0000-layer-8-6790b84f929ae_500x500.webp'],
            ['name' => 'Folding Foam Mattress', 'category_id' => $comfortFoam, 'price' => 3200, 'stock' => 25, 'image' => 'images/foldingfoambed1_500x500.webp'],
            ['name' => 'Comfort Foam Sofa Foam Set - Gold Plus', 'category_id' => $comfortFoam, 'price' => 8500, 'stock' => 15, 'image' => 'images/3-68c7b0dcce63b_500x500.webp'],
            ['name' => 'Comfort Sofa Foam Set - Comfort HD', 'category_id' => $comfortFoam, 'price' => 7900, 'stock' => 15, 'image' => 'images/1982_500x500.webp'],
            ['name' => 'Comfort Sofa Foam Set - Rubber Gold', 'category_id' => $comfortFoam, 'price' => 8200, 'stock' => 15, 'image' => 'images/0001-rubber-5g_500x500.webp'],
            ['name' => 'Comfort Sofa Foam Set - 3D Gold', 'category_id' => $comfortFoam, 'price' => 8600, 'stock' => 15, 'image' => 'images/3-68c7b0dcce63b_600x400.webp'],
            ['name' => 'Comfort Sofa Foam Set - Comfort2026', 'category_id' => $comfortFoam, 'price' => 8100, 'stock' => 15, 'image' => 'images/2000-gold_500x500.webp'],
            ['name' => 'Comfort Sofa Foam Set - Super', 'category_id' => $comfortFoam, 'price' => 8900, 'stock' => 15, 'image' => 'images/0001s-0003-acoustic-foam_500x500.webp'],

            // Mattress
            ['name' => 'Elegance - Euro Top Mattress', 'category_id' => $mattress, 'price' => 15500, 'stock' => 10, 'image' => 'images/elegance-thumbnail-687b8d650608e_500x500.webp'],
            ['name' => 'Spring Fairy - Spring Mattress (Regular)', 'category_id' => $mattress, 'price' => 11200, 'stock' => 12, 'image' => 'images/spring-fairy-thumbnail-687b8d7999c01_500x500.webp'],
            ['name' => 'Spring Fairy - Spring Mattress (Exclusive)', 'category_id' => $mattress, 'price' => 13800, 'stock' => 10, 'image' => 'images/spring-fairy-thumbnail-687b8d7999c01_500x500.webp'],
            ['name' => 'Ortho Care - Hard Cotton Felt Mattress', 'category_id' => $mattress, 'price' => 6400, 'stock' => 20, 'image' => 'images/orthocare-thumbnail-687b8d7055424_500x500.webp'],
            ['name' => 'Ortho Solid - Hard Rebonded Foam Mattress', 'category_id' => $mattress, 'price' => 5900, 'stock' => 20, 'image' => 'images/ortho-solid-thumbnail-687b8d6fa2da9_500x500.webp'],
            ['name' => 'Standard - Rebonded Foam Mattress', 'category_id' => $mattress, 'price' => 4800, 'stock' => 25, 'image' => 'images/standard-thumbnail-687b8d7e77be4_500x500.webp'],
            ['name' => 'Ortho Gold Mattress', 'category_id' => $mattress, 'price' => 9200, 'stock' => 14, 'image' => 'images/1-0000-layer-8_500x500.webp'],
            ['name' => 'Dream Plus - Memory Foam Mattress', 'category_id' => $mattress, 'price' => 17500, 'stock' => 8, 'image' => 'images/dreaplus-thumbnail-687b8d5daf165_500x500.webp'],
            ['name' => 'Aerolatex Soft Latex Layer Mattress', 'category_id' => $mattress, 'price' => 21000, 'stock' => 6, 'image' => 'images/aerolatex-thumbnail-687b8d5da8408_500x500.webp'],

            // Aram
            ['name' => 'Ortho Plus - Economy Felt Mattress', 'category_id' => $aram, 'price' => 5200, 'stock' => 20, 'image' => 'images/ortho-plus-thumbnail-687b8d6acbb30_500x500.webp'],
            ['name' => 'Aram Flexi - Economy Regular Mattress', 'category_id' => $aram, 'price' => 4600, 'stock' => 20, 'image' => 'images/flexi-thumbnail-687b8d6a919f5_500x500.webp'],
            ['name' => 'Aram Relax Mattress', 'category_id' => $aram, 'price' => 7100, 'stock' => 16, 'image' => 'images/relax-thumbnail-687b8d7622bcd_500x500.webp'],
            ['name' => 'Aram Relax Head Pillow With Cover', 'category_id' => $aram, 'price' => 950, 'stock' => 60, 'image' => 'images/aram-relax1_500x500.webp'],
            ['name' => 'Aram Side Pillow Bolster', 'category_id' => $aram, 'price' => 750, 'stock' => 60, 'image' => 'images/aram-bolster-38x32_500x500.webp'],
            ['name' => 'Aram Organic Cotton Head Pillow', 'category_id' => $aram, 'price' => 1100, 'stock' => 50, 'image' => 'images/aram-organic-67767e40b99a3_500x500.webp'],
            ['name' => 'Aram Fiber Head Pillow', 'category_id' => $aram, 'price' => 650, 'stock' => 60, 'image' => 'images/aram-head-pillow-67767e446ace1_500x500.webp'],
            ['name' => 'Aram Fiber Cushion', 'category_id' => $aram, 'price' => 550, 'stock' => 60, 'image' => 'images/aram-fiber-cushion2_500x500.webp'],

            // Sleep Time
            ['name' => 'Neck Pillow - Regular', 'category_id' => $sleepTime, 'price' => 480, 'stock' => 70, 'image' => 'images/smalll-neck-pillow-18-2-2020-g2_500x500.webp'],
            ['name' => 'Fiber Head Pillow', 'category_id' => $sleepTime, 'price' => 650, 'stock' => 60, 'image' => 'images/fiber-pillow-4-3-2020_500x500.webp'],
            ['name' => 'Side Pillow Bolster', 'category_id' => $sleepTime, 'price' => 750, 'stock' => 60, 'image' => 'images/bolster_500x500.webp'],
            ['name' => 'Heart Shape Valentine Pillow', 'category_id' => $sleepTime, 'price' => 550, 'stock' => 40, 'image' => 'images/heart-shape-pillow-282-29_500x500.webp'],
            ['name' => 'Executive Head Pillow', 'category_id' => $sleepTime, 'price' => 900, 'stock' => 45, 'image' => 'images/executive-pillows-4-3-2020_500x500.webp'],
            ['name' => 'Neck Pillow - Large', 'category_id' => $sleepTime, 'price' => 620, 'stock' => 45, 'image' => 'images/neck-pillow-large-1_500x500.webp'],
        ];

        foreach ($products as $product) {
            $slug = Str::slug($product['name']);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $product['name'],
                    'category_id' => $product['category_id'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image' => $product['image'],
                    'description' => $product['name'].' by CMFT.',
                    'is_active' => true,
                ]
            );
        }
    }
}
