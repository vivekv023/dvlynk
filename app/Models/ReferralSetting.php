<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralSetting extends Model
{
    protected $table = 'referral_settings';

    protected $fillable = [
        'is_enabled',
        'pro_plan_referrals_required',
        'premium_plan_referrals_required',
        'pro_plan_name',
        'premium_plan_name',
        'auto_upgrade_enabled',
        'terms_conditions',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'auto_upgrade_enabled' => 'boolean',
        'pro_plan_referrals_required' => 'integer',
        'premium_plan_referrals_required' => 'integer',
    ];

    public static function getSettings(): self
    {
        return self::first() ?? new self([
            'is_enabled' => true,
            'pro_plan_referrals_required' => 10,
            'premium_plan_referrals_required' => 50,
            'pro_plan_name' => 'Pro',
            'premium_plan_name' => 'Premium',
            'auto_upgrade_enabled' => true,
        ]);
    }

    public function isEnabled(): bool
    {
        return $this->is_enabled;
    }

    public function isAutoUpgradeEnabled(): bool
    {
        return $this->auto_upgrade_enabled;
    }
}
