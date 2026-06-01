<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\Customer;

class OrderFactory extends Factory
{
    protected $model = Order::class;
    
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'status' => $this->faker->randomElement(['pending', 'processing', 'completed', 'cancelled']),
            'total' => 0, // Se calculará después en el seeder
            'notes' => $this->faker->optional()->sentence(),
            'ordered_at' => $this->faker->dateTimeBetween('-30 days', 'now')
        ];
    }
}