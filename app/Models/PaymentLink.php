<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentLink extends Model
{
    use HasFactory;
    protected $fillable = [
        'card_id',
        'title',
        'amount',
        'currency',
        'description',
        'payment_type',
        'upi_id',
        'stripe_link',
        'razorpay_link',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function getAmountFormattedAttribute(): string
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }
}
