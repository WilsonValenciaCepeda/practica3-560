<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrónica', 'slug' => 'electronica', 'description' => 'Dispositivos electrónicos y gadgets'],
            ['name' => 'Ropa', 'slug' => 'ropa', 'description' => 'Prendas de vestir para toda la familia'],
            ['name' => 'Alimentos', 'slug' => 'alimentos', 'description' => 'Productos alimenticios y bebidas'],
            ['name' => 'Hogar', 'slug' => 'hogar', 'description' => 'Artículos para el hogar y decoración'],
            ['name' => 'Deportes', 'slug' => 'deportes', 'description' => 'Equipo deportivo y accesorios']
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}