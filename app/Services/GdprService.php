<?php

namespace App\Services;

use App\Models\User;
use App\Models\Card;
use App\Models\Lead;
use App\Models\CardView;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Subscription;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Str;

class GdprService
{
    public function exportUserData(User $user): array
    {
        $data = [
            'user' => $this->getUserData($user),
            'cards' => [],
            'leads' => [],
            'subscriptions' => [],
            'activity_log' => [],
            'exported_at' => now()->toIso8601String(),
            'gdpr_version' => '1.0',
        ];

        $cards = $user->cards()->with([
            'socialLinks', 
            'services', 
            'products', 
            'portfolios', 
            'paymentLinks'
        ])->get();

        foreach ($cards as $card) {
            $data['cards'][] = $this->getCardData($card);
            
            $leads = $card->leads()->get();
            foreach ($leads as $lead) {
                $data['leads'][] = $this->getLeadData($lead);
            }
        }

        $subscriptions = $user->subscriptions()->get();
        foreach ($subscriptions as $subscription) {
            $data['subscriptions'][] = $this->getSubscriptionData($subscription);
        }

        $data['activity_log'] = $this->getActivityLog($user);

        return $data;
    }

    protected function getUserData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'phone' => $user->phone,
            'company' => $user->company,
            'avatar_url' => $user->avatar,
            'is_admin' => $user->is_admin,
            'created_at' => $user->created_at->toIso8601String(),
            'email_verified_at' => $user->email_verified_at?->toIso8601String(),
        ];
    }

    protected function getCardData(Card $card): array
    {
        return [
            'id' => $card->id,
            'slug' => $card->slug,
            'first_name' => $card->first_name,
            'last_name' => $card->last_name,
            'designation' => $card->designation,
            'company_name' => $card->company_name,
            'email' => $card->email,
            'phone' => $card->phone,
            'whatsapp' => $card->whatsapp,
            'website' => $card->website,
            'address' => $card->address,
            'theme' => $card->theme,
            'is_active' => $card->is_active,
            'is_public' => $card->is_public,
            'views_count' => $card->views_count,
            'qr_scans_count' => $card->qr_scans_count,
            'created_at' => $card->created_at->toIso8601String(),
            'social_links' => $card->socialLinks->map(fn($link) => [
                'platform' => $link->platform,
                'url' => $link->url,
            ])->toArray(),
            'services' => $card->services->map(fn($service) => [
                'title' => $service->title,
                'description' => $service->description,
                'price' => $service->price,
            ])->toArray(),
            'products' => $card->products->map(fn($product) => [
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
            ])->toArray(),
        ];
    }

    protected function getLeadData(Lead $lead): array
    {
        return [
            'id' => $lead->id,
            'card_id' => $lead->card_id,
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'message' => $lead->message,
            'source' => $lead->source,
            'score' => $lead->score,
            'status' => $lead->status,
            'created_at' => $lead->created_at->toIso8601String(),
        ];
    }

    protected function getSubscriptionData(Subscription $subscription): array
    {
        return [
            'id' => $subscription->id,
            'plan_id' => $subscription->plan_id,
            'status' => $subscription->status,
            'starts_at' => $subscription->starts_at?->toIso8601String(),
            'ends_at' => $subscription->ends_at?->toIso8601String(),
            'created_at' => $subscription->created_at->toIso8601String(),
        ];
    }

    protected function getActivityLog(User $user): array
    {
        $views = CardView::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->orderBy('created_at', 'desc')->limit(100)->get();

        return $views->map(fn($view) => [
            'type' => $view->type,
            'source' => $view->source,
            'device_type' => $view->device_type,
            'country' => $view->country,
            'created_at' => $view->created_at->toIso8601String(),
        ])->toArray();
    }

    public function exportToJson(User $user): string
    {
        $data = $this->exportUserData($user);
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function exportToZip(User $user): string
    {
        $filename = 'gdpr_export_' . $user->id . '_' . time() . '.zip';
        $tempPath = storage_path('app/temp/' . $filename);
        
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive();
        
        if ($zip->open($tempPath, ZipArchive::CREATE) === true) {
            $jsonData = $this->exportToJson($user);
            $zip->addFromString('user_data.json', $jsonData);

            $cards = $user->cards()->get();
            foreach ($cards as $index => $card) {
                if ($card->profile_photo) {
                    $photoPath = storage_path('app/public/' . $card->profile_photo);
                    if (file_exists($photoPath)) {
                        $zip->addFile($photoPath, 'photos/card_' . $card->id . '_profile' . pathinfo($card->profile_photo, PATHINFO_EXTENSION));
                    }
                }
                if ($card->company_logo) {
                    $logoPath = storage_path('app/public/' . $card->company_logo);
                    if (file_exists($logoPath)) {
                        $zip->addFile($logoPath, 'logos/card_' . $card->id . '_logo' . pathinfo($card->company_logo, PATHINFO_EXTENSION));
                    }
                }
            }

            if ($user->avatar) {
                $avatarPath = storage_path('app/public/' . $user->avatar);
                if (file_exists($avatarPath)) {
                    $zip->addFile($avatarPath, 'avatars/user_avatar' . pathinfo($user->avatar, PATHINFO_EXTENSION));
                }
            }

            $zip->addFromString('readme.txt', $this->getExportReadme());
            
            $zip->close();
        }

        return $tempPath;
    }

    protected function getExportReadme(): string
    {
        return <<<TEXT
GDPR Data Export Readme
========================

This archive contains your personal data exported from Digital VCard.

Export Details:
- Export Date: {now()}
- GDPR Version: 1.0

Files Included:
- user_data.json: Complete overview of your account data
- photos/: Profile photos from your cards
- logos/: Company logos from your cards
- avatars/: Your user avatar

Data Categories:
1. User Account: Name, email, phone, company
2. Cards: All digital card information
3. Leads: Contact information from visitors
4. Subscriptions: Payment and plan history
5. Activity: View and engagement history

For questions about this export, please contact support.

Digital VCard - GDPR Compliant Data Export
TEXT;
    }

    public function deleteUserData(User $user, string $reason = null): array
    {
        try {
            $cards = $user->cards()->get();
            
            foreach ($cards as $card) {
                $card->socialLinks()->delete();
                $card->services()->delete();
                $card->products()->delete();
                $card->portfolios()->delete();
                $card->paymentLinks()->delete();
                $card->leads()->delete();
                $card->views()->delete();
                $card->appointments()->delete();
                
                Conversation::where('card_id', $card->id)->each(function ($conversation) {
                    $conversation->messages()->delete();
                    $conversation->delete();
                });
                
                $card->delete();
            }

            $user->subscriptions()->delete();
            $user->webhooks()->delete();
            
            $user->update([
                'name' => 'Deleted User',
                'email' => 'deleted_' . $user->id . '@example.com',
                'phone' => null,
                'company' => null,
                'avatar' => null,
                'password' => Hash::make(Str::random(32)),
            ]);

            return [
                'success' => true,
                'message' => 'User data deleted successfully',
                'deleted_at' => now()->toIso8601String(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete user data: ' . $e->getMessage(),
            ];
        }
    }

    public function deleteLeadData(Lead $lead): array
    {
        try {
            $lead->delete();
            
            return [
                'success' => true,
                'message' => 'Lead data deleted',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function anonymizeUserData(User $user): array
    {
        try {
            $cards = $user->cards()->get();
            
            foreach ($cards as $card) {
                $card->update([
                    'first_name' => 'Anonymous',
                    'last_name' => 'User',
                    'email' => 'anonymous_' . $card->id . '@example.com',
                    'phone' => null,
                    'whatsapp' => null,
                    'company_name' => null,
                    'address' => null,
                ]);
                
                $card->leads()->update([
                    'name' => 'Anonymous Lead',
                    'email' => 'anonymous_lead@example.com',
                    'phone' => null,
                    'message' => '[Anonymized]',
                ]);
            }

            return [
                'success' => true,
                'message' => 'User data anonymized successfully',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
