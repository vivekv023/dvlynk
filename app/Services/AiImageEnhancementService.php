<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AiImageEnhancementService
{
    protected ?string $apiKey;
    protected string $provider;
    protected string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.ai_image.api_key');
        $this->provider = config('services.ai_image.provider', 'local');
        $this->endpoint = config('services.ai_image.endpoint', 'https://api.remove.bg/v1.0/removebg');
    }

    public function enhance(UploadedFile $image, array $options = []): array
    {
        $result = [
            'success' => false,
            'path' => null,
            'url' => null,
            'message' => '',
        ];

        try {
            $enhancedPath = $this->processImage($image, $options);
            
            if ($enhancedPath) {
                $result['success'] = true;
                $result['path'] = $enhancedPath;
                $result['url'] = asset('storage/' . $enhancedPath);
                $result['message'] = 'Image enhanced successfully';
            }
        } catch (\Exception $e) {
            Log::error('Image enhancement failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    protected function processImage(UploadedFile $image, array $options): ?string
    {
        $filename = $this->generateFilename($image);
        $tempPath = $image->getRealPath();
        
        $img = imagecreatefromstring(file_get_contents($tempPath));
        
        if (!$img) {
            throw new \Exception('Failed to load image');
        }

        if (!empty($options['auto_enhance'])) {
            $this->autoEnhance($img);
        }

        if (!empty($options['resize'])) {
            $width = $options['width'] ?? 500;
            $height = $options['height'] ?? 500;
            $img = $this->resizeImage($img, $width, $height);
        }

        $path = 'profile-photos/' . $filename;
        imagepng($img, Storage::disk('public')->path($path));
        imagedestroy($img);

        return $path;
    }

    protected function autoEnhance($img): void
    {
        if (function_exists('imagefilter')) {
            @imagefilter($img, IMG_FILTER_BRIGHTNESS, 5);
            @imagefilter($img, IMG_FILTER_CONTRAST, -5);
            @imagefilter($img, IMG_FILTER_SMOOTH, 2);
        }
    }

    protected function resizeImage($img, int $width, int $height)
    {
        $originalWidth = imagesx($img);
        $originalHeight = imagesy($img);
        
        $newImg = imagecreatetruecolor($width, $height);
        imagecopyresampled($newImg, $img, 0, 0, 0, 0, $width, $height, $originalWidth, $originalHeight);
        imagedestroy($img);
        
        return $newImg;
    }

    public function removeBackground(UploadedFile $image): array
    {
        $result = [
            'success' => false,
            'path' => null,
            'url' => null,
            'message' => '',
        ];

        if (empty($this->apiKey)) {
            $result['message'] = 'Background removal requires API key. Set services.ai_image.api_key in .env';
            return $result;
        }

        try {
            $path = $this->processBackgroundRemoval($image);
            
            if ($path) {
                $result['success'] = true;
                $result['path'] = $path;
                $result['url'] = asset('storage/' . $path);
                $result['message'] = 'Background removed successfully';
            } else {
                $result['message'] = 'Failed to remove background. Check your API key.';
            }
        } catch (\Exception $e) {
            Log::error('Background removal failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    protected function processBackgroundRemoval(UploadedFile $image): ?string
    {
        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->attach(
                'image_file',
                $image->get(),
                $image->getClientOriginalName()
            )->post($this->endpoint, [
                'size' => 'auto',
                'format' => 'png',
            ]);

            if ($response->successful()) {
                $filename = $this->generateFilename($image, 'png');
                $path = 'profile-photos/' . $filename;
                Storage::disk('public')->put($path, $response->body());
                return $path;
            }
            
            Log::warning('Background removal API error: ' . $response->status());
        } catch (\Exception $e) {
            Log::warning('Background removal API failed: ' . $e->getMessage());
        }

        return null;
    }

    public function applyFilter(UploadedFile $image, string $filter): array
    {
        $result = [
            'success' => false,
            'path' => null,
            'url' => null,
            'message' => '',
        ];

        $filters = [
            'vivid' => [
                ['filter' => 'brightness', 'value' => 10],
                ['filter' => 'contrast', 'value' => 15],
            ],
            'warm' => [
                ['filter' => 'brightness', 'value' => 5],
                ['filter' => 'contrast', 'value' => 5],
                ['filter' => 'colorize', 'value' => 30],
            ],
            'cool' => [
                ['filter' => 'contrast', 'value' => 10],
                ['filter' => 'colorize', 'value' => -30],
            ],
            'BW' => [
                ['filter' => 'grayscale', 'value' => 0],
                ['filter' => 'contrast', 'value' => 10],
            ],
            'soft' => [
                ['filter' => 'brightness', 'value' => 15],
                ['filter' => 'contrast', 'value' => -5],
            ],
            'dramatic' => [
                ['filter' => 'brightness', 'value' => -5],
                ['filter' => 'contrast', 'value' => 25],
            ],
        ];

        if (!isset($filters[$filter])) {
            $result['message'] = 'Invalid filter. Available: ' . implode(', ', array_keys($filters));
            return $result;
        }

        try {
            $filename = $this->generateFilename($image);
            $img = imagecreatefromstring(file_get_contents($image->getRealPath()));
            
            if (!$img) {
                throw new \Exception('Failed to load image');
            }

            foreach ($filters[$filter] as $setting) {
                if ($setting['filter'] === 'grayscale') {
                    imagefilter($img, IMG_FILTER_GRAYSCALE);
                } elseif ($setting['filter'] === 'colorize') {
                    imagefilter($img, IMG_FILTER_COLORIZE, $setting['value'], $setting['value'], 0);
                } else {
                    $const = 'IMG_FILTER_' . strtoupper($setting['filter']);
                    if (defined($const)) {
                        imagefilter($img, constant($const), $setting['value']);
                    }
                }
            }

            $path = 'profile-photos/' . $filename;
            imagepng($img, Storage::disk('public')->path($path));
            imagedestroy($img);

            $result['success'] = true;
            $result['path'] = $path;
            $result['url'] = asset('storage/' . $path);
            $result['message'] = 'Filter applied successfully';
        } catch (\Exception $e) {
            Log::error('Filter application failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    public function cropToCircle(UploadedFile $image): array
    {
        $result = [
            'success' => false,
            'path' => null,
            'url' => null,
            'message' => '',
        ];

        try {
            $filename = $this->generateFilename($image, 'png');
            $img = imagecreatefromstring(file_get_contents($image->getRealPath()));
            
            if (!$img) {
                throw new \Exception('Failed to load image');
            }

            $width = imagesx($img);
            $height = imagesy($img);
            $size = min($width, $height);
            
            $output = imagecreatetruecolor($size, $size);
            $transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
            imagefill($output, 0, 0, $transparent);
            
            $x = ($width - $size) / 2;
            $y = ($height - $size) / 2;
            
            imagecopyresampled($output, $img, 0, 0, $x, $y, $size, $size, $size, $size);
            imagesavealpha($output, true);
            imagedestroy($img);

            $path = 'profile-photos/' . $filename;
            imagepng($output, Storage::disk('public')->path($path));
            imagedestroy($output);

            $result['success'] = true;
            $result['path'] = $path;
            $result['url'] = asset('storage/' . $path);
            $result['message'] = 'Image cropped to circle successfully';
        } catch (\Exception $e) {
            Log::error('Circle crop failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    protected function generateFilename(UploadedFile $image, ?string $extension = null): string
    {
        $extension = $extension ?: ($image->getClientOriginalExtension() ?: 'png');
        return 'enhanced_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    }

    public static function getAvailableFilters(): array
    {
        return [
            ['id' => 'vivid', 'name' => 'Vivid', 'description' => 'Boost colors and contrast'],
            ['id' => 'warm', 'name' => 'Warm', 'description' => 'Add warm tones'],
            ['id' => 'cool', 'name' => 'Cool', 'description' => 'Add cool blue tones'],
            ['id' => 'BW', 'name' => 'B&W', 'description' => 'Black and white'],
            ['id' => 'soft', 'name' => 'Soft', 'description' => 'Soft and gentle look'],
            ['id' => 'dramatic', 'name' => 'Dramatic', 'description' => 'High contrast dramatic look'],
        ];
    }
}
