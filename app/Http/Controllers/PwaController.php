<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\View;

class PwaController extends Controller
{
    public function manifest(Request $request, ?string $slug = null)
    {
        if ($slug) {
            $card = Card::where('slug', $slug)->where('is_active', true)->first();
            
            if ($card) {
                $manifest = [
                    'name' => $card->full_name . ' - Digital VCard',
                    'short_name' => substr($card->full_name, 0, 15),
                    'description' => $card->designation ? $card->designation . ' at ' . $card->company_name : 'Digital Business Card',
                    'start_url' => route('card.show', $card->slug),
                    'display' => 'standalone',
                    'background_color' => '#ffffff',
                    'theme_color' => '#4f46e5',
                    'orientation' => 'portrait',
                    'icons' => $this->getIcons($card),
                    'categories' => ['business', 'personal'],
                    'shortcuts' => [
                        [
                            'name' => 'Call',
                            'url' => $card->phone ? 'tel:' . $card->phone : '#',
                            'icons' => [['src' => '/icons/icon-96x96.png', 'sizes' => '96x96']]
                        ],
                        [
                            'name' => 'WhatsApp',
                            'url' => $card->whatsapp ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $card->whatsapp) : '#',
                            'icons' => [['src' => '/icons/icon-96x96.png', 'sizes' => '96x96']]
                        ],
                    ],
                ];
            } else {
                $manifest = $this->defaultManifest();
            }
        } else {
            $manifest = $this->defaultManifest();
        }

        return Response::json($manifest, 200, ['Content-Type' => 'application/manifest+json']);
    }

    protected function defaultManifest(): array
    {
        return [
            'name' => config('app.name'),
            'short_name' => 'VCard',
            'description' => 'Digital Business Card Platform',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#4f46e5',
            'orientation' => 'portrait',
            'icons' => [
                ['src' => '/icons/icon-192x192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/icons/icon-512x512.png', 'sizes' => '512x512', 'type' => 'image/png'],
            ],
            'categories' => ['business'],
        ];
    }

    protected function getIcons(Card $card): array
    {
        $icons = [];
        $sizes = [72, 96, 128, 144, 152, 192, 384, 512];
        
        foreach ($sizes as $size) {
            $icons[] = [
                'src' => '/icons/icon-' . $size . 'x' . $size . '.png',
                'sizes' => $size . 'x' . $size,
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ];
        }

        return $icons;
    }
}
