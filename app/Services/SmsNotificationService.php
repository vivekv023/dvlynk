<?php

namespace App\Services;

use App\Models\Card;
use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsNotificationService
{
    protected ?string $apiKey;
    protected string $fromNumber;
    protected string $provider;

    public function __construct()
    {
        $this->apiKey = config('services.sms.api_key');
        $this->fromNumber = config('services.sms.from_number', '');
        $this->provider = config('services.sms.provider', 'twilio');
    }

    public function sendNewLeadNotification(Card $card, Lead $lead): bool
    {
        if (!$card->user || !$card->user->phone) {
            return false;
        }

        $message = $this->buildNewLeadMessage($card, $lead);
        return $this->send($card->user->phone, $message);
    }

    public function sendFollowUpReminder(Card $card, Lead $lead): bool
    {
        if (!$lead->phone) {
            return false;
        }

        $message = $this->buildFollowUpMessage($card, $lead);
        return $this->send($lead->phone, $message);
    }

    protected function buildNewLeadMessage(Card $card, Lead $lead): string
    {
        $parts = [
            "New lead for {$card->full_name}!",
        ];

        if ($lead->name) {
            $parts[] = "Name: {$lead->name}";
        }

        if ($lead->email) {
            $parts[] = "Email: {$lead->email}";
        }

        if ($lead->phone) {
            $parts[] = "Phone: {$lead->phone}";
        }

        if ($lead->message) {
            $message = substr($lead->message, 0, 50);
            $parts[] = "Message: {$message}" . (strlen($lead->message) > 50 ? '...' : '');
        }

        return implode("\n", $parts);
    }

    protected function buildFollowUpMessage(Card $card, Lead $lead): string
    {
        return "Hi {$lead->name}! This is a reminder to follow up with {$card->full_name}. "
            . "You can reach them at: " . ($card->phone ?? $card->email);
    }

    public function send(string $to, string $message): bool
    {
        if (empty($this->apiKey)) {
            Log::info('SMS Notification (mock): ' . $message . ' to ' . $to);
            return true;
        }

        try {
            if ($this->provider === 'twilio') {
                return $this->sendViaTwilio($to, $message);
            } elseif ($this->provider === 'vonage') {
                return $this->sendViaVonage($to, $message);
            }

            Log::warning('Unknown SMS provider: ' . $this->provider);
            return false;
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    protected function sendViaTwilio(string $to, string $message): bool
    {
        $response = Http::withBasicAuth($this->apiKey, '')
            ->post('https://api.twilio.com/2010-04-01/Accounts/' . config('services.sms.account_sid') . '/Messages.json', [
                'From' => $this->fromNumber,
                'To' => $to,
                'Body' => $message,
            ]);

        return $response->successful();
    }

    protected function sendViaVonage(string $to, string $message): bool
    {
        $response = Http::post('https://api.nexmo.com/v2/messages', [
            'api_key' => $this->apiKey,
            'api_secret' => config('services.sms.api_secret'),
            'from' => $this->fromNumber,
            'to' => $to,
            'message' => [
                'type' => 'text',
                'text' => $message,
            ],
        ]);

        return $response->successful();
    }
}
