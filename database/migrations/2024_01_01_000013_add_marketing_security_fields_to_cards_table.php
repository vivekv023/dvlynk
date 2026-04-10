<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            // Marketing & Analytics
            $table->string('facebook_pixel_id', 50)->nullable()->after('qr_scans_count');
            $table->string('google_analytics_id', 50)->nullable()->after('facebook_pixel_id');
            $table->string('seo_title', 70)->nullable()->after('google_analytics_id');
            $table->string('seo_description', 160)->nullable()->after('seo_title');
            $table->string('seo_keywords', 255)->nullable()->after('seo_description');
            
            // Card Customization
            $table->string('video_background_url')->nullable()->after('seo_keywords');
            $table->string('custom_font_family', 100)->nullable()->after('video_background_url');
            $table->string('custom_font_url')->nullable()->after('custom_font_family');
            $table->boolean('animation_enabled')->default(true)->after('custom_font_url');
            $table->string('animation_type', 50)->default('fade')->after('animation_enabled');
            
            // Security
            $table->string('password')->nullable()->after('animation_type');
            $table->boolean('password_enabled')->default(false)->after('password');
            
            // Communication
            $table->string('calendly_url')->nullable()->after('password_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn([
                'facebook_pixel_id',
                'google_analytics_id',
                'seo_title',
                'seo_description',
                'seo_keywords',
                'video_background_url',
                'custom_font_family',
                'custom_font_url',
                'animation_enabled',
                'animation_type',
                'password',
                'password_enabled',
            ]);
        });
    }
};
