<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'customer_id',
        'status',
        'total',
        'notes',
        'ordered_at'
    ];
    
    protected $casts = [
        'total' => 'decimal:2',
        'ordered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Relación: Order belongs to Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    // Relación: Order has many OrderItems
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Relación: Order has one Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
    // Accessor: estado legible en español
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pendiente',
            'processing' => 'Procesando',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado'
        ];
        return $labels[$this->status] ?? $this->status;
    }
    
    // Accessor: total formateado
    public function getFormattedTotalAttribute()
    {
        return 'Bs. ' . number_format($this->total, 2);
    }
}