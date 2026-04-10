@extends('layouts.app')

@push('styles')
<style>
    .plan-features {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out;
    }
    .plan-features.expanded {
        max-height: 2000px;
    }
    .toggle-icon {
        transition: transform 0.3s ease;
    }
    .toggle-icon.rotated {
        transform: rotate(180deg);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Choose Your Plan</h1>
            <p class="text-xl text-gray-600">Select the perfect plan for your business needs</p>
        </div>

        @if(session('success'))
        <div class="max-w-3xl mx-auto mb-8">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-3xl mx-auto mb-8">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        </div>
        @endif

        @php
        $pendingSubscription = auth()->check() ? auth()->user()->subscriptions()->whereIn('status', ['pending_manual', 'pending_upgrade', 'pending'])->first() : null;
        @endphp
        
        @if($pendingSubscription)
        <div class="max-w-3xl mx-auto mb-8">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-yellow-900">Payment Pending</p>
                        <p class="text-sm text-yellow-700">
                            Your {{ $pendingSubscription->plan->name }} plan upgrade is pending. 
                            @if($pendingSubscription->status === 'pending_manual')
                            We will verify your bank transfer and activate your plan shortly.
                            @else
                            Your payment is being processed.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($currentSubscription)
        <div class="max-w-3xl mx-auto mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-blue-900">Current Plan: {{ $currentSubscription->plan->name }}</p>
                        <p class="text-sm text-blue-700">
                            @if($currentSubscription->ends_at)
                                Expires: {{ $currentSubscription->ends_at->format('F j, Y') }}
                            @else
                                Renews automatically
                            @endif
                        </p>
                    </div>
                </div>
                @if($currentSubscription->status === 'cancelled')
                <form action="{{ route('plans.resume') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Resume Plan
                    </button>
                </form>
                @elseif($currentSubscription->plan->price > 0)
                <form action="{{ route('plans.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-red-600 hover:text-red-800">
                        Cancel Subscription
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto mb-10">
            @foreach($plans as $planIndex => $plan)
            @php
                $initialShow = 6;
                $totalFeatures = $plan->features->count();
                $hasMore = $totalFeatures > $initialShow;
            @endphp
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden {{ $plan->is_featured ? 'ring-2 ring-indigo-500 transform scale-105' : '' }}">
                @if($plan->is_featured)
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center py-2 text-sm font-semibold">
                    Most Popular
                </div>
                @endif
                
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                    <p class="text-gray-500 mb-6">{{ $plan->description }}</p>
                    
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-gray-900">₹{{ number_format($plan->price) }}</span>
                        <span class="text-gray-500">/month</span>
                    </div>

                    <ul class="space-y-3 mb-6" id="plan-features-{{ $planIndex }}">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">{{ $plan->cards_limit == -1 ? 'Unlimited' : $plan->cards_limit }} Digital Cards</span>
                        </li>
                        @foreach($plan->features->take($initialShow) as $featureIndex => $feature)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">{{ $feature->name }}</span>
                        </li>
                        @endforeach
                        
                        @if($hasMore)
                        @foreach($plan->features->slice($initialShow) as $featureIndex => $feature)
                        <li class="flex items-start gap-2 hidden-feature hidden">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">{{ $feature->name }}</span>
                        </li>
                        @endforeach
                        @endif
                    </ul>

                    @if($hasMore)
                    <button type="button" onclick="togglePlanFeatures({{ $planIndex }}, {{ $totalFeatures }}, 6)" id="toggle-btn-{{ $planIndex }}" class="w-full py-2 px-4 mb-6 text-sm font-medium text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-all flex items-center justify-center gap-2">
                        <span id="toggle-text-{{ $planIndex }}">Show {{ $totalFeatures - $initialShow }} More Features</span>
                        <svg id="toggle-icon-{{ $planIndex }}" class="w-4 h-4 toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    @endif

                    @auth
                        @if($currentSubscription && $currentSubscription->plan_id === $plan->id)
                        <button disabled class="w-full py-3 px-4 bg-green-100 text-green-700 font-semibold rounded-xl cursor-not-allowed">
                            Current Plan
                        </button>
                        @else
                        <a href="{{ route('plans.checkout', $plan) }}" class="block w-full py-3 px-4 text-center {{ $plan->is_featured ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white' : 'bg-gray-900 text-white' }} font-semibold rounded-xl hover:opacity-90 transition">
                            {{ $currentSubscription && $currentSubscription->plan->price > $plan->price ? 'Downgrade' : 'Upgrade' }}
                        </a>
                        @endif
                    @else
                    <a href="{{ route('login') }}" class="block w-full py-3 px-4 text-center bg-gray-900 text-white font-semibold rounded-xl hover:bg-gray-800 transition">
                        Get Started
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <p class="text-gray-500">Need help choosing? <a href="{{ route('contact') }}" class="text-indigo-600 hover:underline">Contact Sales</a></p>
            <p class="text-gray-500 mt-2"><a href="{{ route('docs.plans') }}" class="text-indigo-600 hover:underline">View detailed feature comparison</a></p>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-id-card text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-white">DigitalVCard</span>
                </a>
                <p class="text-sm">Create stunning digital business cards and grow your professional network.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Product</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}#features" class="hover:text-white transition-colors">Features</a></li>
                    <li><a href="{{ route('home') }}#pricing" class="hover:text-white transition-colors">Pricing</a></li>
                    <li><a href="{{ route('docs.plans') }}" class="hover:text-white transition-colors">Templates</a></li>
                    <li><a href="{{ route('docs.plans') }}" class="hover:text-white transition-colors">Integrations</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Company</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="{{ route('careers') }}" class="hover:text-white transition-colors">Careers</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-white transition-colors">Terms of Service</a></li>
                    <li><a href="{{ route('legal.cookie') }}" class="hover:text-white transition-colors">Cookie Policy</a></li>
                    <li><a href="{{ route('legal.gdpr') }}" class="hover:text-white transition-colors">GDPR</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm">&copy; {{ date('Y') }} DigitalVCard. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

@push('scripts')
<script>
    function togglePlanFeatures(planIndex, totalFeatures) {
        const featuresList = document.getElementById('plan-features-' + planIndex);
        const toggleText = document.getElementById('toggle-text-' + planIndex);
        const toggleIcon = document.getElementById('toggle-icon-' + planIndex);
        
        const hiddenFeatures = featuresList.querySelectorAll('.hidden-feature');
        const isShowing = hiddenFeatures[0].style.display !== 'none' && !hiddenFeatures[0].classList.contains('hidden');
        const initialShow = 6;
        
        if (isShowing) {
            hiddenFeatures.forEach(el => {
                el.style.display = 'none';
                el.classList.add('hidden');
            });
            toggleText.textContent = 'Show ' + (totalFeatures - initialShow) + ' More Features';
            toggleIcon.classList.remove('rotated');
        } else {
            hiddenFeatures.forEach(el => {
                el.style.display = 'flex';
                el.classList.remove('hidden');
            });
            toggleText.textContent = 'Show Less';
            toggleIcon.classList.add('rotated');
        }
    }
</script>
@endpush
@endsection
