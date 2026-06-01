<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Orden correcto respetando claves foráneas
        $this->call([
            CategorySeeder::class,    // Primero: categorías
            ProductSeeder::class,     // Segundo: productos (dependen de categorías)
            CustomerSeeder::class,    // Tercero: clientes
            OrderAndPaymentSeeder::class, // Cuarto: pedidos, items y pagos
        ]);
    }
}