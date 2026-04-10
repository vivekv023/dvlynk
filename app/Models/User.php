<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'avatar',
        'company',
        'is_admin',
        'is_active',
        'referred_by',
        'ai_provider',
        'ai_api_key',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getAiApiKeyDecryptedAttribute(): ?string
    {
        if (!$this->ai_api_key) {
            return null;
        }
        
        try {
            return decrypt($this->ai_api_key);
        } catch (\Exception $e) {
            return $this->ai_api_key;
        }
    }

    public function hasAiConfigured(): bool
    {
        return !empty($this->ai_api_key);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'active_subscription_id');
    }

    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referralCode(): HasOne
    {
        return $this->hasOne(ReferralCode::class);
    }

    public function referralRecords(): HasMany
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function getReferralStatsAttribute(): array
    {
        $settings = ReferralSetting::getSettings();
        
        $totalReferrals = $this->referralRecords()->whereIn('status', ['registered', 'paid', 'upgraded'])->count();
        $paidReferrals = $this->referralRecords()->where('status', 'paid')->count();
        
        $proProgress = min(100, ($paidReferrals / $settings->pro_plan_referrals_required) * 100);
        $premiumProgress = min(100, ($totalReferrals / $settings->premium_plan_referrals_required) * 100);
        
        $canClaimPro = $paidReferrals >= $settings->pro_plan_referrals_required;
        $canClaimPremium = $totalReferrals >= $settings->premium_plan_referrals_required;
        
        return [
            'total_referrals' => $totalReferrals,
            'paid_referrals' => $paidReferrals,
            'pro_referrals_required' => $settings->pro_plan_referrals_required,
            'premium_referrals_required' => $settings->premium_plan_referrals_required,
            'pro_remaining' => max(0, $settings->pro_plan_referrals_required - $paidReferrals),
            'premium_remaining' => max(0, $settings->premium_plan_referrals_required - $totalReferrals),
            'pro_progress' => $proProgress,
            'premium_progress' => $premiumProgress,
            'can_claim_pro' => $canClaimPro,
            'can_claim_premium' => $canClaimPremium,
            'pro_plan_name' => $settings->pro_plan_name,
            'premium_plan_name' => $settings->premium_plan_name,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscriptions()
            ->whereIn('status', ['active', 'trialing'])
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->exists();
    }

    public function getCurrentPlanAttribute(): ?Plan
    {
        $subscription = $this->subscriptions()
            ->whereIn('status', ['active', 'trialing'])
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->first();

        return $subscription?->plan;
    }

    public function canCreateCard(): bool
    {
        $plan = $this->current_plan;
        
        if (!$plan) {
            return $this->cards()->count() < 1;
        }

        if ($plan->cards_limit < 0) {
            return true;
        }

        return $this->cards()->count() < $plan->cards_limit;
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4f46e5&color=fff';
    }
}
