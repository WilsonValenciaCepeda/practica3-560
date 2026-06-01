<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Payment;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;
    
    public function definition(): array
    {
        $status = $this->faker->randomElement(['pending', 'completed', 'failed']);
        return [
            'amount' => 0, // Se asignará después
            'method' => $this->faker->randomElement(['credit_card', 'debit_card', 'paypal', 'cash']),
            'status' => $status,
            'paid_at' => $status === 'completed' ? $this->faker->dateTime() : null
        ];
    }
}