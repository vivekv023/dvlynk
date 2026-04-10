<?php

namespace App\Services;

use App\Models\PaymentLink;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    protected string $provider;
    protected ?string $stripeKey;
    protected ?string $stripeSecret;
    protected ?string $razorpayKey;
    protected ?string $razorpaySecret;

    public function __construct()
    {
        $this->provider = config('services.payment.provider', 'stripe');
        $this->stripeKey = config('services.payment.stripe_key');
        $this->stripeSecret = config('services.payment.stripe_secret');
        $this->razorpayKey = config('services.payment.razorpay_key');
        $this->razorpaySecret = config('services.payment.razorpay_secret');
    }

    public function createPaymentLink(PaymentLink $paymentLink): array
    {
        $result = [
            'success' => false,
            'payment_url' => null,
            'payment_id' => null,
            'message' => '',
        ];

        try {
            if ($this->provider === 'stripe') {
                return $this->createStripePaymentLink($paymentLink);
            } elseif ($this->provider === 'razorpay') {
                return $this->createRazorpayPaymentLink($paymentLink);
            } elseif ($this->provider === 'both') {
                return $this->createStripePaymentLink($paymentLink);
            }
            
            $result['message'] = 'Invalid payment provider configured';
        } catch (\Exception $e) {
            Log::error('Payment link creation failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    protected function createStripePaymentLink(PaymentLink $paymentLink): array
    {
        if (empty($this->stripeSecret)) {
            return [
                'success' => false,
                'message' => 'Stripe API key not configured',
            ];
        }

        $unitAmount = (int) round($paymentLink->amount * 100);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->stripeSecret,
            'Content-Type' => 'application/x-www-form-urlencoded',
        ])->post('https://api.stripe.com/v1/payment_links', [
            'line_items[0][price_data][currency]' => strtolower($paymentLink->currency),
            'line_items[0][price_data][product_data][name]' => $paymentLink->name,
            'line_items[0][price_data][product_data][description]' => $paymentLink->description,
            'line_items[0][price_data][unit_amount]' => $unitAmount,
            'line_items[0][quantity]' => 1,
            'line_items[0][price_data][metadata][payment_link_id]' => $paymentLink->id,
            'line_items[0][price_data][metadata][card_id]' => $paymentLink->card_id,
            'metadata[payment_link_id]' => $paymentLink->id,
            'metadata[card_id]' => $paymentLink->card_id,
            'after_completion[type]' => 'redirect',
            'after_completion.redirect][url]' => route('payment.success') . '?payment_link_id=' . $paymentLink->id . '&provider=stripe',
            'cancel_url]' => route('payment.cancel') . '?payment_link_id=' . $paymentLink->id,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            $paymentLink->update([
                'payment_id' => $data['id'],
                'payment_url' => $data['url'],
                'status' => 'active',
            ]);

            return [
                'success' => true,
                'payment_url' => $data['url'],
                'payment_id' => $data['id'],
                'message' => 'Payment link created successfully',
            ];
        }

        Log::error('Stripe payment link creation failed: ' . $response->body());
        return [
            'success' => false,
            'message' => 'Failed to create Stripe payment link',
        ];
    }

    protected function createRazorpayPaymentLink(PaymentLink $paymentLink): array
    {
        if (empty($this->razorpayKey) || empty($this->razorpaySecret)) {
            return [
                'success' => false,
                'message' => 'Razorpay API key not configured',
            ];
        }

        $amount = (int) round($paymentLink->amount * 100);

        $response = Http::withHeaders([
            'Authorization' => base64_encode($this->razorpayKey . ':' . $this->razorpaySecret),
            'Content-Type' => 'application/json',
        ])->post('https://api.razorpay.com/v1/payment_links', [
            'amount' => $amount,
            'currency' => strtoupper($paymentLink->currency),
            'description' => $paymentLink->description,
            'notes' => [
                'payment_link_id' => $paymentLink->id,
                'card_id' => $paymentLink->card_id,
            ],
            'callback_url' => route('payment.success') . '?payment_link_id=' . $paymentLink->id . '&provider=razorpay',
            'callback_method' => 'get',
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            $paymentLink->update([
                'payment_id' => $data['id'],
                'payment_url' => $data['short_url'],
                'status' => 'active',
            ]);

            return [
                'success' => true,
                'payment_url' => $data['short_url'],
                'payment_id' => $data['id'],
                'message' => 'Payment link created successfully',
            ];
        }

        Log::error('Razorpay payment link creation failed: ' . $response->body());
        return [
            'success' => false,
            'message' => 'Failed to create Razorpay payment link',
        ];
    }

    public function handleWebhook(Request $request, string $provider): array
    {
        $result = [
            'success' => false,
            'payment' => null,
            'message' => '',
        ];

        try {
            if ($provider === 'stripe') {
                return $this->handleStripeWebhook($request);
            } elseif ($provider === 'razorpay') {
                return $this->handleRazorpayWebhook($request);
            }
        } catch (\Exception $e) {
            Log::error('Payment webhook handling failed: ' . $e->getMessage());
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    protected function handleStripeWebhook(Request $request): array
    {
        $event = $request->input('type');
        $data = $request->input('data.object');

        if ($event === 'payment_link.completed') {
            $paymentLinkId = $data['metadata']['payment_link_id'] ?? null;
            
            if ($paymentLinkId) {
                $paymentLink = PaymentLink::find($paymentLinkId);
                if ($paymentLink) {
                    $paymentLink->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                    
                    return [
                        'success' => true,
                        'payment' => $paymentLink,
                        'message' => 'Payment completed',
                    ];
                }
            }
        }

        return ['success' => true, 'message' => 'Event processed'];
    }

    protected function handleRazorpayWebhook(Request $request): array
    {
        $event = $request->input('event');
        
        if ($event === 'payment_link.paid') {
            $paymentLinkId = $request->input('payload.payment_link.reference_id');
            
            if ($paymentLinkId) {
                $paymentLink = PaymentLink::find($paymentLinkId);
                if ($paymentLink) {
                    $paymentLink->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                    
                    return [
                        'success' => true,
                        'payment' => $paymentLink,
                        'message' => 'Payment completed',
                    ];
                }
            }
        }

        return ['success' => true, 'message' => 'Event processed'];
    }

    public function createInvoicePayment(Invoice $invoice): array
    {
        $result = [
            'success' => false,
            'payment_url' => null,
            'message' => '',
        ];

        $paymentLink = PaymentLink::create([
            'card_id' => $invoice->card_id,
            'name' => 'Invoice #' . $invoice->invoice_number,
            'description' => $invoice->notes ?: 'Payment for invoice',
            'amount' => $invoice->total,
            'currency' => $invoice->currency ?? 'USD',
            'type' => 'invoice',
            'reference_id' => $invoice->id,
            'status' => 'pending',
        ]);

        $paymentResult = $this->createPaymentLink($paymentLink);
        
        if ($paymentResult['success']) {
            $invoice->update([
                'payment_link_id' => $paymentLink->id,
                'status' => 'pending',
            ]);
            
            return [
                'success' => true,
                'payment_url' => $paymentResult['payment_url'],
                'payment_link_id' => $paymentLink->id,
                'message' => 'Invoice payment link created',
            ];
        }

        return $paymentResult;
    }

    public function verifyPayment(string $provider, string $paymentId): array
    {
        $result = [
            'success' => false,
            'status' => null,
            'message' => '',
        ];

        try {
            if ($provider === 'stripe') {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->stripeSecret,
                ])->get("https://api.stripe.com/v1/payment_links/{$paymentId}");

                if ($response->successful()) {
                    $data = $response->json();
                    $result['success'] = true;
                    $result['status'] = $data['active'] ? 'active' : 'inactive';
                }
            } elseif ($provider === 'razorpay') {
                $response = Http::withHeaders([
                    'Authorization' => base64_encode($this->razorpayKey . ':' . $this->razorpaySecret),
                ])->get("https://api.razorpay.com/v1/payment_links/{$paymentId}");

                if ($response->successful()) {
                    $data = $response->json();
                    $result['success'] = true;
                    $result['status'] = $data['status'];
                }
            }
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }

        return $result;
    }

    public static function getSupportedProviders(): array
    {
        return [
            'stripe' => [
                'name' => 'Stripe',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg',
                'currencies' => ['USD', 'EUR', 'GBP', 'INR', 'AUD', 'CAD'],
            ],
            'razorpay' => [
                'name' => 'Razorpay',
                'logo' => 'https://razorpay.com/assets/logo/logo.svg',
                'currencies' => ['INR', 'USD'],
            ],
        ];
    }
}
