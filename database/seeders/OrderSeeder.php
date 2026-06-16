<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            // Order totals match the sum of items in OrderItemSeeder
            [3, 'ORD-6284A001', 'completed', 540000, 'Jl. Merdeka No. 10, Jakarta Selatan', '081234567892'],
            [4, 'ORD-6284A002', 'completed', 470000, 'Jl. Sudirman No. 15, Jakarta Pusat', '081234567893'],
            [5, 'ORD-6284A003', 'shipped', 235000, 'Jl. Thamrin No. 20, Jakarta Barat', '081234567894'],
            [6, 'ORD-6284A004', 'processing', 350000, 'Jl. Gatot Subroto No. 5, Jakarta Timur', '081234567895'],
            [7, 'ORD-6284A005', 'pending', 245000, 'Jl. Rasuna Said No. 8, Jakarta Selatan', '081234567896'],
            [3, 'ORD-6284A006', 'completed', 630000, 'Jl. Merdeka No. 10, Jakarta Selatan', '081234567892'],
            [8, 'ORD-6284A007', 'shipped', 360000, 'Jl. Casablanca No. 3, Jakarta Selatan', '081234567898'],
            [9, 'ORD-6284A008', 'pending', 315000, 'Jl. Tanah Abang No. 7, Jakarta Pusat', '081234567899'],
            [10, 'ORD-6284A009', 'completed', 385000, 'Jl. Bendungan Hilir No. 22, Jakarta Pusat', '082345678901'],
            [11, 'ORD-6284A010', 'processing', 285000, 'Jl. Kelapa Gading No. 6, Jakarta Utara', '082345678902'],
            [12, 'ORD-6284A011', 'shipped', 170000, 'Jl. Kemang No. 14, Jakarta Selatan', '082345678903'],
            [13, 'ORD-6284A012', 'completed', 75000, 'Jl. Pondok Indah No. 9, Jakarta Selatan', '082345678904'],
            [14, 'ORD-6284A013', 'processing', 470000, 'Jl. Menteng No. 11, Jakarta Pusat', '082345678905'],
            [15, 'ORD-6284A014', 'shipped', 700000, 'Jl. Cikini No. 4, Jakarta Pusat', '082345678906'],
            [16, 'ORD-6284A015', 'completed', 435000, 'Jl. Tebet No. 16, Jakarta Selatan', '082345678907'],
            [17, 'ORD-6284A016', 'pending', 450000, 'Jl. Cawang No. 8, Jakarta Timur', '082345678908'],
            [18, 'ORD-6284A017', 'completed', 455000, 'Jl. Kebayoran No. 13, Jakarta Selatan', '082345678909'],
            [19, 'ORD-6284A018', 'shipped', 270000, 'Jl. Pejaten No. 2, Jakarta Selatan', '083456789010'],
            [20, 'ORD-6284A019', 'pending', 310000, 'Jl. Pasar Baru No. 5, Jakarta Pusat', '083456789011'],
            [21, 'ORD-6284A020', 'completed', 200000, 'Jl. Ancol No. 19, Jakarta Utara', '083456789012'],
            [22, 'ORD-6284A021', 'processing', 345000, 'Jl. Rawamangun No. 7, Jakarta Timur', '083456789013'],
            [23, 'ORD-6284A022', 'cancelled', 4500000, 'Jl. Senayan No. 18, Jakarta Selatan', '082345678900'],
            [4, 'ORD-6284A023', 'completed', 225000, 'Jl. Sudirman No. 15, Jakarta Pusat', '081234567893'],
            [24, 'ORD-6284A024', 'shipped', 150000, 'Jl. Mangga Dua No. 3, Jakarta Utara', '083456789014'],
            [25, 'ORD-6284A025', 'pending', 120000, 'Jl. Green Garden No. 8, Jakarta Barat', '083456789015'],
        ];

        foreach ($orders as $o) {
            Order::firstOrCreate(
                ['order_number' => $o[1]],
                [
                    'user_id' => $o[0],
                    'status' => $o[2],
                    'total_amount' => $o[3],
                    'shipping_address' => $o[4],
                    'phone' => $o[5],
                ]
            );
        }
    }
}
