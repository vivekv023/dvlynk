<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create plans if they don't exist
        Plan::firstOrCreate(['slug' => 'free'], [
            'name' => 'Free',
            'description' => 'Perfect for getting started',
            'price' => 0,
            'cards_limit' => 1,
            'analytics' => false,
            'custom_themes' => false,
            'crm_leads' => false,
            'priority_support' => false,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Plan::firstOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'description' => 'Best for professionals',
            'price' => 199,
            'cards_limit' => 10,
            'analytics' => true,
            'custom_themes' => true,
            'crm_leads' => true,
            'priority_support' => false,
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Plan::firstOrCreate(['slug' => 'business'], [
            'name' => 'Business',
            'description' => 'For teams and businesses',
            'price' => 499,
            'cards_limit' => -1,
            'analytics' => true,
            'custom_themes' => true,
            'crm_leads' => true,
            'priority_support' => true,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Create test users (use firstOrCreate to avoid duplicates)
        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Create Free user
        $freeUser = User::firstOrCreate(['email' => 'free@example.com'], [
            'name' => 'Free User',
            'password' => bcrypt('password'),
        ]);

        // Create Pro user
        $proUser = User::firstOrCreate(['email' => 'pro@example.com'], [
            'name' => 'Pro User',
            'password' => bcrypt('password'),
        ]);
        $proPlan = Plan::where('slug', 'pro')->first();
        if ($proPlan && !$proUser->subscriptions()->exists()) {
            $proUser->subscriptions()->create([
                'name' => 'Pro Plan',
                'plan_id' => $proPlan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addYear(),
            ]);
        }

        // Create Business user
        $businessUser = User::firstOrCreate(['email' => 'business@example.com'], [
            'name' => 'Business User',
            'password' => bcrypt('password'),
        ]);
        $businessPlan = Plan::where('slug', 'business')->first();
        if ($businessPlan && !$businessUser->subscriptions()->exists()) {
            $businessUser->subscriptions()->create([
                'name' => 'Business Plan',
                'plan_id' => $businessPlan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addYear(),
            ]);
        }

        $this->call([
            FeatureSeeder::class,
        ]);
    }
}
