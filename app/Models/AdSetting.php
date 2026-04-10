<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'ads_enabled',
        'adsense_publisher_id',
        'show_on_landing',
        'show_on_dashboard',
        'show_to_free_users_only',
        'ad_slot_dashboard',
        'ad_slot_landing',
    ];

    protected $casts = [
        'ads_enabled' => 'boolean',
        'show_on_landing' => 'boolean',
        'show_on_dashboard' => 'boolean',
        'show_to_free_users_only' => 'boolean',
    ];

    public static function getSettings(): self
    {
        return self::first() ?? self::create([
            'ads_enabled' => false,
            'show_on_landing' => true,
            'show_on_dashboard' => true,
            'show_to_free_users_only' => true,
        ]);
    }

    public static function isAdsEnabled(): bool
    {
        return self::getSettings()->ads_enabled;
    }

    public static function shouldShowOnLanding(): bool
    {
        $settings = self::getSettings();
        return $settings->ads_enabled && $settings->show_on_landing;
    }

    public static function shouldShowOnDashboard(): bool
    {
        $settings = self::getSettings();
        return $settings->ads_enabled && $settings->show_on_dashboard;
    }
}
