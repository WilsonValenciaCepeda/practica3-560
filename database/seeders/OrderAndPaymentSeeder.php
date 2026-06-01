<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\Product;

class OrderAndPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $products = Product::where('active', true)->get();
        
        // Crear 15 pedidos
        for ($i = 0; $i < 15; $i++) {
            $customer = $customers->random();
            $status = $this->getRandomStatus();
            
            // Crear el pedido
            $order = Order::create([
                'customer_id' => $customer->id,
                'status' => $status,
                'total' => 0, // Temporal, se actualizará
                'notes' => "Pedido #" . ($i + 1),
                'ordered_at' => now()->subDays(rand(1, 30))
            ]);
            
            // Agregar entre 1 y 5 productos al pedido
            $orderTotal = 0;
            $numItems = rand(1, 5);
            $selectedProducts = $products->random($numItems);
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $subtotal = $quantity * $unitPrice;
                $orderTotal += $subtotal;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice
                ]);
            }
            
            // Actualizar el total del pedido
            $order->update(['total' => $orderTotal]);
            
            // Crear pago para pedidos que no están cancelados
            if ($status !== 'cancelled') {
                $paymentStatus = $status === 'completed' ? 'completed' : 'pending';
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $orderTotal,
                    'method' => $this->getRandomPaymentMethod(),
                    'status' => $paymentStatus,
                    'paid_at' => $paymentStatus === 'completed' ? now()->subDays(rand(0, 5)) : null
                ]);
            }
        }
    }
    
    private function getRandomStatus()
    {
        $statuses = ['pending', 'processing', 'completed', 'cancelled'];
        $weights = [30, 25, 35, 10]; // Porcentajes: 30% pending, 25% processing, 35% completed, 10% cancelled
        
        $rand = rand(1, 100);
        $cumulative = 0;
        foreach ($statuses as $index => $status) {
            $cumulative += $weights[$index];
            if ($rand <= $cumulative) {
                return $status;
            }
        }
        return 'pending';
    }
    
    private function getRandomPaymentMethod()
    {
        $methods = ['credit_card', 'debit_card', 'paypal', 'cash'];
        return $methods[array_rand($methods)];
    }
}