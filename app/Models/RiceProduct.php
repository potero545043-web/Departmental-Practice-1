<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_per_kg',
        'stock_quantity',
        'description',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_rice_product')
            ->withPivot(['quantity', 'price_per_kg', 'line_total'])
            ->withTimestamps();
    }
}
