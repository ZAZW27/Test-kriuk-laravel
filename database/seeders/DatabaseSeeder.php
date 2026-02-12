<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Create 20 Default Menu Items
        $menuItems = [
            ['name' => 'Nasi Goreng', 'price' => 20000, 'quantity' => 50],
            ['name' => 'Mie Goreng', 'price' => 18000, 'quantity' => 50],
            ['name' => 'Ayam Bakar', 'price' => 25000, 'quantity' => 30],
            ['name' => 'Sate Ayam', 'price' => 22000, 'quantity' => 40],
            ['name' => 'Gado-Gado', 'price' => 15000, 'quantity' => 25],
            ['name' => 'Bakso', 'price' => 15000, 'quantity' => 60],
            ['name' => 'Soto Ayam', 'price' => 17000, 'quantity' => 45],
            ['name' => 'Rendang', 'price' => 35000, 'quantity' => 20],
            ['name' => 'Opor Ayam', 'price' => 25000, 'quantity' => 20],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'quantity' => 100],
            ['name' => 'Es Jeruk', 'price' => 7000, 'quantity' => 80],
            ['name' => 'Jus Alpukat', 'price' => 12000, 'quantity' => 30],
            ['name' => 'Kopi Hitam', 'price' => 10000, 'quantity' => 50],
            ['name' => 'Teh Tarik', 'price' => 12000, 'quantity' => 40],
            ['name' => 'Martabak Manis', 'price' => 30000, 'quantity' => 15],
            ['name' => 'Pisang Goreng', 'price' => 10000, 'quantity' => 40],
            ['name' => 'Tahu Isi', 'price' => 8000, 'quantity' => 50],
            ['name' => 'Tempe Mendoan', 'price' => 8000, 'quantity' => 50],
            ['name' => 'Klepon', 'price' => 5000, 'quantity' => 60],
            ['name' => 'Es Campur', 'price' => 15000, 'quantity' => 30],
        ];

        foreach ($menuItems as $item) {
            \App\Models\Menu::create($item);
        }
    }
}
