<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

class Category extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'slug',
        'description'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Relación: Category has many Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    // Accessor: nombre formateado para mostrar
    public function getFormattedNameAttribute()
    {
        return ucfirst($this->name);
    }
}