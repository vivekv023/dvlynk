<?php

namespace App\Http\Controllers;

use App\Models\PaymentLink;
use App\Models\Invoice;
use App\Services\PaymentService;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
        
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), ['stripe-payments', 'razorpay-payments'])) {
                abort(403, 'This feature requires a Payment Gateway add-on.');
            }
            return $next($request);
        });
    }
    
    public function createPaymentLink(Request $request): JsonResponse
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|size:3',
            'type' => 'nullable|string|in:product,service,invoice,custom',
        ]);

        $paymentLink = PaymentLink::create([
            'card_id' => $request->input('card_id'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'amount' => $request->input('amount'),
            'currency' => strtoupper($request->input('currency')),
            'type' => $request->input('type', 'custom'),
            'status' => 'pending',
        ]);

        $result = $this->paymentService->createPaymentLink($paymentLink);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'payment_link' => $paymentLink->fresh(),
                'payment_url' => $result['payment_url'],
            ]);
        }

        $paymentLink->delete();
        
        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    public function updatePaymentLink(Request $request, PaymentLink $paymentLink): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'sometimes|numeric|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $paymentLink->update($request->only([
            'name', 'description', 'amount', 'is_active'
        ]));

        if ($paymentLink->wasChanged('amount') || $paymentLink->wasChanged('name')) {
            $result = $this->paymentService->createPaymentLink($paymentLink);
            
            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 400);
            }
        }

        return response()->json([
            'success' => true,
            'payment_link' => $paymentLink->fresh(),
        ]);
    }

    public function deletePaymentLink(PaymentLink $paymentLink): JsonResponse
    {
        $paymentLink->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment link deleted',
        ]);
    }

    public function success(Request $request): JsonResponse
    {
        $paymentLinkId = $request->query('payment_link_id');
        $provider = $request->query('provider', 'stripe');

        if ($paymentLinkId) {
            $paymentLink = PaymentLink::find($paymentLinkId);
            
            if ($paymentLink) {
                $paymentLink->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);

                if ($paymentLink->type === 'invoice') {
                    $invoice = Invoice::find($paymentLink->reference_id);
                    if ($invoice) {
                        $invoice->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]);
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment successful',
                    'payment_link' => $paymentLink,
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment not found',
        ], 404);
    }

    public function cancel(Request $request): JsonResponse
    {
        $paymentLinkId = $request->query('payment_link_id');

        if ($paymentLinkId) {
            $paymentLink = PaymentLink::find($paymentLinkId);
            
            if ($paymentLink) {
                $paymentLink->update([
                    'status' => 'cancelled',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment cancelled',
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment not found',
        ], 404);
    }

    public function webhook(Request $request, string $provider): JsonResponse
    {
        $result = $this->paymentService->handleWebhook($request, $provider);

        return response()->json($result);
    }

    public function providers(): JsonResponse
    {
        return response()->json([
            'providers' => PaymentService::getSupportedProviders(),
            'current_provider' => config('services.payment.provider'),
        ]);
    }

    public function createInvoicePayment(Invoice $invoice): JsonResponse
    {
        $result = $this->paymentService->createInvoicePayment($invoice);

        return response()->json($result);
    }
}
