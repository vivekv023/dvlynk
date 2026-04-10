<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index()
    {
        $plans = Plan::active()->with('features')->orderBy('sort_order')->get();
        $user = Auth::user();
        $currentSubscription = $user ? $user->subscriptions()
            ->whereIn('status', ['active', 'trialing', 'pending', 'pending_manual'])
            ->with('plan')
            ->first() : null;
        
        return view('plans.index', compact('plans', 'currentSubscription'));
    }

    public function show(Plan $plan)
    {
        $plan->load('features');
        $currentSubscription = Auth::user()->subscriptions()
            ->whereIn('status', ['active', 'trialing'])
            ->first();
        
        return view('plans.show', compact('plan', 'currentSubscription'));
    }

    public function checkout(Plan $plan)
    {
        $user = Auth::user();
        $currentSubscription = $user->subscriptions()
            ->whereIn('status', ['active', 'trialing', 'pending'])
            ->with('plan')
            ->first();
        
        return view('plans.checkout', [
            'plan' => $plan,
            'currentSubscription' => $currentSubscription,
            'user' => $user,
        ]);
    }

    public function processUpgrade(Request $request, Plan $plan)
    {
        $request->validate([
            'payment_method' => 'required|in:free,stripe,razorpay,manual',
        ]);

        $user = Auth::user();
        $paymentMethod = $request->input('payment_method');
        
        $existingSubscription = $user->subscriptions()
            ->whereIn('status', ['active', 'trialing'])
            ->first();

        if ($paymentMethod === 'free' || $plan->price == 0) {
            if ($existingSubscription) {
                $existingSubscription->update([
                    'status' => 'cancelled',
                    'ends_at' => now(),
                ]);
            }

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'name' => $plan->name,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => null,
                'auto_renew' => false,
            ]);

            return redirect()->route('plans.index')
                ->with('success', 'You have successfully switched to the ' . $plan->name . ' plan!');
        }

        if (in_array($paymentMethod, ['stripe', 'razorpay'])) {
            if ($existingSubscription) {
                $existingSubscription->update([
                    'status' => 'pending_upgrade',
                ]);
            }

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'name' => $plan->name,
                'status' => 'pending',
                'starts_at' => now(),
                'ends_at' => null,
                'auto_renew' => true,
            ]);

            $paymentLinkData = $this->createPaymentLinkForSubscription($subscription, $plan, $paymentMethod);
            
            if ($paymentLinkData['success'] && isset($paymentLinkData['payment_url'])) {
                return redirect($paymentLinkData['payment_url']);
            }

            $subscription->update(['status' => 'failed']);
            
            return redirect()->back()
                ->with('error', 'Failed to create payment. Please try again.');
        }

        if ($paymentMethod === 'manual') {
            if ($existingSubscription) {
                $existingSubscription->update([
                    'status' => 'pending_upgrade',
                ]);
            }

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'name' => $plan->name,
                'status' => 'pending_manual',
                'starts_at' => now(),
                'ends_at' => null,
                'auto_renew' => false,
                'stripe_id' => 'manual_' . time(),
            ]);

            return redirect()->route('plans.index')
                ->with('success', 'Your subscription is pending. We will send you payment details via email shortly.');
        }

        return redirect()->back()
            ->with('error', 'Invalid payment method selected.');
    }

    protected function createPaymentLinkForSubscription(Subscription $subscription, Plan $plan, string $provider): array
    {
        $user = $subscription->user;
        
        $paymentLink = \App\Models\PaymentLink::create([
            'card_id' => null,
            'title' => $plan->name . ' Plan Subscription',
            'description' => 'Monthly subscription for ' . $plan->name . ' plan',
            'amount' => $plan->price * 1.18,
            'currency' => 'INR',
            'payment_type' => 'subscription',
            'is_active' => true,
        ]);

        $result = $this->paymentService->createPaymentLink($paymentLink);
        
        if ($result['success']) {
            $subscription->update([
                'stripe_id' => $result['payment_id'] ?? 'sub_' . time(),
                'stripe_price_id' => $result['payment_url'] ?? null,
            ]);
        } else {
            $paymentLink->delete();
        }

        return $result;
    }

    public function cancel()
    {
        $user = Auth::user();
        
        $subscription = $user->subscriptions()
            ->whereIn('status', ['active', 'trialing'])
            ->first();

        if (!$subscription) {
            return redirect()->route('plans.index')
                ->with('error', 'No active subscription found.');
        }

        $subscription->update([
            'status' => 'cancelled',
            'ends_at' => now()->addDays(30),
            'auto_renew' => false,
        ]);

        return redirect()->route('plans.index')
            ->with('success', 'Your subscription has been cancelled. You will have access until ' . $subscription->ends_at->format('F j, Y'));
    }

    public function resume()
    {
        $user = Auth::user();
        
        $subscription = $user->subscriptions()
            ->where('status', 'cancelled')
            ->where('ends_at', '>', now())
            ->first();

        if (!$subscription) {
            return redirect()->route('plans.index')
                ->with('error', 'No cancelled subscription found to resume.');
        }

        $subscription->update([
            'status' => 'active',
            'ends_at' => null,
            'auto_renew' => true,
        ]);

        return redirect()->route('plans.index')
            ->with('success', 'Your subscription has been resumed!');
    }
}
