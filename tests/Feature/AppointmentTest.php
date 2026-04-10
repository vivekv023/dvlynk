<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Card;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AppointmentTest extends TestCase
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

    public function test_visitor_can_book_appointment(): void
    {
        Notification::fake();

        $response = $this->post("/card/{$this->card->slug}/appointment", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'notes' => 'Need consultation',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'card_id' => $this->card->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'pending',
        ]);
    }

    public function test_appointment_requires_valid_data(): void
    {
        $response = $this->post("/card/{$this->card->slug}/appointment", [
            'name' => '',
            'email' => 'invalid-email',
            'scheduled_at' => now()->subDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'scheduled_at']);
    }

    public function test_user_can_view_appointments(): void
    {
        Appointment::factory()->count(3)->create(['card_id' => $this->card->id]);

        $response = $this->actingAs($this->user)->get('/appointments');

        $response->assertStatus(200);
    }

    public function test_user_can_update_appointment_status(): void
    {
        $appointment = Appointment::factory()->create([
            'card_id' => $this->card->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)->put("/appointments/{$appointment->id}/status", [
            'status' => 'confirmed',
        ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_user_can_delete_appointment(): void
    {
        $appointment = Appointment::factory()->create(['card_id' => $this->card->id]);

        $response = $this->actingAs($this->user)->delete("/appointments/{$appointment->id}");

        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }
}
