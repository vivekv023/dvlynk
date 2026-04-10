<?php

namespace App\Services;

use App\Models\Referral;
use App\Models\ReferralSetting;
use App\Models\ReferralCode;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Plan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReferralService
{
    public static function getOrCreateReferralCode(User $user): ReferralCode
    {
        $code = $user->referralCode;
        
        if (!$code) {
            $code = ReferralCode::create([
                'user_id' => $user->id,
                'code' => ReferralCode::generateCode(),
                'is_active' => true,
            ]);
        }
        
        return $code;
    }

    public static function processReferral(User $referrer, User $referee, string $code): ?Referral
    {
        $settings = ReferralSetting::getSettings();
        
        if (!$settings->isEnabled()) {
            return null;
        }
        
        $referralCode = ReferralCode::where('code', $code)->first();
        
        if (!$referralCode || $referralCode->user_id === $referee->id) {
            return null;
        }
        
        $existingReferral = Referral::where('referee_id', $referee->id)->first();
        
        if ($existingReferral) {
            return $existingReferral;
        }
        
        $referral = Referral::create([
            'referrer_id' => $referralCode->user_id,
            'referee_id' => $referee->id,
            'referral_code' => $code,
            'status' => 'pending',
        ]);
        
        return $referral;
    }

    public static function markReferralAsRegistered(Referral $referral): void
    {
        $referral->update([
            'status' => 'registered',
            'registered_at' => now(),
        ]);
    }

    public static function markReferralAsPaid(Referral $referral, float $subscriptionValue = 0): void
    {
        $referral->markAsPaid($subscriptionValue);
        
        self::checkAndApplyRewards($referral->referrer);
    }

    public static function checkAndApplyRewards(User $user): array
    {
        $settings = ReferralSetting::getSettings();
        $rewards = [];
        
        $totalReferrals = $user->referralRecords()
            ->whereIn('status', ['registered', 'paid', 'upgraded'])
            ->count();
        
        $paidReferrals = $user->referralRecords()
            ->where('status', 'paid')
            ->count();
        
        if ($paidReferrals >= $settings->pro_plan_referrals_required && $user->current_plan?->name !== $settings->pro_plan_name) {
            $proPlan = Plan::where('name', $settings->pro_plan_name)->first();
            
            if ($proPlan && $settings->auto_upgrade_enabled) {
                $rewards['pro_upgraded'] = self::upgradeUserPlan($user, $proPlan, 'Pro Plan (Referral Reward)');
            }
        }
        
        if ($totalReferrals >= $settings->premium_plan_referrals_required && $user->current_plan?->name !== $settings->premium_plan_name) {
            $premiumPlan = Plan::where('name', $settings->premium_plan_name)->first();
            
            if ($premiumPlan && $settings->auto_upgrade_enabled) {
                $rewards['premium_upgraded'] = self::upgradeUserPlan($user, $premiumPlan, 'Premium Plan (Referral Reward)');
            }
        }
        
        return $rewards;
    }

    public static function upgradeUserPlan(User $user, Plan $plan, string $reason = 'Referral Reward'): bool
    {
        try {
            DB::beginTransaction();
            
            $subscription = $user->subscriptions()
                ->whereIn('status', ['active', 'trialing'])
                ->first();
            
            if ($subscription) {
                $subscription->update([
                    'status' => 'cancelled',
                    'ends_at' => now(),
                ]);
            }
            
            $newSubscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => null,
                'payment_method' => 'referral_reward',
                'amount' => 0,
                'transaction_id' => 'REF-' . strtoupper(uniqid()),
                'is_trial' => false,
                'metadata' => json_encode(['reason' => $reason]),
            ]);
            
            $user->update(['active_subscription_id' => $newSubscription->id]);
            
            $user->referralRecords()
                ->where('status', 'paid')
                ->update(['status' => 'upgraded']);
            
            Log::info('User upgraded via referral', [
                'user_id' => $user->id,
                'plan' => $plan->name,
                'reason' => $reason,
            ]);
            
            DB::commit();
            
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Referral upgrade failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public static function getReferralStats(User $user): array
    {
        $settings = ReferralSetting::getSettings();
        
        return [
            'total_referrals' => $user->referralRecords()->count(),
            'successful_referrals' => $user->referralRecords()
                ->whereIn('status', ['registered', 'paid', 'upgraded'])
                ->count(),
            'paid_referrals' => $user->referralRecords()
                ->where('status', 'paid')
                ->count(),
            'pro_progress' => min(100, (
                $user->referralRecords()->where('status', 'paid')->count() / $settings->pro_plan_referrals_required
            ) * 100),
            'premium_progress' => min(100, (
                $user->referralRecords()->whereIn('status', ['registered', 'paid', 'upgraded'])->count() / $settings->premium_plan_referrals_required
            ) * 100),
            'pro_required' => $settings->pro_plan_referrals_required,
            'premium_required' => $settings->premium_plan_referrals_required,
        ];
    }
}
