<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id', // add if payments link directly to a product
        'name',
        'payment_image',
        'amount',
        'shipment_address',
        'status',
        'transaction_id',
        'order_reference',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'verified' => 'Verified',
        'completed' => 'Completed',
        'rejected' => 'Rejected',
    ];

    /**
     * Get the user who made the payment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the orders associated with this payment
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Optional: If payment links directly to a product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get formatted status
     */
    public function getFormattedStatusAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute(): string
    {
        return '₱' . number_format($this->amount, 2);
    }

    /**
     * Get all products through orders
     */
    public function productsThroughOrders()
    {
        return $this->hasManyThrough(Product::class, Order::class, 'payment_id', 'id', 'id', 'product_id');
    }
}
