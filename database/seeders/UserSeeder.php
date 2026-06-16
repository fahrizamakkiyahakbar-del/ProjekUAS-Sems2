<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@sportstore.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // Create staff user
        User::firstOrCreate(
            ['email' => 'dewi@sportstore.com'],
            [
                'name' => 'Staff Dewi',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'phone' => '081234567891',
            ]
        );

        // Create 23 customer users
        $customers = [
            ['Budi Santoso', 'budi@gmail.com', '081234567892'],
            ['Sari Indah', 'sari@gmail.com', '081234567893'],
            ['Rudi Hartono', 'rudi@gmail.com', '081234567894'],
            ['Maya Putri', 'maya@gmail.com', '081234567895'],
            ['Andi Wijaya', 'andi@gmail.com', '081234567896'],
            ['Lisa Permata', 'lisa@gmail.com', '081234567897'],
            ['Doni Pratama', 'doni@gmail.com', '081234567898'],
            ['Rina Sari', 'rina@gmail.com', '081234567899'],
            ['Fajar Nugroho', 'fajar@gmail.com', '082345678900'],
            ['Nita Anggraini', 'nita@gmail.com', '082345678901'],
            ['Hendra Kusuma', 'hendra@gmail.com', '082345678902'],
            ['Wulan Dari', 'wulan@gmail.com', '082345678903'],
            ['Yoga Aditya', 'yoga@gmail.com', '082345678904'],
            ['Tina Melati', 'tina@gmail.com', '082345678905'],
            ['Arif Rahman', 'arif@gmail.com', '082345678906'],
            ['Dina Lestari', 'dina@gmail.com', '082345678907'],
            ['Riko Maulana', 'riko@gmail.com', '082345678908'],
            ['Sinta Dewi', 'sinta@gmail.com', '082345678909'],
            ['Bagus Setiawan', 'bagus@gmail.com', '083456789010'],
            ['Citra Ayu', 'citra@gmail.com', '083456789011'],
            ['Eko Prasetyo', 'eko@gmail.com', '083456789012'],
            ['Fitri Handayani', 'fitri@gmail.com', '083456789013'],
            ['Gilang Permana', 'gilang@gmail.com', '083456789014'],
        ];

        foreach ($customers as $customer) {
            User::firstOrCreate(
                ['email' => $customer[1]],
                [
                    'name' => $customer[0],
                    'password' => Hash::make('password123'),
                    'role' => 'customer',
                    'phone' => $customer[2],
                ]
            );
        }
    }
}
