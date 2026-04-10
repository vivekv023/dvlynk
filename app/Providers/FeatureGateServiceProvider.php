<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use App\Services\FeatureAccessService;

class FeatureGateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::if('feature', function ($featureSlug) {
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            $featureService = new FeatureAccessService($user);
            return $featureService->hasAccess($featureSlug);
        });

        Blade::if('plan', function ($planName) {
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            $currentPlan = $user->current_plan;
            if (!$currentPlan) {
                return $planName === 'free';
            }
            
            $planHierarchy = ['free' => 0, 'pro' => 1, 'business' => 2];
            $userPlanLevel = $planHierarchy[$currentPlan->slug] ?? 0;
            $requiredLevel = $planHierarchy[$planName] ?? 0;
            
            return $userPlanLevel >= $requiredLevel;
        });

        Blade::if('hasanyfeature', function ($featureSlugs) {
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            $featureService = new FeatureAccessService($user);
            foreach (explode(',', $featureSlugs) as $slug) {
                if ($featureService->hasAccess(trim($slug))) {
                    return true;
                }
            }
            return false;
        });
    }
}
