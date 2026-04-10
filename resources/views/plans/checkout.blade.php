@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <a href="{{ route('plans.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Plans
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
                <h1 class="text-2xl font-bold text-white">Complete Your Plan Upgrade</h1>
                <p class="text-indigo-100">You're switching to the {{ $plan->name }} plan</p>
            </div>

            <div class="p-8">
                <div class="flex items-center justify-between py-4 border-b border-gray-200">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $plan->name }} Plan</h3>
                        <p class="text-gray-500">{{ $plan->description }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-900">₹{{ number_format($plan->price) }}</p>
                        <p class="text-sm text-gray-500">per month</p>
                    </div>
                </div>

                @if($currentSubscription)
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-medium text-blue-900">Currently on: {{ $currentSubscription->plan->name }} (₹{{ number_format($currentSubscription->plan->price) }})</p>
                            @if($plan->price > $currentSubscription->plan->price)
                            <p class="text-sm text-blue-700">You will be charged ₹{{ number_format($plan->price - $currentSubscription->plan->price) }} more per month</p>
                            @else
                            <p class="text-sm text-blue-700">You will be charged ₹{{ number_format($currentSubscription->plan->price - $plan->price) }} less per month</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <form action="{{ route('plans.upgrade', $plan) }}" method="POST" class="mt-8">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Select Payment Method</label>
                        <div class="space-y-3">
                            @if($plan->price == 0)
                            <label class="flex items-center p-4 border-2 border-green-500 rounded-lg bg-green-50 cursor-pointer">
                                <input type="radio" name="payment_method" value="free" class="h-4 w-4 text-green-600" checked>
                                <div class="ml-3">
                                    <span class="block text-sm font-medium text-gray-900">Free Plan</span>
                                    <span class="block text-sm text-gray-500">No payment required</span>
                                </div>
                                <svg class="w-5 h-5 text-green-500 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </label>
                            @else
                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500">
                                <input type="radio" name="payment_method" value="free" class="h-4 w-4 text-indigo-600">
                                <div class="ml-3">
                                    <span class="block text-sm font-medium text-gray-900">Free Plan</span>
                                    <span class="block text-sm text-gray-500">Limited features</span>
                                </div>
                            </label>
                            @endif

                            @if($plan->price > 0)
                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500">
                                <input type="radio" name="payment_method" value="stripe" class="h-4 w-4 text-indigo-600">
                                <div class="ml-3">
                                    <span class="block text-sm font-medium text-gray-900">Credit/Debit Card (Stripe)</span>
                                    <span class="block text-sm text-gray-500">Pay securely with Visa, Mastercard, AMEX</span>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" class="h-6 ml-auto">
                            </label>

                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500">
                                <input type="radio" name="payment_method" value="razorpay" class="h-4 w-4 text-indigo-600">
                                <div class="ml-3">
                                    <span class="block text-sm font-medium text-gray-900">UPI / Netbanking (Razorpay)</span>
                                    <span class="block text-sm text-gray-500">Pay with UPI, Google Pay, PhonePe, Paytm</span>
                                </div>
                                <span class="text-sm font-bold text-blue-600 ml-auto">Razorpay</span>
                            </label>

                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500">
                                <input type="radio" name="payment_method" value="manual" class="h-4 w-4 text-indigo-600">
                                <div class="ml-3">
                                    <span class="block text-sm font-medium text-gray-900">Bank Transfer (Manual)</span>
                                    <span class="block text-sm text-gray-500">We'll send you bank details after checkout</span>
                                </div>
                                <svg class="w-5 h-5 text-gray-400 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </label>
                            @endif
                        </div>
                    </div>

                    @if($plan->price > 0)
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">Plan Price</span>
                            <span class="font-medium">₹{{ number_format($plan->price) }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">GST (18%)</span>
                            <span class="font-medium">₹{{ number_format($plan->price * 0.18) }}</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between items-center">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-indigo-600">₹{{ number_format($plan->price * 1.18) }}</span>
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:opacity-90 transition flex items-center justify-center gap-2">
                        @if($plan->price == 0)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Switch to Free Plan
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Pay ₹{{ number_format($plan->price * 1.18) }} & Complete Upgrade
                        @endif
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-500">
                    By completing this purchase, you agree to our 
                    <a href="#" class="text-indigo-600 hover:underline">Terms of Service</a> and 
                    <a href="#" class="text-indigo-600 hover:underline">Privacy Policy</a>.
                </p>
                
                <div class="mt-4 flex items-center justify-center gap-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" class="h-8 opacity-50">
                    <img src="https://razorpay.com/assets/logo/razorpay-logo.svg" alt="Razorpay" class="h-8 opacity-50">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
