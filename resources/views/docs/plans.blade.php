@extends('layouts.app')

@push('styles')
<style>
    .category-features {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }
    .category-features.expanded {
        max-height: 2000px;
    }
    .toggle-btn {
        transition: transform 0.3s ease;
    }
    .toggle-btn.rotated {
        transform: rotate(180deg);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Features & Capabilities</h1>
            <p class="text-xl text-gray-600">Explore all features available in your subscription plan</p>
            
            @auth
                @if(Auth::user()->current_plan)
                <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ Auth::user()->current_plan->name }} Plan Active</span>
                </div>
                @endif
            @endauth
        </div>

        @php
        $categories = [
            'ai' => [
                'name' => 'AI Features', 
                'icon' => 'cpu', 
                'color' => 'purple',
                'bg' => 'bg-purple-50',
                'initial_show' => 2,
                'features' => [
                    'ai-bio-generator' => ['name' => 'AI Bio Generator', 'desc' => 'Generate professional bios from basic info using AI'],
                    'ai-analytics-insights' => ['name' => 'AI Analytics Insights', 'desc' => 'Smart insights like "Your card is most viewed on weekends"'],
                    'ai-image-enhancement' => ['name' => 'AI Image Enhancement', 'desc' => 'Auto-enhance profile photos with AI'],
                ]
            ],
            'communication' => [
                'name' => 'Communication', 
                'icon' => 'chat', 
                'color' => 'yellow',
                'bg' => 'bg-yellow-50',
                'initial_show' => 2,
                'features' => [
                    'whatsapp-business' => ['name' => 'WhatsApp Business', 'desc' => 'Direct WhatsApp messaging'],
                    'video-call-booking' => ['name' => 'Video Call Booking', 'desc' => 'Calendly integration for booking'],
                    'inapp-messaging' => ['name' => 'In-app Messaging', 'desc' => 'Chat between visitor and card owner'],
                    'sms-notifications' => ['name' => 'SMS Notifications', 'desc' => 'Get SMS for new leads'],
                ]
            ],
            'crm' => [
                'name' => 'Lead Management', 
                'icon' => 'user-group', 
                'color' => 'blue',
                'bg' => 'bg-blue-50',
                'initial_show' => 3,
                'features' => [
                    'lead-management' => ['name' => 'Lead Management', 'desc' => 'Basic lead collection and management'],
                    'lead-scoring' => ['name' => 'Lead Scoring', 'desc' => 'Auto-score leads based on engagement'],
                    'lead-reminders' => ['name' => 'Lead Follow-up Reminders', 'desc' => 'Email reminders to follow up'],
                    'export-csv' => ['name' => 'Export to CSV/Excel', 'desc' => 'Export leads to CSV or Excel'],
                    'hubspot-integration' => ['name' => 'HubSpot Integration', 'desc' => 'Sync leads with HubSpot CRM'],
                    'salesforce-integration' => ['name' => 'Salesforce Integration', 'desc' => 'Sync leads with Salesforce CRM'],
                    'pipedrive-integration' => ['name' => 'Pipedrive Integration', 'desc' => 'Sync leads with Pipedrive CRM'],
                ]
            ],
            'customization' => [
                'name' => 'Card Customization', 
                'icon' => 'paint-brush', 
                'color' => 'pink',
                'bg' => 'bg-pink-50',
                'initial_show' => 2,
                'features' => [
                    'video-background' => ['name' => 'Video Background', 'desc' => 'Add intro video to cards'],
                    'custom-fonts' => ['name' => 'Custom Fonts', 'desc' => 'Upload and use custom fonts'],
                    'animated-elements' => ['name' => 'Animated Elements', 'desc' => 'Add subtle animations on card'],
                    'color-picker' => ['name' => 'Color Picker', 'desc' => 'Full color customization beyond themes'],
                ]
            ],
            'ecommerce' => [
                'name' => 'E-Commerce', 
                'icon' => 'shopping-cart', 
                'color' => 'green',
                'bg' => 'bg-green-50',
                'initial_show' => 3,
                'features' => [
                    'product-showcase' => ['name' => 'Product Showcase', 'desc' => 'Display products with prices'],
                    'stripe-payments' => ['name' => 'Stripe Payments', 'desc' => 'Accept payments via Stripe'],
                    'razorpay-payments' => ['name' => 'Razorpay Payments', 'desc' => 'Accept payments via Razorpay'],
                    'invoice-generation' => ['name' => 'Invoice Generation', 'desc' => 'Auto-generate invoices'],
                    'quote-request' => ['name' => 'Quote Request System', 'desc' => 'Allow customers to request quotes'],
                ]
            ],
            'marketing' => [
                'name' => 'Marketing & SEO', 
                'icon' => 'megaphone', 
                'color' => 'orange',
                'bg' => 'bg-orange-50',
                'initial_show' => 3,
                'features' => [
                    'custom-qr-codes' => ['name' => 'Custom QR Codes', 'desc' => 'Brand your QR codes'],
                    'facebook-pixel' => ['name' => 'Facebook Pixel', 'desc' => 'Track conversions with Facebook Pixel'],
                    'google-analytics' => ['name' => 'Google Analytics', 'desc' => 'Track with Google Analytics'],
                    'seo-optimization' => ['name' => 'SEO Optimization', 'desc' => 'SEO optimized card pages'],
                    'mailchimp' => ['name' => 'Mailchimp Integration', 'desc' => 'Email marketing integration'],
                ]
            ],
            'mobile' => [
                'name' => 'Mobile & PWA', 
                'icon' => 'device-phone-mobile', 
                'color' => 'indigo',
                'bg' => 'bg-indigo-50',
                'initial_show' => 2,
                'features' => [
                    'pwa-support' => ['name' => 'PWA Support', 'desc' => 'Progressive Web App installable on mobile'],
                    'mobile-app-sdk' => ['name' => 'Mobile App SDK', 'desc' => 'Native mobile app SDK'],
                ]
            ],
            'security' => [
                'name' => 'Security', 
                'icon' => 'shield-check', 
                'color' => 'red',
                'bg' => 'bg-red-50',
                'initial_show' => 2,
                'features' => [
                    'password-protection' => ['name' => 'Password Protection', 'desc' => 'Password protected cards'],
                    'access-logs' => ['name' => 'View Access Logs', 'desc' => 'Track who viewed your card'],
                    'gdpr-tools' => ['name' => 'GDPR Tools', 'desc' => 'Data export/deletion for GDPR'],
                    'two-factor-auth' => ['name' => 'Two-Factor Authentication', 'desc' => 'Secure your account with 2FA'],
                ]
            ],
            'developer' => [
                'name' => 'Developer Tools', 
                'icon' => 'code-bracket', 
                'color' => 'gray',
                'bg' => 'bg-gray-50',
                'initial_show' => 2,
                'features' => [
                    'webhooks' => ['name' => 'Webhooks', 'desc' => 'Notify external services'],
                    'zapier-integration' => ['name' => 'Zapier Integration', 'desc' => 'Connect with 5000+ apps'],
                    'public-api' => ['name' => 'Public API Access', 'desc' => 'Full API access for developers'],
                ]
            ],
        ];
        @endphp

        <!-- Features by Category -->
        @foreach($categories as $catKey => $category)
        @php
            $totalFeatures = count($category['features']);
            $initialShow = $category['initial_show'];
            $hiddenCount = $totalFeatures - $initialShow;
            $hasMore = $hiddenCount > 0;
        @endphp
        
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Category Header -->
                <div class="{{ $category['bg'] }} px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center
                                @switch($category['color'])
                                    @case('purple') text-purple-600 @break
                                    @case('yellow') text-yellow-600 @break
                                    @case('blue') text-blue-600 @break
                                    @case('pink') text-pink-600 @break
                                    @case('green') text-green-600 @break
                                    @case('orange') text-orange-600 @break
                                    @case('indigo') text-indigo-600 @break
                                    @case('red') text-red-600 @break
                                    @case('gray') text-gray-600 @break
                                @endswitch">
                                @switch($category['icon'])
                                    @case('cpu')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>@break
                                    @case('chat')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>@break
                                    @case('user-group')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>@break
                                    @case('paint-brush')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>@break
                                    @case('shopping-cart')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>@break
                                    @case('megaphone')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>@break
                                    @case('device-phone-mobile')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>@break
                                    @case('shield-check')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>@break
                                    @case('code-bracket')<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>@break
                                @endswitch
                            </span>
                            {{ $category['name'] }}
                            <span class="text-sm font-normal text-gray-500">({{ $totalFeatures }} features)</span>
                        </h2>
                        
                        @if($hasMore)
                        <button type="button" onclick="toggleCategory('{{ $catKey }}')" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 bg-white rounded-lg shadow-sm hover:shadow-md transition-all">
                            <span id="toggle-text-{{ $catKey }}">Show {{ $hiddenCount }} More</span>
                            <svg id="toggle-icon-{{ $catKey }}" class="w-4 h-4 toggle-btn" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        @endif
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="features-grid-{{ $catKey }}">
                        @foreach($category['features'] as $index => $feature)
                        @php
                            $isHidden = $index >= $initialShow;
                        @endphp
                        <div class="feature-item {{ $isHidden ? 'hidden' : '' }} border border-gray-200 rounded-xl p-4 hover:shadow-md transition
                            @feature($slug ?? $catKey . '-' . $index)
                                bg-white
                            @else
                                bg-gray-50 opacity-75
                            @endfeature"
                            data-category="{{ $catKey }}"
                            style="{{ $isHidden ? 'display: none;' : '' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $feature['name'] }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $feature['desc'] }}</p>
                                </div>
                                @feature($slug ?? $catKey . '-' . $index)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Included
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Upgrade
                                </span>
                                @endfeature
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- CTA Section -->
        <div class="mt-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-center text-white">
            <h2 class="text-2xl font-bold mb-2">Need More Features?</h2>
            <p class="text-indigo-100 mb-6">Upgrade your plan to unlock all features and take your digital business card to the next level.</p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('plans.index') }}" class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition">
                    View Plans
                </a>
                <a href="{{ route('cards.index') }}" class="px-6 py-3 bg-indigo-500 text-white font-semibold rounded-xl hover:bg-indigo-400 transition border border-indigo-400">
                    Go to Dashboard
                </a>
            </div>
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
    function toggleCategory(categoryKey) {
        const hiddenItems = document.querySelectorAll(`[data-category="${categoryKey}"]`);
        const toggleText = document.getElementById(`toggle-text-${categoryKey}`);
        const toggleIcon = document.getElementById(`toggle-icon-${categoryKey}`);
        
        let isShowing = false;
        
        hiddenItems.forEach(item => {
            if (item.style.display === 'none' || item.classList.contains('hidden')) {
                item.style.display = 'block';
                item.classList.remove('hidden');
                isShowing = true;
            } else {
                item.style.display = 'none';
                item.classList.add('hidden');
            }
        });
        
        if (isShowing) {
            toggleText.textContent = 'Show Less';
            toggleIcon.classList.add('rotated');
        } else {
            const totalFeatures = hiddenItems.length;
            toggleText.textContent = `Show ${totalFeatures} More`;
            toggleIcon.classList.remove('rotated');
        }
    }
</script>
@endpush
@endsection
