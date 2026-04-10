<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'referrer_id',
        'referee_id',
        'referral_code',
        'status',
        'referred_user_subscription_value',
        'registered_at',
        'paid_at',
        'reward_claimed_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'paid_at' => 'datetime',
        'reward_claimed_at' => 'datetime',
        'referred_user_subscription_value' => 'decimal:2',
    ];

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referee_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function markAsPaid(float $subscriptionValue = 0): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
            'referred_user_subscription_value' => $subscriptionValue,
        ]);
    }

    public function markAsRegistered(): void
    {
        $this->update([
            'status' => 'registered',
            'registered_at' => now(),
        ]);
    }
}
