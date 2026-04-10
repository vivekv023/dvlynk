<?php

namespace App\Services;

use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Exception;

class CardPreviewService
{
    protected string $disk = 'public';
    protected int $width = 1200;
    protected int $height = 630;
    protected string $basePath;

    public function __construct()
    {
        $this->basePath = storage_path('app/public/card-previews');
    }

    public function generatePreview(int $userId, string $html, ?string $css = null): array
    {
        try {
            $filePath = $this->getFilePath($userId);
            $this->ensureDirectoryExists();

            $this->deleteExisting($userId);

            $html = $this->wrapHtml($html, $css);

            $this->captureHtmlToImage($html, $filePath);

            if (!file_exists($filePath)) {
                throw new Exception('Failed to generate card preview image');
            }

            return [
                'success' => true,
                'path' => $this->getStoragePath($userId),
                'url' => asset('storage/' . $this->getStoragePath($userId)),
                'user_id' => $userId,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'user_id' => $userId,
            ];
        }
    }

    public function getPreviewPath(int $userId): ?string
    {
        $path = $this->getStoragePath($userId);
        $fullPath = Storage::disk($this->disk)->path($path);

        if (file_exists($fullPath)) {
            return $path;
        }

        return null;
    }

    public function getPreviewUrl(int $userId): ?string
    {
        $path = $this->getPreviewPath($userId);

        if ($path) {
            return asset('storage/' . $path);
        }

        return null;
    }

    public function deleteExisting(int $userId): bool
    {
        try {
            $filePath = Storage::disk($this->disk)->path($this->getStoragePath($userId));

            if (file_exists($filePath)) {
                unlink($filePath);
            }

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function replacePreview(int $userId, string $html, ?string $css = null): array
    {
        return $this->generatePreview($userId, $html, $css);
    }

    protected function captureHtmlToImage(string $html, string $filePath): void
    {
        (new Browsershot())
            ->setHtml($html)
            ->setScreenshotType('png')
            ->windowSize($this->width, $this->height)
            ->deviceScaleFactor(2)
            ->save($filePath);
    }

    protected function wrapHtml(string $html, ?string $css): string
    {
        $css = $css ?? $this->getDefaultCss();

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            width: {$this->width}px;
            height: {$this->height}px;
            overflow: hidden;
        }
        {$css}
    </style>
</head>
<body>
{$html}
</body>
</html>
HTML;
    }

    protected function getDefaultCss(): string
    {
        return "
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        ";
    }

    protected function getFilePath(int $userId): string
    {
        return storage_path("app/public/card-previews/{$userId}.png");
    }

    protected function getStoragePath(int $userId): string
    {
        return "card-previews/{$userId}.png";
    }

    protected function ensureDirectoryExists(): void
    {
        $directory = storage_path('app/public/card-previews');

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
    }

    public function setDimensions(int $width, int $height): self
    {
        $this->width = $width;
        $this->height = $height;
        return $this;
    }

    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }
}
