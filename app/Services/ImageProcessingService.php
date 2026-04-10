<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class ImageProcessingService
{
    protected ImageManager $imageManager;
    protected string $disk = 'public';

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function processAndSave(
        UploadedFile $file,
        int $userId,
        string $type = 'profile',
        ?int $maxWidth = null,
        ?int $maxHeight = null,
        int $quality = 80
    ): array {
        try {
            $extension = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($extension, $allowedExtensions)) {
                throw new Exception("Invalid image type. Allowed: " . implode(', ', $allowedExtensions));
            }

            $this->deleteExisting($userId, $type);

            $filename = $this->generateFilename($extension, $type);
            $path = $this->buildPath($userId, $type, $filename);

            $this->ensureDirectoryExists($userId, $type);

            $image = $this->imageManager->read($file->getPathname());

            if ($maxWidth || $maxHeight) {
                $image = $this->resizeImage($image, $maxWidth, $maxHeight);
            }

            $this->saveImage($image, $path, $extension, $quality);

            return [
                'success' => true,
                'path' => $path,
                'url' => $this->getUrl($path),
                'filename' => $filename,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function replaceExisting(
        UploadedFile $file,
        int $userId,
        string $type = 'profile',
        ?int $maxWidth = null,
        ?int $maxHeight = null,
        int $quality = 80
    ): array {
        $this->deleteExisting($userId, $type);

        return $this->processAndSave($file, $userId, $type, $maxWidth, $maxHeight, $quality);
    }

    public function deleteExisting(int $userId, string $type = 'profile'): bool
    {
        try {
            $folder = $this->getFolder($type);
            $directory = "{$folder}/{$userId}";
            $files = Storage::disk($this->disk)->files($directory);

            foreach ($files as $file) {
                if (str_contains($file, "{$type}.")) {
                    Storage::disk($this->disk)->delete($file);
                }
            }

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getExisting(int $userId, string $type = 'profile'): ?array
    {
        try {
            $folder = $this->getFolder($type);
            $directory = "{$folder}/{$userId}";
            $files = Storage::disk($this->disk)->files($directory);

            if (empty($files)) {
                return null;
            }

            foreach ($files as $file) {
                if (str_contains($file, "{$type}.")) {
                    return [
                        'path' => $file,
                        'url' => $this->getUrl($file),
                    ];
                }
            }

            return null;
        } catch (Exception $e) {
            return null;
        }
    }

    protected function resizeImage($image, ?int $maxWidth, ?int $maxHeight): mixed
    {
        $currentWidth = $image->width();
        $currentHeight = $image->height();

        if (!$maxWidth && !$maxHeight) {
            return $image;
        }

        $maxWidth = $maxWidth ?? $currentWidth;
        $maxHeight = $maxHeight ?? $currentHeight;

        if ($currentWidth <= $maxWidth && $currentHeight <= $maxHeight) {
            return $image;
        }

        $image->cover($maxWidth, $maxHeight);

        return $image;
    }

    protected function saveImage($image, string $path, string $extension, int $quality): void
    {
        $fullPath = Storage::disk($this->disk)->path($path);

        match ($extension) {
            'png' => $image->toPng()->save($fullPath),
            'webp' => $image->toWebp($quality)->save($fullPath),
            default => $image->toJpeg($quality)->save($fullPath),
        };
    }

    protected function generateFilename(string $extension, string $type): string
    {
        return "{$type}.{$extension}";
    }

    protected function getFolder(string $type): string
    {
        return match($type) {
            'profile_photo' => 'profiles',
            'company_logo' => 'logos',
            'qr_logo' => 'qr-logos',
            default => "{$type}",
        };
    }

    protected function buildPath(int $userId, string $type, string $filename): string
    {
        $folder = $this->getFolder($type);
        return "{$folder}/{$userId}/{$filename}";
    }

    protected function ensureDirectoryExists(int $userId, string $type): void
    {
        $folder = $this->getFolder($type);
        $directory = "{$folder}/{$userId}";
        if (!Storage::disk($this->disk)->exists($directory)) {
            Storage::disk($this->disk)->makeDirectory($directory);
        }
    }

    protected function getUrl(string $path): string
    {
        return asset('storage/' . $path);
    }

    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }
}
