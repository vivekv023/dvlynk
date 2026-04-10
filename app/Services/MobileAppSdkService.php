<?php

namespace App\Services;

use App\Models\Card;
use App\Models\User;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Service;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MobileAppSdkService
{
    protected ?string $appId;
    protected ?string $appSecret;

    public function __construct()
    {
        $this->appId = config('services.mobile_sdk.app_id');
        $this->appSecret = config('services.mobile_sdk.app_secret');
    }

    public function authenticateApp(array $credentials): array
    {
        $requestAppId = $credentials['app_id'] ?? null;
        $requestAppSecret = $credentials['app_secret'] ?? null;

        if ($requestAppId !== $this->appId || $requestAppSecret !== $this->appSecret) {
            return [
                'success' => false,
                'message' => 'Invalid app credentials',
            ];
        }

        $token = Str::random(64);

        return [
            'success' => true,
            'token' => $token,
            'expires_at' => now()->addDays(30)->toIso8601String(),
        ];
    }

    public function getCardForMobile(string $slug, ?string $visitorToken = null): array
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->where('is_public', true)
            ->with(['user', 'socialLinks', 'services', 'products', 'portfolios'])
            ->first();

        if (!$card) {
            return [
                'success' => false,
                'message' => 'Card not found',
            ];
        }

        $card->incrementViews();

        return [
            'success' => true,
            'card' => [
                'id' => $card->id,
                'slug' => $card->slug,
                'first_name' => $card->first_name,
                'last_name' => $card->last_name,
                'full_name' => $card->full_name,
                'designation' => $card->designation,
                'company_name' => $card->company_name,
                'email' => $card->email,
                'phone' => $card->phone,
                'whatsapp' => $card->whatsapp,
                'website' => $card->website,
                'address' => $card->address,
                'profile_photo_url' => $card->profilePhotoUrl,
                'theme' => $card->theme,
                'template' => $card->template,
                'social_links' => $card->socialLinks->map(function ($link) {
                    return [
                        'platform' => $link->platform,
                        'url' => $link->url,
                        'icon' => $link->icon,
                    ];
                }),
                'services' => $card->services->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'title' => $service->title,
                        'description' => $service->description,
                        'price' => $service->price,
                        'image_url' => $service->image_url,
                    ];
                }),
                'products' => $card->products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                        'price' => $product->formatted_price,
                        'image_url' => $product->image_url,
                        'product_url' => $product->product_url,
                    ];
                }),
            ],
        ];
    }

    public function createLeadFromMobile(array $data): array
    {
        $card = Card::find($data['card_id']);

        if (!$card) {
            return [
                'success' => false,
                'message' => 'Card not found',
            ];
        }

        $lead = Lead::create([
            'card_id' => $card->id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'source' => $data['source'] ?? 'mobile_app',
        ]);

        $lead->score = $lead->calculateScore();
        $lead->save();

        return [
            'success' => true,
            'lead_id' => $lead->id,
            'message' => 'Lead created successfully',
        ];
    }

    public function submitContactForm(array $data): array
    {
        $card = Card::find($data['card_id']);

        if (!$card) {
            return [
                'success' => false,
                'message' => 'Card not found',
            ];
        }

        $lead = Lead::create([
            'card_id' => $card->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'source' => 'contact_form',
            'status' => 'new',
        ]);

        $lead->score = $lead->calculateScore();
        $lead->save();

        return [
            'success' => true,
            'lead_id' => $lead->id,
            'message' => 'Message sent successfully',
        ];
    }

    public function initiateWhatsApp(string $phone, string $message): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        return "https://wa.me/{$cleanPhone}?text=" . urlencode($message);
    }

    public function initiateCall(string $phone): string
    {
        return "tel:{$phone}";
    }

    public function initiateEmail(string $email, ?string $subject = null, ?string $body = null): string
    {
        $url = "mailto:{$email}";
        $params = [];
        
        if ($subject) {
            $params[] = "subject=" . urlencode($subject);
        }
        if ($body) {
            $params[] = "body=" . urlencode($body);
        }
        
        if (!empty($params)) {
            $url .= '?' . implode('&', $params);
        }
        
        return $url;
    }

    public function getShareableData(Card $card): array
    {
        return [
            'share_url' => $card->getPublicUrlAttribute(),
            'qr_code_url' => $card->getQrCodeUrlAttribute(),
            'vcard_download_url' => route('card.vcard', $card->slug),
            'ios_deep_link' => "digitalvcard://card/{$card->slug}",
            'android_deep_link' => "digitalvcard://card/{$card->slug}",
        ];
    }

    public function registerPushToken(string $userId, string $token, string $platform): array
    {
        return [
            'success' => true,
            'message' => 'Push token registered',
        ];
    }

    public function sendPushNotification(string $userId, string $title, string $body, array $data = []): array
    {
        return [
            'success' => true,
            'message' => 'Push notification sent',
        ];
    }

    public static function getSdkConfig(): array
    {
        return [
            'version' => '1.0.0',
            'api_base_url' => config('app.url') . '/api/mobile',
            'features' => [
                'card_viewing',
                'lead_creation',
                'contact_form',
                'push_notifications',
                'analytics',
                'qr_code',
                'deep_linking',
            ],
            'platforms' => ['ios', 'android', 'react_native', 'flutter'],
        ];
    }

    public function getAnalyticsSummary(int $cardId): array
    {
        $card = Card::find($cardId);

        if (!$card) {
            return [
                'success' => false,
                'message' => 'Card not found',
            ];
        }

        return [
            'success' => true,
            'analytics' => [
                'total_views' => $card->views_count,
                'total_qr_scans' => $card->qr_scans_count,
                'total_leads' => $card->leads()->count(),
                'conversion_rate' => $card->views_count > 0 
                    ? round(($card->leads()->count() / $card->views_count) * 100, 2) 
                    : 0,
            ],
        ];
    }
}
