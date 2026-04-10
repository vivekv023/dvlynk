<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(true);
            $table->integer('pro_plan_referrals_required')->default(10);
            $table->integer('premium_plan_referrals_required')->default(50);
            $table->string('pro_plan_name')->default('Pro');
            $table->string('premium_plan_name')->default('Premium');
            $table->boolean('auto_upgrade_enabled')->default(true);
            $table->text('terms_conditions')->nullable();
            $table->timestamps();
        });
        
        DB::table('referral_settings')->insert([
            'is_enabled' => true,
            'pro_plan_referrals_required' => 10,
            'premium_plan_referrals_required' => 50,
            'pro_plan_name' => 'Pro',
            'premium_plan_name' => 'Premium',
            'auto_upgrade_enabled' => true,
            'terms_conditions' => 'Refer new users to earn free plan upgrades. Pro Plan requires 10 paid referrals. Premium Plan requires 50 total successful referrals.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_settings');
    }
};
