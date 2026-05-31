<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            ['name' => 'Laptop Gamer Pro', 'price' => 1200.50, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Monitor UltraWide 34"', 'price' => 450.00, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Teclado Mecánico RGB', 'price' => 85.99, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mouse Inalámbrico Ergonómico', 'price' => 45.50, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Auriculares con Cancelación de Ruido', 'price' => 150.00, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
