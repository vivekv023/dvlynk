<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralCode extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateCode(int $length = 8): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }
        } while (self::where('code', $code)->exists());
        
        return $code;
    }

    public function getReferralLinkAttribute(): string
    {
        return url('/register?ref=' . $this->code);
    }

    public function getTotalReferralsAttribute(): int
    {
        return $this->user->referrals()->count();
    }

    public function getPaidReferralsAttribute(): int
    {
        return $this->user->referrals()->where('status', 'paid')->count();
    }

    public function getSuccessfulReferralsAttribute(): int
    {
        return $this->user->referrals()->whereIn('status', ['registered', 'paid', 'upgraded'])->count();
    }
}
