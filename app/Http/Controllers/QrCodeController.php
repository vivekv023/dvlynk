<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Services\CustomQrCodeGenerator;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    protected CustomQrCodeGenerator $qrGenerator;

    public function __construct(CustomQrCodeGenerator $qrGenerator)
    {
        $this->qrGenerator = $qrGenerator;
    }

    public function upiPayment(Request $request)
    {
        $validated = $request->validate([
            'upi_id' => 'required|string',
            'amount' => 'nullable|numeric|min:1',
            'currency' => 'nullable|string|max:3',
            'name' => 'nullable|string|max:50',
        ]);

        $upiId = $validated['upi_id'];
        $amount = $validated['amount'] ?? null;
        $currency = $validated['currency'] ?? 'INR';
        $name = $validated['name'] ?? 'Payment';

        $upiString = 'upi://pay?pa=' . urlencode($upiId);
        
        if ($amount) {
            $upiString .= '&am=' . floatval($amount);
        }
        
        $upiString .= '&cu=' . urlencode($currency);
        $upiString .= '&tn=' . urlencode(substr($name, 0, 50));

        try {
            $qrCode = new \Endroid\QrCode\QrCode($upiString);
            
            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $result = $writer->write($qrCode);

            return response($result->getString(), 200, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to generate QR code'], 500);
        }
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'size' => 'nullable|integer|min:100|max:1000',
            'foreground_color' => 'nullable|string',
            'background_color' => 'nullable|string',
            'label' => 'nullable|string|max:50',
        ]);

        $qrCode = $this->qrGenerator->generate($validated);

        return response()->json([
            'qr_code' => $qrCode,
            'colors' => $this->qrGenerator->getDefaultColors(),
        ]);
    }

    public function download(Request $request, Card $card)
    {
        $validated = $request->validate([
            'size' => 'nullable|integer|min:100|max:1000',
            'foreground_color' => 'nullable|string',
            'background_color' => 'nullable|string',
            'label' => 'nullable|string|max:50',
            'format' => 'nullable|in:png,svg',
        ]);

        $url = route('card.show', $card->slug);
        
        $options = array_merge([
            'url' => $url,
            'filename' => "{$card->slug}-qrcode.png",
        ], $validated);

        if (($validated['format'] ?? 'png') === 'svg') {
            $svg = $this->qrGenerator->generateSvg($options);
            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => "attachment; filename=\"{$card->slug}-qrcode.svg\"",
            ]);
        }

        return $this->qrGenerator->download($options);
    }

    public function colors()
    {
        $generator = new CustomQrCodeGenerator();
        return response()->json($generator->getDefaultColors());
    }
}
