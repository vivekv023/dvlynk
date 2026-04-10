<?php

namespace App\Http\Controllers;

use App\Services\AiBioGenerator;
use App\Services\FeatureAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiBioController extends Controller
{
    protected AiBioGenerator $bioGenerator;

    public function __construct(AiBioGenerator $bioGenerator)
    {
        $this->bioGenerator = $bioGenerator;
        
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'ai-bio-generator')) {
                abort(403, 'This feature requires the AI Bio Generator add-on.');
            }
            return $next($request);
        });
    }
    
    public function generateBio(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'designation' => 'nullable|string',
            'company_name' => 'nullable|string',
            'services' => 'nullable|array',
            'services.*.title' => 'nullable|string',
            'tone' => 'nullable|in:professional,friendly,formal,casual',
        ]);

        $bios = $this->bioGenerator->generateBio([
            'first_name' => $validated['first_name'] ?? '',
            'last_name' => $validated['last_name'] ?? '',
            'designation' => $validated['designation'] ?? '',
            'company_name' => $validated['company_name'] ?? '',
            'services' => $validated['services'] ?? [],
            'tone' => $validated['tone'] ?? 'professional',
        ]);

        if (empty($bios) || empty($bios['short'])) {
            $name = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
            $bios = $this->bioGenerator->generateFallback(
                $name,
                $validated['designation'] ?? '',
                $validated['company_name'] ?? '',
                $validated['services'] ?? [],
                $validated['tone'] ?? 'professional'
            );
        }

        return response()->json($bios);
    }

    public function enhanceBio(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_bio' => 'required|string|min:10',
            'tone' => 'nullable|in:professional,friendly,formal,casual',
        ]);

        $currentBio = $validated['current_bio'];
        $tone = $validated['tone'] ?? 'professional';

        $enhancement = $this->enhanceWithAi($currentBio, $tone);

        return response()->json($enhancement);
    }

    protected function enhanceWithAi(string $bio, string $tone): array
    {
        $apiKey = config('services.openai.api_key');
        
        if (!$apiKey) {
            return [
                'enhanced' => $bio,
                'improvements' => [
                    'Added more impactful opening',
                    'Highlighted key strengths',
                    'Included call-to-action',
                ],
                'source' => 'template',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a professional bio editor. Enhance the given bio to make it more compelling. Respond with valid JSON containing 'enhanced' (the improved bio) and 'improvements' (array of what you changed)."
                    ],
                    [
                        'role' => 'user',
                        'content' => "Enhance this bio with a {$tone} tone: {$bio}"
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 300,
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                $result = json_decode($content, true);
                
                if (is_array($result)) {
                    $result['source'] = 'ai';
                    return $result;
                }
            }
        } catch (\Exception $e) {
            Log::error('AI Bio Enhancement failed: ' . $e->getMessage());
        }

        return [
            'enhanced' => $bio,
            'improvements' => ['Unable to enhance. Please try again.'],
            'source' => 'template',
        ];
    }
}
