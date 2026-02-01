<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    use LogsActivity;
    protected $fillable = [
        'bill_number',
        'user_id',
        'description',
        'items',
        'subtotal',
        'tax',
        'total',
        'status',
        'due_date',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get payments for this bill
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if bill is fully paid
     */
    public function isPaid()
    {
        $paidAmount = $this->payments()->where('status', 'completed')->sum('amount');
        return $paidAmount >= $this->total;
    }

    /**
     * Get remaining amount
     */
    public function getRemainingAmountAttribute()
    {
        $paidAmount = $this->payments()->where('status', 'completed')->sum('amount');
        return max(0, $this->total - $paidAmount);
    }
}
