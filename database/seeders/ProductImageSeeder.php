<?php

namespace Database\Seeders;

use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        // 1:1 relation - each product has exactly one image
        // Images are stored in storage/app/public/product-images/
        // Accessible via asset('storage/product-images/filename.jpg')
        $images = [
            [1, 'product-images/Sepatu Lari Nova.jpg'],
            [2, 'product-images/Sepatu Futsal Speeda.jpg'],
            [3, 'product-images/Running Shirt Quick Dry.jpg'],
            [4, 'product-images/Compression Pants.jpg'],
            [5, 'product-images/Baju Renang Wanita.jpg'],
            [6, 'product-images/Kacamata Renang Anti Kabut.jpg'],
            [7, 'product-images/Bola Basket Ukuran 7.jpg'],
            [8, 'product-images/Bola Futsal Ukuran 4.jpg'],
            [9, 'product-images/Shin Guard.jpg'],
            [10, 'product-images/Protector Elbow.jpg'],
            [11, 'product-images/Dumbbell Set 10kg.jpg'],
            [12, 'product-images/Treadmill Elektrik 3.5HP.webp'],
            [13, 'product-images/Yoga Mat Premium 6mm.jpg'],
            [14, 'product-images/Yoga Block EVA.jpg'],
            [15, 'product-images/Yoga Strap 2.4m.jpg'],
            [16, 'product-images/Skipping Rope Digital.jpg'],
            [17, 'product-images/Wristband Sport.jpg'],
            [18, 'product-images/Botol Minum Stainless 1L.jpg'],
            [19, 'product-images/Protein Bar (12 pcs).jpg'],
            [20, 'product-images/Isotonik Drink Powder.jpg'],
        ];

        foreach ($images as $img) {
            ProductImage::firstOrCreate(
                ['product_id' => $img[0]],
                [
                    'image_path' => $img[1],
                    'is_primary' => true,
                ]
            );
        }
    }
}
