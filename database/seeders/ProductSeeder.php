<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 20 productos aleatorios
        Product::factory()
            ->count(20)
            ->create();
            
        // Crear 2 productos inactivos
        Product::factory()
            ->inactive()
            ->count(2)
            ->create();
    }
}