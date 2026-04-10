<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Card;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmIntegrationService
{
    protected string $provider;
    protected ?string $apiKey;
    protected ?string $apiSecret;
    protected ?string $subdomain;

    public function __construct()
    {
        $this->provider = config('services.crm.provider', 'none');
        $this->apiKey = config('services.crm.api_key');
        $this->apiSecret = config('services.crm.api_secret');
        $this->subdomain = config('services.crm.subdomain');
    }

    public function syncLead(Lead $lead, Card $card): array
    {
        if ($this->provider === 'none' || empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'CRM not configured',
            ];
        }

        $leadData = $this->formatLeadData($lead, $card);

        try {
            return match($this->provider) {
                'hubspot' => $this->syncToHubSpot($leadData),
                'salesforce' => $this->syncToSalesforce($leadData),
                'pipedrive' => $this->syncToPipedrive($leadData),
                default => ['success' => false, 'message' => 'Unknown CRM provider']
            };
        } catch (\Exception $e) {
            Log::error('CRM sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    protected function formatLeadData(Lead $lead, Card $card): array
    {
        return [
            'first_name' => explode(' ', $lead->name)[0] ?? '',
            'last_name' => implode(' ', array_slice(explode(' ', $lead->name), 1)) ?? '',
            'email' => $lead->email,
            'phone' => $lead->phone,
            'message' => $lead->message,
            'source' => $lead->source,
            'score' => $lead->score,
            'status' => $lead->status,
            'card_name' => $card->full_name,
            'card_url' => $card->getPublicUrlAttribute(),
            'company' => $card->company_name,
        ];
    }

    protected function syncToHubSpot(array $leadData): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.hubapi.com/crm/v3/objects/contacts', [
            'properties' => [
                'email' => $leadData['email'],
                'firstname' => $leadData['first_name'],
                'lastname' => $leadData['last_name'],
                'phone' => $leadData['phone'],
                'company' => $leadData['company'],
                'message' => $leadData['message'],
                'lead_source' => 'Digital VCard',
                'lead_score' => $leadData['score'],
            ],
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'crm_id' => $response->json('id'),
                'message' => 'Lead synced to HubSpot',
            ];
        }

        Log::error('HubSpot sync failed: ' . $response->body());
        return [
            'success' => false,
            'message' => 'Failed to sync to HubSpot',
        ];
    }

    protected function syncToSalesforce(array $leadData): array
    {
        $instanceUrl = $this->subdomain ?: 'login.salesforce.com';
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post("https://{$instanceUrl}/services/data/v58.0/sobjects/Lead", [
            'FirstName' => $leadData['first_name'],
            'LastName' => $leadData['last_name'],
            'Email' => $leadData['email'],
            'Phone' => $leadData['phone'],
            'Company' => $leadData['company'] ?: 'Individual',
            'Description' => $leadData['message'],
            'LeadSource' => 'Digital VCard',
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'crm_id' => $response->json('id'),
                'message' => 'Lead synced to Salesforce',
            ];
        }

        Log::error('Salesforce sync failed: ' . $response->body());
        return [
            'success' => false,
            'message' => 'Failed to sync to Salesforce',
        ];
    }

    protected function syncToPipedrive(array $leadData): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.pipedrive.com/v1/persons', [
            'name' => $leadData['first_name'] . ' ' . $leadData['last_name'],
            'email' => $leadData['email'],
            'phone' => $leadData['phone'],
            'org_name' => $leadData['company'],
            'note' => $leadData['message'],
        ]);

        if ($response->successful()) {
            $personId = $response->json('data.id');
            
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.pipedrive.com/v1/leads', [
                'person_id' => $personId,
                'title' => 'Lead from ' . $leadData['card_name'],
                'lead_value' => $leadData['score'],
            ]);

            return [
                'success' => true,
                'crm_id' => $personId,
                'message' => 'Lead synced to Pipedrive',
            ];
        }

        Log::error('Pipedrive sync failed: ' . $response->body());
        return [
            'success' => false,
            'message' => 'Failed to sync to Pipedrive',
        ];
    }

    public function getConnectionStatus(): array
    {
        if ($this->provider === 'none' || empty($this->apiKey)) {
            return [
                'connected' => false,
                'provider' => 'none',
                'message' => 'No CRM configured',
            ];
        }

        try {
            return match($this->provider) {
                'hubspot' => $this->checkHubSpotConnection(),
                'salesforce' => $this->checkSalesforceConnection(),
                'pipedrive' => $this->checkPipedriveConnection(),
                default => ['connected' => false, 'message' => 'Unknown provider']
            };
        } catch (\Exception $e) {
            return [
                'connected' => false,
                'provider' => $this->provider,
                'message' => $e->getMessage(),
            ];
        }
    }

    protected function checkHubSpotConnection(): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get('https://api.hubapi.com/crm/v3/objects/contacts');

        return [
            'connected' => $response->successful(),
            'provider' => 'hubspot',
            'message' => $response->successful() ? 'Connected to HubSpot' : 'Connection failed',
        ];
    }

    protected function checkSalesforceConnection(): array
    {
        $instanceUrl = $this->subdomain ?: 'login.salesforce.com';
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get("https://{$instanceUrl}/services/data/v58.0/");

        return [
            'connected' => $response->successful(),
            'provider' => 'salesforce',
            'message' => $response->successful() ? 'Connected to Salesforce' : 'Connection failed',
        ];
    }

    protected function checkPipedriveConnection(): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get('https://api.pipedrive.com/v1/users/me');

        return [
            'connected' => $response->successful(),
            'provider' => 'pipedrive',
            'message' => $response->successful() ? 'Connected to Pipedrive' : 'Connection failed',
            'user' => $response->successful() ? $response->json('data.name') : null,
        ];
    }

    public static function getSupportedProviders(): array
    {
        return [
            'none' => ['name' => 'None', 'logo' => null],
            'hubspot' => [
                'name' => 'HubSpot',
                'logo' => 'https://www.hubspot.com/hubfs/HubSpot_Logos/HubSpot-Inversed-Favicon.png',
            ],
            'salesforce' => [
                'name' => 'Salesforce',
                'logo' => 'https://www.salesforce.com/content/dam/sfdc-docs/www/images/logo/logo-horizontal.png',
            ],
            'pipedrive' => [
                'name' => 'Pipedrive',
                'logo' => 'https://www.pipedrive.com/assets/logo.svg',
            ],
        ];
    }
}
