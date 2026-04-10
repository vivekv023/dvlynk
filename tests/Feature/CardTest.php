<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
    }

    public function test_user_can_create_card(): void
    {
        $response = $this->actingAs($this->user)->post('/cards', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'designation' => 'Developer',
            'company_name' => 'Tech Corp',
            'email' => 'john@example.com',
            'phone' => '1234567890',
        ]);

        $this->assertDatabaseHas('cards', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
        ]);

        $response->assertRedirect(); // Redirects to cards.edit with success message
    }

    public function test_user_can_view_their_cards(): void
    {
        $card = Card::factory()->create(['user_id' => $this->user->id, 'first_name' => 'John']);

        $response = $this->actingAs($this->user)->get('/cards');

        $response->assertStatus(200);
        $response->assertSee('John');
    }

    public function test_user_can_update_card(): void
    {
        $card = Card::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("/cards/{$card->id}", [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'designation' => 'Designer',
            'company_name' => 'Design Co',
            'email' => 'jane@example.com',
            'phone' => '9876543210',
        ]);

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);
    }

    public function test_user_can_delete_card(): void
    {
        $card = Card::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->delete("/cards/{$card->id}");

        $this->assertDatabaseMissing('cards', ['id' => $card->id]);
    }

    public function test_user_cannot_access_other_user_card(): void
    {
        $otherUser = User::factory()->create();
        $card = Card::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->get("/cards/{$card->id}/edit");

        $response->assertStatus(403);
    }

    public function test_public_card_page_is_accessible(): void
    {
        $card = Card::factory()->create([
            'is_active' => true,
            'is_public' => true,
        ]);

        $response = $this->get("/card/{$card->slug}");

        $response->assertStatus(200);
    }

    public function test_inactive_card_is_not_accessible(): void
    {
        $card = Card::factory()->create([
            'is_active' => false,
            'is_public' => true,
        ]);

        $response = $this->get("/card/{$card->slug}");

        $response->assertStatus(404);
    }

    public function test_private_card_is_not_accessible(): void
    {
        $card = Card::factory()->create([
            'is_active' => true,
            'is_public' => false,
        ]);

        $response = $this->get("/card/{$card->slug}");

        $response->assertStatus(403);
    }

    public function test_card_view_increments_views_count(): void
    {
        $card = Card::factory()->create([
            'is_active' => true,
            'is_public' => true,
            'views_count' => 0,
        ]);

        $this->get("/card/{$card->slug}");

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'views_count' => 1,
        ]);
    }
}
