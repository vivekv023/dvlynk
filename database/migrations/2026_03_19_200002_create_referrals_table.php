<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('referee_id')->constrained('users')->onDelete('cascade');
            $table->string('referral_code', 20);
            $table->enum('status', ['pending', 'registered', 'paid', 'upgraded'])->default('pending');
            $table->decimal('referred_user_subscription_value', 10, 2)->default(0);
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('reward_claimed_at')->nullable();
            $table->timestamps();
            
            $table->index('referrer_id');
            $table->index('referee_id');
            $table->index('status');
            $table->index('referral_code');
            
            $table->unique(['referrer_id', 'referee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
