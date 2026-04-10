<?php

namespace App\Providers;

use App\Models\ReferralOffer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.navigation', 'welcome', 'layouts.guest'], function ($view) {
            $activeTopOffer = ReferralOffer::active()
                ->byPosition('top')
                ->ordered()
                ->first();

            $view->with('activeTopOffer', $activeTopOffer);
        });
    }
}
