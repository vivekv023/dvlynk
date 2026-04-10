<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LeadTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Card $card;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->card = Card::factory()->create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'is_public' => true,
        ]);
    }

    public function test_visitor_can_submit_lead(): void
    {
        Notification::fake();

        $response = $this->post("/card/{$this->card->slug}/lead", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'message' => 'Interested in your services',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'card_id' => $this->card->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'new',
        ]);
    }

    public function test_lead_requires_name_and_email(): void
    {
        $response = $this->post("/card/{$this->card->slug}/lead", [
            'name' => '',
            'email' => 'invalid-email',
        ]);

        $response->assertSessionHasErrors(['name', 'email']);
    }

    public function test_user_can_view_leads(): void
    {
        Lead::factory()->count(5)->create(['card_id' => $this->card->id]);

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_lead_tracks_source(): void
    {
        $this->post("/card/{$this->card->slug}/lead?source=qr", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->assertDatabaseHas('leads', [
            'source' => 'qr',
        ]);
    }
}
