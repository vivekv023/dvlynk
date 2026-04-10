<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiBioGenerator
{
    protected ?string $apiKey;
    protected string $provider;

    public function __construct()
    {
        $user = auth()->user();
        
        if ($user && $user->ai_api_key) {
            try {
                $this->apiKey = decrypt($user->ai_api_key);
            } catch (\Exception $e) {
                $this->apiKey = $user->ai_api_key;
            }
            $this->provider = $user->ai_provider ?? 'gemini';
        } else {
            $this->apiKey = config('services.openai.api_key');
            $this->provider = 'gemini';
        }
    }

    public function generateBio(array $data): array
    {
        $name = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
        $designation = $data['designation'] ?? '';
        $company = $data['company_name'] ?? '';
        $services = $data['services'] ?? [];
        $tone = $data['tone'] ?? 'professional';

        if (empty($this->apiKey)) {
            return $this->generateFallback($name, $designation, $company, $services, $tone);
        }

        $prompt = $this->buildPrompt($name, $designation, $company, $services, $tone);

        return match ($this->provider) {
            'gemini' => $this->generateWithGemini($prompt),
            'openai' => $this->generateWithOpenAI($prompt),
            'anthropic' => $this->generateWithAnthropic($prompt),
            default => $this->generateWithGemini($prompt),
        };
    }

    protected function buildPrompt(string $name, string $designation, string $company, array $services, string $tone): string
    {
        $serviceTitles = [];
        foreach ($services as $service) {
            if (is_array($service) && isset($service['title'])) {
                $serviceTitles[] = $service['title'];
            } elseif (is_string($service)) {
                $serviceTitles[] = $service;
            }
        }
        $serviceList = !empty($serviceTitles) ? implode(', ', $serviceTitles) : 'professional services';
        
        $prompt = "Generate 3 professional short bios (max 150 words each) for {$name}";
        
        if ($designation) {
            $prompt .= ", a {$designation}";
        }
        
        if ($company) {
            $prompt .= " at {$company}";
        }
        
        if ($serviceList !== 'professional services') {
            $prompt .= ", specializing in {$serviceList}";
        }
        
        $prompt .= ". Use a {$tone} tone. Format as a JSON array with 'short', 'medium', and 'long' bios.";
        
        return $prompt;
    }

    protected function generateWithGemini(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$this->apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => "You are a professional bio writer. Generate short, compelling professional bios. {$prompt}. Respond ONLY with valid JSON in this exact format: [{\"short\": \"...\", \"medium\": \"...\", \"long\": \"...\"}]"]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 500,
                    ]
                ]
            );

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                $bios = json_decode($content, true);
                
                if (is_array($bios) && count($bios) >= 1) {
                    $first = is_array($bios[0]) ? $bios[0] : $bios;
                    return [
                        'short' => $first['short'] ?? '',
                        'medium' => $first['medium'] ?? '',
                        'long' => $first['long'] ?? '',
                        'source' => 'gemini',
                    ];
                }
            }
            
            Log::warning('Gemini Bio Generation - Unexpected response');
            $error = $response->json();
            Log::error('Gemini Error: ' . json_encode($error));
        } catch (\Exception $e) {
            Log::error('Gemini Bio Generation failed: ' . $e->getMessage());
        }
        
        return [];
    }

    protected function generateWithOpenAI(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a professional bio writer. Generate short, compelling professional bios. Always respond with valid JSON only in this format: [{"short": "...", "medium": "...", "long": "..."}]'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 500,
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                $bios = json_decode($content, true);
                
                if (is_array($bios) && count($bios) >= 1) {
                    $first = is_array($bios[0]) ? $bios[0] : $bios;
                    return [
                        'short' => $first['short'] ?? '',
                        'medium' => $first['medium'] ?? '',
                        'long' => $first['long'] ?? '',
                        'source' => 'openai',
                    ];
                }
            }
            
            Log::warning('OpenAI Bio Generation - Unexpected response format');
        } catch (\Exception $e) {
            Log::error('OpenAI Bio Generation failed: ' . $e->getMessage());
        }
        
        return [];
    }

    protected function generateWithAnthropic(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model' => 'claude-3-haiku-20240307',
                'max_tokens' => 500,
                'system' => 'You are a professional bio writer. Generate short, compelling professional bios. Always respond with valid JSON only in this format: {"short": "...", "medium": "...", "long": "..."}',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json('content.0.text');
                $bios = json_decode($content, true);
                
                if (is_array($bios)) {
                    return [
                        'short' => $bios['short'] ?? '',
                        'medium' => $bios['medium'] ?? '',
                        'long' => $bios['long'] ?? '',
                        'source' => 'anthropic',
                    ];
                }
            }
            
            Log::warning('Anthropic Bio Generation - Unexpected response format');
        } catch (\Exception $e) {
            Log::error('Anthropic Bio Generation failed: ' . $e->getMessage());
        }
        
        return [];
    }

    public function generateFallback(string $name, string $designation, string $company, array $services, string $tone = 'professional'): array
    {
        $bios = [];
        
        $serviceTitles = [];
        foreach ($services as $service) {
            if (is_array($service) && isset($service['title'])) {
                $serviceTitles[] = $service['title'];
            } elseif (is_string($service)) {
                $serviceTitles[] = $service;
            }
        }
        $serviceList = !empty($serviceTitles) ? implode(', ', $serviceTitles) : 'professional services';

        $tonePhrases = match ($tone) {
            'friendly' => ['passionate', 'dedicated', 'friendly'],
            'formal' => ['esteemed', 'accomplished', 'distinguished'],
            'casual' => ['awesome', 'cool', 'talented'],
            default => ['professional', 'skilled', 'experienced'],
        };

        $short = $name;
        if ($designation) $short .= " is a {$tonePhrases[0]} {$designation}";
        if ($company) $short .= " at {$company}";
        $short .= ". Delivering excellence in {$serviceList}.";
        $bios['short'] = $short;

        $medium = "Meet {$name}";
        if ($designation) $medium .= ", a {$tonePhrases[1]} {$designation}";
        if ($company) $medium .= " from {$company}";
        $medium .= ". With expertise in {$serviceList}, ";
        $medium .= "passionate about helping clients achieve their goals.";
        $bios['medium'] = $medium;

        $long = "{$name} is a {$tonePhrases[2]} professional";
        if ($designation) $long .= " serving as {$designation}";
        if ($company) $long .= " at {$company}";
        $long .= ". Known for {$serviceList}, ";
        $long .= "committed to excellence and client satisfaction. Let's connect to explore how we can work together.";
        $bios['long'] = $long;

        $bios['source'] = 'template';

        return $bios;
    }

    public function generateFromServices(array $services): array
    {
        if (empty($services)) {
            return [];
        }

        $serviceTitles = [];
        foreach ($services as $service) {
            if (is_array($service) && isset($service['title'])) {
                $serviceTitles[] = $service['title'];
            } elseif (is_string($service)) {
                $serviceTitles[] = $service;
            }
        }

        if (empty($serviceTitles)) {
            return [];
        }

        return [
            'passionate about delivering exceptional ' . implode(', ', array_slice($serviceTitles, 0, 3)),
            'expert in ' . implode(' and ', array_slice($serviceTitles, 0, 2)),
            'helping clients with ' . implode(', ', array_slice($serviceTitles, 0, 3)),
        ];
    }
}
