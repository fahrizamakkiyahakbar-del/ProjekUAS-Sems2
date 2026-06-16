<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Running Shoes (cat 1)
            ['Sepatu Lari Nova', 'Sepatu lari ringan dengan cushioning responsif untuk performa maksimal', 450000, 50, 1, 'SP-LR-001'],
            // Football Shoes (cat 3)
            ['Sepatu Futsal Speeda', 'Sepatu futsal dengan outsole anti-slip untuk grip maksimal di court', 350000, 40, 3, 'SP-FS-002'],
            // Running Apparel (cat 6)
            ['Running Shirt Quick Dry', 'Kaus running breathable dengan quick-dry technology untuk kenyamanan', 180000, 80, 6, 'AP-RS-003'],
            // Training Apparel (cat 9)
            ['Compression Pants', 'Celana compression untuk training dan recovery dengan support optimal', 250000, 60, 9, 'AP-CP-004'],
            // Swimwear (cat 17)
            ['Baju Renang Wanita', 'Baju renang wanita chlorine-resistant dengan desain sporty modern', 200000, 45, 17, 'SW-BR-005'],
            ['Kacamata Renang Anti Kabut', 'Kacamata renang anti-fog dengan UV protection untuk visibilitas optimal', 85000, 70, 17, 'SW-KR-006'],
            // Basketball Accessories (cat 14)
            ['Bola Basket Ukuran 7', 'Bola basket official size 7 dengan rubber grip untuk kontrol maksimal', 150000, 100, 14, 'AC-BB-007'],
            ['Protector Elbow', 'Protector elbow basket dengan padding EVA untuk perlindungan saat dunk', 75000, 65, 14, 'AC-PE-010'],
            // Football Accessories (cat 15)
            ['Bola Futsal Ukuran 4', 'Bola futsal official size 4 hand-stitched untuk durabilitas premium', 120000, 90, 15, 'AC-BF-008'],
            ['Shin Guard', 'Shin guard football lightweight dengan ankle protection untuk safety', 95000, 55, 15, 'AC-SG-009'],
            // Gym Equipment (cat 12)
            ['Dumbbell Set 10kg', 'Dumbbell set 10kg rubber coated anti-slip untuk latihan strength', 350000, 30, 12, 'GM-DB-011'],
            ['Treadmill Elektrik 3.5HP', 'Treadmill elektrik 3.5HP dengan LCD monitor dan program workout', 4500000, 10, 12, 'GM-TR-012'],
            // Yoga Equipment (cat 19)
            ['Yoga Mat Premium 6mm', 'Yoga mat premium 6mm anti-slip TPE material untuk stabilitas', 180000, 75, 19, 'YG-MT-013'],
            ['Yoga Block EVA', 'Yoga block EVA foam density medium untuk support posisi', 75000, 50, 19, 'YG-BK-014'],
            ['Yoga Strap 2.4m', 'Yoga strap 2.4m cotton adjustable D-ring untuk fleksibilitas', 55000, 60, 19, 'YG-ST-015'],
            // Training Accessories (cat 16)
            ['Skipping Rope Digital', 'Skipping rope digital dengan counter LCD untuk tracking workout', 120000, 45, 16, 'AC-SR-016'],
            ['Protein Bar (12 pcs)', 'Protein bar 12 pcs high-protein low-sugar untuk recovery optimal', 180000, 100, 16, 'AC-PB-019'],
            ['Isotonik Drink Powder', 'Isotonik drink powder untuk replenishment elektrolit saat workout', 65000, 150, 16, 'AC-ID-020'],
            // Running Accessories (cat 13)
            ['Wristband Sport', 'Wristband sport sweat-absorbent unisex untuk comfort saat workout', 45000, 120, 13, 'AC-WB-017'],
            ['Botol Minum Stainless 1L', 'Botol minum stainless 1L insulated double-wall untuk hidration', 95000, 85, 13, 'AC-BM-018'],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['sku' => $p[5]],
                [
                    'name' => $p[0],
                    'description' => $p[1],
                    'price' => $p[2],
                    'stock' => $p[3],
                    'category_id' => $p[4],
                ]
            );
        }
    }
}
