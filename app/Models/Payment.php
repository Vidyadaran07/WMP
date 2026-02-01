<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'bill_id',
        'payment_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'amount',
        'status',
        'payment_method',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user who made the payment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the bill associated with this payment
     */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}
