<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'product_id',
        'quantity',
        'total_amount', 
        'status',
    ];

    // RELATIONSHIP: An order belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}