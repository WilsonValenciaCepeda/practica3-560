<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'status',
        'paid_at'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Relación: Payment belongs to Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    // Accessor: método de pago legible
    public function getMethodLabelAttribute()
    {
        $methods = [
            'credit_card' => 'Tarjeta de Crédito',
            'debit_card' => 'Tarjeta de Débito',
            'paypal' => 'PayPal',
            'cash' => 'Efectivo'
        ];
        return $methods[$this->method] ?? $this->method;
    }
    
    // Accessor: estado del pago legible
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending' => 'Pendiente',
            'completed' => 'Completado',
            'failed' => 'Fallido'
        ];
        return $statuses[$this->status] ?? $this->status;
    }
}