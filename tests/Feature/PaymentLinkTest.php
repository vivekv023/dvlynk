<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\PaymentLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentLinkTest extends TestCase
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

    public function test_user_can_create_payment_link(): void
    {
        $response = $this->actingAs($this->user)->post('/payment-links', [
            'card_id' => $this->card->id,
            'title' => 'Consultation Fee',
            'amount' => 100.00,
            'currency' => 'INR',
            'payment_type' => 'upi',
            'upi_id' => 'test@upi',
            'description' => '30 min consultation',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('payment_links', [
            'card_id' => $this->card->id,
            'title' => 'Consultation Fee',
            'amount' => 100.00,
        ]);
    }

    public function test_payment_link_requires_valid_data(): void
    {
        $response = $this->actingAs($this->user)->post('/payment-links', [
            'card_id' => $this->card->id,
            'title' => '',
            'amount' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'amount']);
    }

    public function test_user_can_view_payment_links(): void
    {
        PaymentLink::factory()->count(3)->create(['card_id' => $this->card->id]);

        $response = $this->actingAs($this->user)->get('/payment-links');

        $response->assertStatus(200);
    }

    public function test_user_can_toggle_payment_link(): void
    {
        $paymentLink = PaymentLink::factory()->create([
            'card_id' => $this->card->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->post("/payment-links/{$paymentLink->id}/toggle");

        $this->assertDatabaseHas('payment_links', [
            'id' => $paymentLink->id,
            'is_active' => false,
        ]);
    }

    public function test_user_can_delete_payment_link(): void
    {
        $paymentLink = PaymentLink::factory()->create(['card_id' => $this->card->id]);

        $response = $this->actingAs($this->user)->delete("/payment-links/{$paymentLink->id}");

        $this->assertDatabaseMissing('payment_links', ['id' => $paymentLink->id]);
    }

    public function test_user_cannot_access_other_user_payment_link(): void
    {
        $otherUser = User::factory()->create();
        $otherCard = Card::factory()->create(['user_id' => $otherUser->id]);
        $paymentLink = PaymentLink::factory()->create(['card_id' => $otherCard->id]);

        $response = $this->actingAs($this->user)->delete("/payment-links/{$paymentLink->id}");

        $response->assertStatus(403);
    }
}
