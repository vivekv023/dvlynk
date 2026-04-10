<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('button_text', 50)->default('Join Now');
            $table->string('button_url', 255)->nullable();
            $table->enum('position', ['top', 'middle', 'bottom', 'popup'])->default('top');
            $table->enum('status', ['active', 'inactive', 'scheduled'])->default('active');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('show_on_registration')->default(true);
            $table->boolean('show_on_landing')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
            
            $table->index('status');
            $table->index(['starts_at', 'ends_at']);
        });
        
        DB::table('referral_offers')->insert([
            'title' => 'Join & Get Exclusive Benefits!',
            'description' => 'Sign up today and unlock premium features. Refer friends to upgrade your plan for FREE!',
            'button_text' => 'Get Started',
            'position' => 'top',
            'status' => 'active',
            'show_on_registration' => true,
            'show_on_landing' => true,
            'display_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_offers');
    }
};
