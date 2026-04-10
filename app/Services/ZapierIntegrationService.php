<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Card;
use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZapierIntegrationService
{
    protected string $webhookUrl;
    protected string $triggerEvent;

    public function __construct()
    {
        // This will be configured per-user via the UI
    }

    public function setWebhookUrl(string $url): self
    {
        $this->webhookUrl = $url;
        return $this;
    }

    public function setTriggerEvent(string $event): self
    {
        $this->triggerEvent = $event;
        return $this;
    }

    public function triggerNewLead(Card $card, Lead $lead): bool
    {
        return $this->send([
            'event' => 'new_lead',
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'lead' => [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'message' => $lead->message,
                    'source' => $lead->source,
                    'score' => $lead->score,
                    'created_at' => $lead->created_at->toIso8601String(),
                ],
                'card' => [
                    'id' => $card->id,
                    'name' => $card->full_name,
                    'slug' => $card->slug,
                    'designation' => $card->designation,
                    'company' => $card->company_name,
                ],
            ],
        ]);
    }

    public function triggerNewAppointment(Card $card, Appointment $appointment): bool
    {
        return $this->send([
            'event' => 'new_appointment',
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'appointment' => [
                    'id' => $appointment->id,
                    'name' => $appointment->name,
                    'email' => $appointment->email,
                    'phone' => $appointment->phone,
                    'date' => $appointment->date,
                    'time' => $appointment->time,
                    'notes' => $appointment->notes,
                    'created_at' => $appointment->created_at->toIso8601String(),
                ],
                'card' => [
                    'id' => $card->id,
                    'name' => $card->full_name,
                    'slug' => $card->slug,
                ],
            ],
        ]);
    }

    public function triggerCardView(Card $card, array $viewData = []): bool
    {
        return $this->send([
            'event' => 'card_view',
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'card' => [
                    'id' => $card->id,
                    'name' => $card->full_name,
                    'slug' => $card->slug,
                ],
                'view' => $viewData,
            ],
        ]);
    }

    protected function send(array $payload): bool
    {
        if (empty($this->webhookUrl)) {
            Log::info('Zapier webhook (mock): ' . json_encode($payload));
            return true;
        }

        try {
            $response = Http::timeout(30)->post($this->webhookUrl, $payload);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Zapier webhook failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function getAvailableTriggers(): array
    {
        return [
            'new_lead' => 'New Lead',
            'new_appointment' => 'New Appointment',
            'card_view' => 'Card View',
            'card_created' => 'Card Created',
            'card_updated' => 'Card Updated',
        ];
    }

    public static function getZapierHelpUrl(): string
    {
        return 'https://zapier.com/apps/webhook';
    }
}
