@if(isset($activeTopOffer) && $activeTopOffer)
    <x-referral-banner :offer="$activeTopOffer" />
@endif

<nav x-data="{ open: false, megaMenu: null }" class="bg-white/90 dark:bg-surface-800/90 backdrop-blur-xl border-b border-surface-200/50 dark:border-surface-700/50 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-accent-500 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/25 group-hover:shadow-xl group-hover:shadow-primary-500/30 transition-all duration-300">
                            <i class="fas fa-id-card text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-surface-900 dark:text-white">DigitalVCard</span>
                    </a>
                </div>

                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="fas fa-home mr-1.5"></i>
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('referrals.index')" :active="request()->routeIs('referrals.*')">
                        <i class="fas fa-gift mr-1.5"></i>
                        {{ __('Refer & Earn') }}
                    </x-nav-link>
                    <x-nav-link :href="route('cards.index')" :active="request()->routeIs('cards.*')">
                        <i class="fas fa-address-card mr-1.5"></i>
                        {{ __('My Cards') }}
                    </x-nav-link>

                    <div class="relative" x-data="{ open: false }">
                        <x-nav-link href="#" @click.prevent="open = !open" :active="request()->routeIs('analytics.*', 'leads.*', 'products.*', 'appointments.*', 'payment-links.*', 'invoices.*', 'quotes.*', 'webhooks.*')" class="cursor-pointer">
                            <i class="fas fa-star mr-1.5"></i>
                            {{ __('Features') }}
                            <svg class="ml-1 w-4 h-4 inline-block transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </x-nav-link>

                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute left-1/2 -translate-x-1/2 mt-2 w-[800px] bg-white dark:bg-surface-800 rounded-2xl shadow-2xl border border-surface-200 dark:border-surface-700 py-6 z-50 hidden" 
                             :class="{ 'hidden': !open }">
                            
                            <div class="grid grid-cols-4 gap-6 px-6">
                                <div>
                                    <h3 class="text-xs font-bold text-purple-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        <i class="fas fa-robot"></i>
                                        AI Features
                                    </h3>
                                    <ul class="space-y-2">
                                        @feature('ai-bio-generator')
                                        <li><a href="{{ route('cards.create') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition">AI Bio Generator</a></li>
                                        @endfeature
                                        @feature('ai-analytics-insights')
                                        <li><a href="{{ route('analytics.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition">AI Analytics Insights</a></li>
                                        @endfeature
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xs font-bold text-yellow-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        <i class="fas fa-comments"></i>
                                        Communication
                                    </h3>
                                    <ul class="space-y-2">
                                        @feature('video-call-booking')
                                        <li><a href="{{ route('appointments.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-yellow-600 dark:hover:text-yellow-400 transition">Video Call Booking</a></li>
                                        @endfeature
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        <i class="fas fa-users"></i>
                                        Lead Management
                                    </h3>
                                    <ul class="space-y-2">
                                        @feature('lead-management')
                                        <li><a href="{{ route('leads.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Leads</a></li>
                                        @endfeature
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xs font-bold text-green-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        <i class="fas fa-shopping-cart"></i>
                                        E-Commerce
                                    </h3>
                                    <ul class="space-y-2">
                                        @feature('product-showcase')
                                        <li><a href="{{ route('products.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 transition">Products</a></li>
                                        @endfeature
                                        @feature('stripe-payments')
                                        <li><a href="{{ route('payment-links.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 transition">Payment Links</a></li>
                                        @endfeature
                                        @feature('invoice-generation')
                                        <li><a href="{{ route('invoices.index') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 transition">Invoices</a></li>
                                        @endfeature
                                    </ul>
                                </div>

                                <div class="col-span-4 mt-2 pt-4 border-t border-gray-100 dark:border-surface-700">
                                    <a href="{{ route('docs.plans') }}" class="text-sm text-primary-600 hover:text-primary-800 dark:text-primary-400 font-medium flex items-center gap-1">
                                        View all features by plan
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-nav-link :href="route('plans.index')" :active="request()->routeIs('plans.*')">
                        <i class="fas fa-crown mr-1.5"></i>
                        {{ __('Plans') }}
                    </x-nav-link>

                    @auth
                        @if(Auth::user()->is_admin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            <i class="fas fa-shield-halved mr-1.5"></i>
                            {{ __('Admin') }}
                        </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    @if(Auth::user()->current_plan)
                    <div class="me-4">
                        <span class="px-3 py-1.5 rounded-full text-xs font-bold 
                            @if(Auth::user()->current_plan->slug === 'business') bg-gradient-to-r from-purple-500 to-pink-500 text-white
                            @elseif(Auth::user()->current_plan->slug === 'pro') bg-gradient-to-r from-primary-500 to-accent-500 text-white
                            @else bg-surface-100 text-surface-600 dark:bg-surface-700 dark:text-surface-300 @endif">
                            {{ Auth::user()->current_plan->name }}
                        </span>
                    </div>
                    @endif

                    <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-xl text-surface-500 bg-white dark:bg-surface-800 hover:text-surface-700 dark:hover:text-surface-300 focus:outline-none transition ease-in-out duration-150 shadow-sm hover:shadow-md">
                            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-accent-500 rounded-lg flex items-center justify-center text-white font-bold text-sm mr-2">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden md:block">{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-surface-100 dark:border-surface-700">
                            <p class="text-sm font-medium text-surface-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-surface-500 dark:text-surface-400">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fas fa-user mr-2 text-surface-400"></i>
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('plans.index')">
                            <i class="fas fa-crown mr-2 text-surface-400"></i>
                            {{ __('Subscription') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('docs.plans')">
                            <i class="fas fa-star mr-2 text-surface-400"></i>
                            {{ __('Features') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('referrals.index')">
                            <i class="fas fa-gift mr-2 text-surface-400"></i>
                            {{ __('Refer & Earn') }}
                        </x-dropdown-link>

                        <div class="border-t border-surface-100 dark:border-surface-700"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-right-from-bracket mr-2 text-surface-400"></i>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-surface-400 hover:text-surface-500 hover:bg-surface-100 dark:hover:bg-surface-800 focus:outline-none focus:bg-surface-100 dark:focus:bg-surface-800 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fas fa-home mr-2"></i>{{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('referrals.index')" :active="request()->routeIs('referrals.*')">
                <i class="fas fa-gift mr-2"></i>{{ __('Refer & Earn') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cards.index')" :active="request()->routeIs('cards.*')">
                <i class="fas fa-address-card mr-2"></i>{{ __('My Cards') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('analytics.index')" :active="request()->routeIs('analytics.*')">
                <i class="fas fa-chart-line mr-2"></i>{{ __('Analytics') }}
            </x-responsive-nav-link>
            
            @feature('lead-management')
            <x-responsive-nav-link :href="route('leads.index')" :active="request()->routeIs('leads.*')">
                <i class="fas fa-users mr-2"></i>{{ __('Leads') }}
            </x-responsive-nav-link>
            @endfeature

            @feature('product-showcase')
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                <i class="fas fa-box mr-2"></i>{{ __('Products') }}
            </x-responsive-nav-link>
            @endfeature

            <x-responsive-nav-link :href="route('plans.index')" :active="request()->routeIs('plans.*')">
                <i class="fas fa-crown mr-2"></i>{{ __('Plans') }}
            </x-responsive-nav-link>

            @auth
                @if(Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                    <i class="fas fa-shield-halved mr-2"></i>{{ __('Admin') }}
                </x-responsive-nav-link>
                @endif
        </div>

        <div class="pt-4 pb-1 border-t border-surface-200 dark:border-surface-700">
            <div class="px-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-accent-500 rounded-xl flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-base text-surface-900 dark:text-white">{{ Auth::user()->name }}</div>
                        <div class="text-sm text-surface-500 dark:text-surface-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                @if(Auth::user()->current_plan)
                <div class="mb-2">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-primary-500 to-accent-500 text-white">
                        {{ Auth::user()->current_plan->name }} Plan
                    </span>
                </div>
                @endif
            </div>

            <div class="mt-3 space-y-1 px-4">
                <x-responsive-nav-link :href="route('profile.edit')">
                    <i class="fas fa-user mr-2"></i>{{ __('Profile') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('plans.index')">
                    <i class="fas fa-crown mr-2"></i>{{ __('Subscription') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-right-from-bracket mr-2"></i>{{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>
