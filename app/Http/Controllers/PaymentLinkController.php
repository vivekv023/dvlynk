<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\PaymentLink;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentLinkController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), ['stripe-payments', 'razorpay-payments'])) {
                abort(403, 'This feature requires a Payment Gateway add-on.');
            }
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $user = Auth::user();
        $cards = $user->cards;
        
        $query = PaymentLink::query();
        
        if ($cards->isNotEmpty()) {
            $query->whereIn('card_id', $cards->pluck('id'));
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (strlen($searchTerm) > 0) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        if ($request->filled('card_id')) {
            $query->where('card_id', $request->card_id);
        }

        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }

        $paymentLinks = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('payment-links.index', compact('paymentLinks', 'cards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'description' => 'nullable|string',
            'payment_type' => 'nullable|in:upi,card,bank',
            'upi_id' => 'nullable|string|max:50',
            'stripe_link' => 'nullable|url',
            'razorpay_link' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $maxOrder = PaymentLink::where('card_id', $validated['card_id'])->max('sort_order') ?? 0;

        PaymentLink::create([
            'card_id' => $validated['card_id'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'] ?? 'INR',
            'description' => $validated['description'] ?? null,
            'payment_type' => $validated['payment_type'] ?? 'upi',
            'upi_id' => $validated['upi_id'] ?? null,
            'stripe_link' => $validated['stripe_link'] ?? null,
            'razorpay_link' => $validated['razorpay_link'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Payment link created successfully.');
    }

    public function update(Request $request, PaymentLink $paymentLink)
    {
        $card = $paymentLink->card;
        if ($card->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'description' => 'nullable|string',
            'payment_type' => 'nullable|in:upi,card,bank',
            'upi_id' => 'nullable|string|max:50',
            'stripe_link' => 'nullable|url',
            'razorpay_link' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $paymentLink->update($validated);

        return back()->with('success', 'Payment link updated successfully.');
    }

    public function destroy(PaymentLink $paymentLink)
    {
        $card = $paymentLink->card;
        if ($card->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentLink->delete();

        return back()->with('success', 'Payment link deleted successfully.');
    }

    public function toggle(PaymentLink $paymentLink)
    {
        $card = $paymentLink->card;
        if ($card->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentLink->update(['is_active' => !$paymentLink->is_active]);

        return back();
    }

    public function show(PaymentLink $paymentLink)
    {
        $card = $paymentLink->card;
        if ($card->user_id !== Auth::id()) {
            abort(403);
        }

        return response()->json($paymentLink);
    }
}
