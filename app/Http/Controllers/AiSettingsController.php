<?php

namespace App\Http\Controllers;

use App\Services\AiBioGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiSettingsController extends Controller
{
    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provider' => 'required|in:gemini,openai,anthropic',
            'api_key' => 'required|string|min:10',
        ]);

        $user = auth()->user();
        
        try {
            $user->ai_provider = $validated['provider'];
            $user->ai_api_key = encrypt($validated['api_key']);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'AI settings saved successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error('AI Settings Save Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save settings. Please try again.',
            ], 500);
        }
    }

    public function test(Request $request): JsonResponse
    {
        $user = auth()->user();
        $hasSavedConfig = $user && $user->ai_api_key;
        
        if ($hasSavedConfig) {
            $validated = $request->validate([
                'provider' => 'nullable|in:gemini,openai,anthropic',
            ]);
            $provider = $validated['provider'] ?? ($user->ai_provider ?? 'gemini');
            try {
                $apiKey = decrypt($user->ai_api_key);
            } catch (\Exception $e) {
                $apiKey = $user->ai_api_key;
            }
        } else {
            $validated = $request->validate([
                'provider' => 'required|in:gemini,openai,anthropic',
                'api_key' => 'required|string|min:10',
            ]);
            $provider = $validated['provider'];
            $apiKey = $validated['api_key'];
        }

        try {
            switch ($provider) {
                case 'gemini':
                    return $this->testGemini($apiKey);
                case 'openai':
                    return $this->testOpenAI($apiKey);
                case 'anthropic':
                    return $this->testAnthropic($apiKey);
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Unknown provider',
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error('AI Test Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function testGemini(string $apiKey): JsonResponse
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => 'Say "API is working!" if you receive this.']
                        ]
                    ]
                ]
            ]
        );

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => 'Google Gemini API is working correctly.',
            ]);
        }

        $error = $response->json();
        $message = $error['error']['message'] ?? 'Invalid API key or service unavailable';
        
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 400);
    }

    protected function testOpenAI(string $apiKey): JsonResponse
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/models');

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => 'OpenAI API is working correctly.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid API key or service unavailable',
        ], 400);
    }

    protected function testAnthropic(string $apiKey): JsonResponse
    {
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-3-haiku-20240307',
            'max_tokens' => 10,
            'messages' => [
                ['role' => 'user', 'content' => 'Say "API is working!"']
            ]
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => 'Anthropic API is working correctly.',
            ]);
        }

        $error = $response->json();
        $message = $error['error']['message'] ?? 'Invalid API key or service unavailable';
        
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 400);
    }
}
