<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'active'
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Relación: Product belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    // Relación: Product belongs to many Order (via OrderItem)
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'unit_price')
                    ->withTimestamps();
    }
    
    // Accessor: precio formateado (Bs. X.XX)
    public function getFormattedPriceAttribute()
    {
        return 'Bs. ' . number_format($this->price, 2);
    }
    
    // Accessor: estado del producto (Activo/Inactivo)
    public function getStatusAttribute()
    {
        return $this->active ? 'Activo' : 'Inactivo';
    }
}