<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'location',
        'payment_method',
        'tracking_code',
        'checkout_request_id',
        'mpesa_receipt_number',
        'stock_reserved',
        'paid_at',
    ];

    protected function casts(): array
    {
        return ['stock_reserved' => 'boolean', 'paid_at' => 'datetime'];
    }

    /**
     * RELATIONSHIP: An order belongs to a product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * RELATIONSHIP: An order belongs to a user (customer).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
