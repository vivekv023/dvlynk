<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('ads_enabled')->default(false);
            $table->string('adsense_publisher_id')->nullable();
            $table->boolean('show_on_landing')->default(true);
            $table->boolean('show_on_dashboard')->default(true);
            $table->boolean('show_to_free_users_only')->default(true);
            $table->string('ad_slot_dashboard')->nullable();
            $table->string('ad_slot_landing')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_settings');
    }
};
