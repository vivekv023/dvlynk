<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Card;
use App\Models\CardView;
use App\Models\Lead;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\NewLeadNotification;
use App\Services\CustomQrCodeGenerator;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stevebauman\Location\Facades\Location;

class PublicCardController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->with(['socialLinks', 'services', 'portfolios', 'products', 'user', 'paymentLinks'])
            ->firstOrFail();

        // Check if card requires password
        if ($card->password_enabled) {
            // Check if password was already verified in this session
            $sessionKey = 'card_password_verified_' . $card->id;
            
            if (!$request->session()->has($sessionKey)) {
                if ($request->has('password')) {
                    if (password_verify($request->password, $card->password)) {
                        $request->session()->put($sessionKey, true);
                    } else {
                        return view('public.card-password', [
                            'card' => $card,
                            'error' => 'Incorrect password. Please try again.'
                        ]);
                    }
                } else {
                    return view('public.card-password', ['card' => $card]);
                }
            }
        } elseif (!$card->is_public) {
            // Card requires authentication to view
            abort(403, 'This card is private.');
        }

        $card->incrementViews();
        $this->trackView($request, $card);

        $template = $card->template ?? 'modern';
        $validTemplates = ['modern', 'minimal', 'dark', 'corporate', 'creative', 'tech', 'luxury', 'medical', 'fitness', 'elegant', 'bold', 'nature', 'classic', 'modern13', 'cosmic', 'premium', 'studio'];
        
        if (!in_array($template, $validTemplates)) {
            $template = 'modern';
        }

        $features = [
            'hasFacebookPixel' => false,
            'hasGoogleAnalytics' => false,
            'hasSeoOptimization' => false,
            'hasCustomQrCodes' => false,
        ];

        if ($card->user) {
            $featureService = new FeatureAccessService($card->user);
            $features['hasFacebookPixel'] = $featureService->hasAccess('facebook-pixel');
            $features['hasGoogleAnalytics'] = $featureService->hasAccess('google-analytics');
            $features['hasSeoOptimization'] = $featureService->hasAccess('seo-optimization');
            $features['hasCustomQrCodes'] = $featureService->hasAccess('custom-qr-codes');
        }

        return view('templates.' . $template, compact('card', 'features'));
    }

    public function qr(string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $card->incrementQrScans();

        return redirect()->route('card.show', $slug);
    }

    public function qrImage(string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $qrSettings = $card->custom_qr_settings ?? [];
        $cardUrl = route('card.show', $card->slug);
        
        $qrGenerator = new CustomQrCodeGenerator();
        $result = $qrGenerator->generateQrCode([
            'url' => $cardUrl,
            'size' => 300,
            'foreground_color' => $qrSettings['color'] ?? '#000000',
            'background_color' => $qrSettings['background_color'] ?? '#ffffff',
            'style' => $qrSettings['style'] ?? 'square',
            'logo_path' => $qrSettings['logo'] ?? null,
            'logo_size' => $qrSettings['logo_size'] ?? 50,
        ]);

        return response($result->getString(), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    public function downloadVcard(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $vcard = "BEGIN:VCARD
VERSION:3.0
FN:{$card->full_name}
N:{$card->last_name};{$card->first_name};;;
ORG:{$card->company_name}
TITLE:{$card->designation}
TEL;TYPE=WORK,VOICE:{$card->phone}
TEL;TYPE=CELL,VOICE:{$card->whatsapp}
EMAIL:{$card->email}
URL:{$card->website}
ADR;TYPE=WORK:;;{$card->address};;;;
END:VCARD";

        $filename = $card->slug . '.vcf';

        return response($vcard, 200, [
            'Content-Type' => 'text/vcard',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function submitLead(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000',
        ]);

        $validated['card_id'] = $card->id;
        $validated['source'] = $request->query('source', 'direct');
        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();
        $validated['status'] = 'new';

        $lead = Lead::create($validated);

        if ($card->user) {
            $card->user->notify(new NewLeadNotification($lead));
            
            foreach ($card->user->webhooks as $webhook) {
                $webhook->trigger('lead.created', [
                    'lead' => $lead->toArray(),
                    'card' => [
                        'id' => $card->id,
                        'slug' => $card->slug,
                        'name' => $card->full_name,
                    ],
                ]);
            }
        }

        return back()->with('success', 'Thank you! Your details have been sent.');
    }

    public function bookAppointment(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::create([
            'card_id' => $card->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'scheduled_at' => $validated['scheduled_at'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        if ($card->user) {
            $card->user->notify(new NewAppointmentNotification($appointment));
            
            foreach ($card->user->webhooks as $webhook) {
                $webhook->trigger('appointment.created', [
                    'appointment' => $appointment->toArray(),
                    'card' => [
                        'id' => $card->id,
                        'slug' => $card->slug,
                        'name' => $card->full_name,
                    ],
                ]);
            }
        }

        return back()->with('success', 'Appointment booked successfully! We will contact you soon.');
    }

    protected function trackView(Request $request, Card $card): void
    {
        try {
            $position = Location::get($request->ip());
            $country = $position?->countryName;
            $city = $position?->cityName;
        } catch (\Exception $e) {
            $country = null;
            $city = null;
        }

        $deviceType = $this->getDeviceType($request->userAgent());
        $browser = $this->getBrowser($request->userAgent());
        $os = $this->getOS($request->userAgent());

        CardView::create([
            'card_id' => $card->id,
            'type' => 'view',
            'source' => $this->getSource($request),
            'referer' => $request->header('referer'),
            'ip_address' => $request->ip(),
            'country' => $country,
            'city' => $city,
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ]);
    }

    protected function getDeviceType(string $userAgent): string
    {
        if (preg_match('/mobile/i', $userAgent)) {
            return 'mobile';
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return 'tablet';
        }
        return 'desktop';
    }

    protected function getBrowser(string $userAgent): string
    {
        if (preg_match('/Chrome/i', $userAgent)) {
            return 'Chrome';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            return 'Firefox';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            return 'Safari';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            return 'Edge';
        } elseif (preg_match('/Opera/i', $userAgent)) {
            return 'Opera';
        }
        return 'Other';
    }

    protected function getOS(string $userAgent): string
    {
        if (preg_match('/Windows/i', $userAgent)) {
            return 'Windows';
        } elseif (preg_match('/Mac/i', $userAgent)) {
            return 'MacOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            return 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            return 'Android';
        } elseif (preg_match('/iOS|iPhone|iPad/i', $userAgent)) {
            return 'iOS';
        }
        return 'Other';
    }

    protected function getSource(Request $request): string
    {
        $referer = $request->header('referer', '');
        
        if (str_contains($referer, 'google') || str_contains($referer, 'bing')) {
            return 'search';
        } elseif (str_contains($referer, 'facebook') || str_contains($referer, 'twitter') || str_contains($referer, 'instagram')) {
            return 'social';
        } elseif ($request->query('ref') === 'qr') {
            return 'qr';
        }
        
        return 'direct';
    }

    public function manifest(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)->firstOrFail();
        
        return response()->json([
            'name' => $card->full_name . ' - Digital Card',
            'short_name' => $card->first_name,
            'start_url' => route('card.show', $card->slug),
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#4f46e5',
            'icons' => [
                [
                    'src' => $card->profile_photo_url,
                    'sizes' => '192x192',
                    'type' => 'image/png'
                ]
            ]
        ]);
    }

    public function serviceWorker()
    {
        $content = "
const CACHE_NAME = 'vcard-pwa-v1';
const urlsToCache = [
    '/',
    '/login',
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => response || fetch(event.request))
    );
});
";
        return response($content, 200, [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/',
        ]);
    }
}
