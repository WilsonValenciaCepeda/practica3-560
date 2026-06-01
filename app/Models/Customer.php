<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Relación: Customer has many Orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    // Accessor: nombre completo
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
    
    // Accessor: email en minúsculas
    public function getNormalizedEmailAttribute()
    {
        return strtolower($this->email);
    }
}