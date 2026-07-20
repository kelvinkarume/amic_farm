<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'vaccine_name',
        'price',         // ✅ FIXED: Added missing price field so it saves correctly
        'date_given',
        'next_due',
        'image',
        'notes',
    ];

    // ✅ Cast dates to Carbon objects so ->format() works
    protected $casts = [
        'date_given' => 'date',
        'next_due' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationship to Product (chick/chicken)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}