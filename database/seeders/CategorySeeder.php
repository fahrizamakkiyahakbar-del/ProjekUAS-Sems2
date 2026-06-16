<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Running Shoes', 'description' => 'Sepatu lari untuk semua jenis terrain', 'icon' => 'heroicon-o-running'],
            ['name' => 'Basketball Shoes', 'description' => 'Sepatu basket dengan teknologi terdepan', 'icon' => 'heroicon-o-basketball'],
            ['name' => 'Football Shoes', 'description' => 'Sepatu football untuk performa maksimal', 'icon' => 'heroicon-o-football'],
            ['name' => 'Training Shoes', 'description' => 'Sepatu training multifungsi', 'icon' => 'heroicon-o-dumbbell'],
            ['name' => 'Casual Sneakers', 'description' => 'Sepatu casual untuk everyday style', 'icon' => 'heroicon-o-walk'],
            ['name' => 'Running Apparel', 'description' => 'Pakaian lari ringan dan breathable', 'icon' => 'heroicon-o-shirt'],
            ['name' => 'Basketball Apparel', 'description' => 'Pakaian basket profesional', 'icon' => 'heroicon-o-shirt'],
            ['name' => 'Football Apparel', 'description' => 'Pakaian football dan jersey', 'icon' => 'heroicon-o-shirt'],
            ['name' => 'Training Apparel', 'description' => 'Pakaian training dan gym wear', 'icon' => 'heroicon-o-shirt'],
            ['name' => 'Casual Apparel', 'description' => 'Pakaian casual sporty style', 'icon' => 'heroicon-o-shirt'],
            ['name' => 'Sports Bags', 'description' => 'Tas olahraga untuk gear Anda', 'icon' => 'heroicon-o-bag'],
            ['name' => 'Gym Equipment', 'description' => 'Alat gym dan fitness', 'icon' => 'heroicon-o-dumbbell'],
            ['name' => 'Running Accessories', 'description' => 'Aksesoris lari dan marathon', 'icon' => 'heroicon-o-watch'],
            ['name' => 'Basketball Accessories', 'description' => 'Aksesoris basket', 'icon' => 'heroicon-o-ball'],
            ['name' => 'Football Accessories', 'description' => 'Aksesoris football', 'icon' => 'heroicon-o-shoe'],
            ['name' => 'Training Accessories', 'description' => 'Aksesoris training dan gym', 'icon' => 'heroicon-o-watch'],
            ['name' => 'Swimwear', 'description' => 'Pakaian renang profesional', 'icon' => 'heroicon-o-swim'],
            ['name' => 'Cycling Gear', 'description' => 'Gear dan apparel cycling', 'icon' => 'heroicon-o-bike'],
            ['name' => 'Yoga Equipment', 'description' => 'Alat dan apparel yoga', 'icon' => 'heroicon-o-yoga'],
            ['name' => 'Outdoor Gear', 'description' => 'Gear outdoor dan hiking', 'icon' => 'heroicon-o-mountain'],
            ['name' => 'Badminton Equipment', 'description' => 'Alat badminton dan racket', 'icon' => 'heroicon-o-badminton'],
            ['name' => 'Volleyball Equipment', 'description' => 'Alat volleyball', 'icon' => 'heroicon-o-volleyball'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                [
                    'description' => $cat['description'],
                    'icon' => $cat['icon'],
                ]
            );
        }
    }
}
