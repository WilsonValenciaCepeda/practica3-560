<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price'
    ];
    
    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2'
    ];
    
    // Relación: OrderItem belongs to Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    // Relación: OrderItem belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Accessor: subtotal (quantity * unit_price)
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}