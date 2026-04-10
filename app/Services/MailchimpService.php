<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Card;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MailchimpService
{
    protected ?string $apiKey;
    protected ?string $serverPrefix;
    protected string $defaultListId;

    public function __construct()
    {
        $this->apiKey = config('services.mailchimp.api_key');
        $this->serverPrefix = config('services.mailchimp.server_prefix');
        $this->defaultListId = config('services.mailchimp.list_id');
    }

    protected function getBaseUrl(): string
    {
        return "https://{$this->serverPrefix}.api.mailchimp.com/3.0";
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode('anystring:' . $this->apiKey),
            'Content-Type' => 'application/json',
        ];
    }

    public function addSubscriber(string $email, array $mergeFields = [], ?string $listId = null): array
    {
        if (empty($this->apiKey) || empty($this->serverPrefix)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        $listId = $listId ?: $this->defaultListId;
        
        if (empty($listId)) {
            return [
                'success' => false,
                'message' => 'No mailing list configured',
            ];
        }

        $subscriberHash = md5(strtolower($email));

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->put("{$this->getBaseUrl()}/lists/{$listId}/members/{$subscriberHash}", [
                    'email_address' => $email,
                    'status_if_new' => 'subscribed',
                    'merge_fields' => $mergeFields,
                    'tags' => ['Digital VCard Lead'],
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Subscriber added successfully',
                    'subscriber_hash' => $subscriberHash,
                ];
            }

            $error = $response->json();
            Log::error('Mailchimp add subscriber failed: ' . json_encode($error));
            
            return [
                'success' => false,
                'message' => $error['detail'] ?? 'Failed to add subscriber',
            ];
        } catch (\Exception $e) {
            Log::error('Mailchimp error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function addLeadAsSubscriber(Lead $lead, ?string $listId = null): array
    {
        $mergeFields = [
            'FNAME' => explode(' ', $lead->name)[0] ?? '',
            'LNAME' => implode(' ', array_slice(explode(' ', $lead->name), 1)) ?? '',
            'PHONE' => $lead->phone ?? '',
            'SOURCE' => $lead->source ?? 'Digital VCard',
            'SCORE' => $lead->score ?? 0,
        ];

        return $this->addSubscriber($lead->email, $mergeFields, $listId);
    }

    public function addCardOwnerAsSubscriber(Card $card, ?string $listId = null): array
    {
        if (!$card->email) {
            return [
                'success' => false,
                'message' => 'Card owner has no email',
            ];
        }

        $mergeFields = [
            'FNAME' => $card->first_name,
            'LNAME' => $card->last_name ?? '',
            'PHONE' => $card->phone ?? '',
            'COMPANY' => $card->company_name ?? '',
            'CARDURL' => $card->getPublicUrlAttribute(),
        ];

        return $this->addSubscriber($card->email, $mergeFields, $listId);
    }

    public function addToCampaign(string $email, string $campaignId): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->post("{$this->getBaseUrl()}/campaigns/{$campaignId}/actions/recipients", [
                    'options' => [
                        'list_id' => $this->defaultListId,
                        'segment_text' => 'Add subscribers',
                    ],
                ]);

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Added to campaign' : 'Failed to add to campaign',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createCampaign(string $subject, string $fromName, string $replyTo, ?string $listId = null): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        $listId = $listId ?: $this->defaultListId;

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->post("{$this->getBaseUrl()}/campaigns", [
                    'type' => 'regular',
                    'recipients' => [
                        'list_id' => $listId,
                    ],
                    'settings' => [
                        'subject_line' => $subject,
                        'from_name' => $fromName,
                        'reply_to' => $replyTo,
                    ],
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'campaign_id' => $response->json('id'),
                    'message' => 'Campaign created',
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to create campaign',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function sendCampaign(string $campaignId): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->post("{$this->getBaseUrl()}/campaigns/{$campaignId}/actions/send");

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Campaign sent' : 'Failed to send campaign',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function getLists(): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
                'lists' => [],
            ];
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->getBaseUrl()}/lists");

            if ($response->successful()) {
                $lists = collect($response->json('lists'))->map(function ($list) {
                    return [
                        'id' => $list['id'],
                        'name' => $list['name'],
                        'member_count' => $list['stats']['member_count'],
                    ];
                })->toArray();

                return [
                    'success' => true,
                    'lists' => $lists,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch lists',
                'lists' => [],
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'lists' => [],
            ];
        }
    }

    public function getConnectionStatus(): array
    {
        if (empty($this->apiKey) || empty($this->serverPrefix)) {
            return [
                'connected' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->getBaseUrl()}/ping");

            if ($response->successful()) {
                return [
                    'connected' => true,
                    'message' => 'Connected to Mailchimp',
                    'health_status' => $response->json('health_status'),
                ];
            }

            return [
                'connected' => false,
                'message' => 'Connection failed',
            ];
        } catch (\Exception $e) {
            return [
                'connected' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function removeSubscriber(string $email, ?string $listId = null): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'Mailchimp not configured',
            ];
        }

        $listId = $listId ?: $this->defaultListId;
        $subscriberHash = md5(strtolower($email));

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->post("{$this->getBaseUrl()}/lists/{$listId}/members/{$subscriberHash}/actions/delete-permanent", []);

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Subscriber removed' : 'Failed to remove subscriber',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
