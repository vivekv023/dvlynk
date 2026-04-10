<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Card;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_cards_accessible()
    {
        // Create test user
        $user = User::factory()->create();
        
        // Create Free plan and subscription
        $freePlan = Plan::first() ?? Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'price' => 0,
            'cards_limit' => 1,
            'is_active' => true,
        ]);
        
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $freePlan->id,
            'name' => 'main',
            'status' => 'active',
            'starts_at' => now(),
        ]);
        
        // Test dashboard
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        
        // Test cards
        $response2 = $this->actingAs($user)->get('/cards');
        $response2->assertStatus(200);
        
        $this->assertTrue(true);
    }
}
