<?php

namespace App\Services;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Writer\Result\ResultInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class CustomQrCodeGenerator
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.url', url('/'));
    }

    public function generate(array $options = []): string
    {
        $result = $this->generateQrCode($options);
        return $result->getDataUri();
    }

    public function generateQrCode(array $options = []): ResultInterface
    {
        $url = $options['url'] ?? $this->baseUrl;
        $size = $options['size'] ?? 300;
        $foregroundColor = $options['foreground_color'] ?? $options['color'] ?? '#000000';
        $backgroundColor = $options['background_color'] ?? '#ffffff';
        $style = $options['style'] ?? 'square';
        $logoPath = $options['logo_path'] ?? null;
        $logoSize = $options['logo_size'] ?? 50;

        $fgColor = $this->hexToRgb($foregroundColor);
        $bgColor = $this->hexToRgb($backgroundColor);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 10,
            roundBlockSizeMode: $this->getRoundBlockSizeMode($style),
            foregroundColor: new Color($fgColor['r'], $fgColor['g'], $fgColor['b']),
            backgroundColor: new Color($bgColor['r'], $bgColor['g'], $bgColor['b'])
        );

        $logo = null;
        if ($logoPath && file_exists(storage_path('app/public/' . $logoPath))) {
            $logo = new Logo(
                path: storage_path('app/public/' . $logoPath),
                resizeToWidth: $logoSize,
                punchoutBackground: true
            );
        }

        $writer = new PngWriter();
        return $writer->write($qrCode, $logo);
    }

    public function generateFromCard(array $cardSettings, string $cardUrl): string
    {
        $options = [
            'url' => $cardUrl,
            'size' => 300,
            'foreground_color' => $cardSettings['color'] ?? '#000000',
            'background_color' => $cardSettings['background_color'] ?? '#ffffff',
            'style' => $cardSettings['style'] ?? 'square',
            'logo_path' => $cardSettings['logo'] ?? null,
            'logo_size' => $cardSettings['logo_size'] ?? 50,
        ];

        return $this->generate($options);
    }

    public function generateSvg(array $options = []): string
    {
        $url = $options['url'] ?? $this->baseUrl;
        $size = $options['size'] ?? 300;
        $foregroundColor = $options['foreground_color'] ?? $options['color'] ?? '#000000';
        $backgroundColor = $options['background_color'] ?? '#ffffff';
        $style = $options['style'] ?? 'square';

        $fgColor = $this->hexToRgb($foregroundColor);
        $bgColor = $this->hexToRgb($backgroundColor);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 10,
            roundBlockSizeMode: $this->getRoundBlockSizeMode($style),
            foregroundColor: new Color($fgColor['r'], $fgColor['g'], $fgColor['b']),
            backgroundColor: new Color($bgColor['r'], $bgColor['g'], $bgColor['b'])
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        return $result->getDataUri();
    }

    protected function getRoundBlockSizeMode(string $style): RoundBlockSizeMode
    {
        return match ($style) {
            'rounded' => RoundBlockSizeMode::Enlarge,
            'dots' => RoundBlockSizeMode::Enlarge,
            'round' => RoundBlockSizeMode::Enlarge,
            default => RoundBlockSizeMode::Margin,
        };
    }

    public function getDefaultColors(): array
    {
        return [
            ['name' => 'Classic', 'foreground' => '#000000', 'background' => '#ffffff'],
            ['name' => 'Dark Blue', 'foreground' => '#1e3a8a', 'background' => '#ffffff'],
            ['name' => 'Green', 'foreground' => '#16a34a', 'background' => '#ffffff'],
            ['name' => 'Red', 'foreground' => '#dc2626', 'background' => '#ffffff'],
            ['name' => 'Purple', 'foreground' => '#9333ea', 'background' => '#ffffff'],
            ['name' => 'Dark', 'foreground' => '#ffffff', 'background' => '#000000'],
            ['name' => 'Navy', 'foreground' => '#1e40af', 'background' => '#e0e7ff'],
            ['name' => 'Teal', 'foreground' => '#0d9488', 'background' => '#f0fdfa'],
        ];
    }

    public function getAvailableStyles(): array
    {
        return [
            ['value' => 'square', 'name' => 'Square', 'description' => 'Classic square blocks'],
            ['value' => 'rounded', 'name' => 'Rounded', 'description' => 'Rounded block corners'],
            ['value' => 'round', 'name' => 'Round', 'description' => 'Fully rounded blocks'],
            ['value' => 'dots', 'name' => 'Dots', 'description' => 'Circular dot pattern'],
        ];
    }

    protected function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $int = hexdec($hex);
        return [
            'r' => ($int >> 16) & 255,
            'g' => ($int >> 8) & 255,
            'b' => $int & 255,
        ];
    }
}
