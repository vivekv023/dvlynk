@extends('layouts.app')

@section('content')
<div class="py-4" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('cards.index') }}" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white">Edit Card</h1>
                    <p class="text-xs sm:text-sm text-gray-500 hidden sm:block">Update your digital business card</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                <span class="px-2 sm:px-3 py-1 sm:py-1.5 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs sm:text-sm font-medium rounded-lg">
                    {{ $currentPlan ? $currentPlan->name : 'Free' }} Plan
                </span>
                <a href="{{ route('card.show', $card->slug) }}" target="_blank" class="flex items-center gap-1 sm:gap-2 px-3 sm:px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="hidden xs:inline">View Live</span>
                </a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mb-4 lg:mb-6">
            <!-- Desktop Tabs -->
            <nav class="hidden lg:flex flex-wrap gap-1 border-b border-gray-200 dark:border-gray-700" id="editTabs">
                <button onclick="switchTab('basic')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-indigo-500 text-indigo-600 whitespace-nowrap" data-tab="basic">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Basic Info
                    </span>
                </button>
                <button onclick="switchTab('template')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="template">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"/></svg>
                        Template
                    </span>
                </button>
                <button onclick="switchTab('social')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="social">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                        Social Links
                    </span>
                </button>
                <button onclick="switchTab('services')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="services">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745"/></svg>
                        Services
                    </span>
                </button>
                <button onclick="switchTab('portfolio')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="portfolio">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                        Portfolio
                    </span>
                </button>
                @if($currentPlan && $currentPlan->price > 0)
                <button onclick="switchTab('products')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="products">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4"/></svg>
                        Products
                    </span>
                </button>
                @endif
                <button onclick="switchTab('seo')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="seo">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        SEO
                    </span>
                </button>
                <button onclick="switchTab('settings')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="settings">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                        Settings
                    </span>
                </button>
                @if($currentPlan && $currentPlan->price >= 99)
                <button onclick="switchTab('qr')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="qr">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01"/></svg>
                        QR Code
                    </span>
                </button>
                <button onclick="switchTab('video')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="video">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Video BG
                    </span>
                </button>
                <button onclick="switchTab('fonts')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="fonts">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                        Fonts
                    </span>
                </button>
                <button onclick="switchTab('animation')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="animation">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                        Animation
                    </span>
                </button>
                <button onclick="switchTab('color')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="color">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343"/></svg>
                        Color
                    </span>
                </button>
                @endif
                <button onclick="switchTab('ai')" class="tab-btn px-4 py-3 border-b-2 font-medium text-sm transition border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap" data-tab="ai">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707"/></svg>
                        AI Tools
                    </span>
                </button>
            </nav>

            <!-- Mobile/Tablet Menu Button -->
            <div class="lg:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="w-full flex items-center justify-between px-4 py-3 bg-gray-100 dark:bg-gray-800 rounded-xl text-gray-700 dark:text-gray-200 font-medium">
                    <span class="flex items-center gap-2">
                        <span id="currentTabIcon"></span>
                        <span id="currentTabName">Basic Info</span>
                    </span>
                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': mobileMenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <!-- Mobile/Tablet Dropdown -->
                <div x-show="mobileMenuOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     @click.away="mobileMenuOpen = false"
                     class="mt-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <button onclick="switchTab('basic'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="basic">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Basic Info
                    </button>
                    <button onclick="switchTab('template'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="template">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"/></svg>
                        Template
                    </button>
                    <button onclick="switchTab('social'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="social">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                        Social Links
                    </button>
                    <button onclick="switchTab('services'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="services">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745"/></svg>
                        Services
                    </button>
                    <button onclick="switchTab('portfolio'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="portfolio">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                        Portfolio
                    </button>
                    @if($currentPlan && $currentPlan->price > 0)
                    <button onclick="switchTab('products'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="products">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4"/></svg>
                        Products
                    </button>
                    @endif
                    <button onclick="switchTab('seo'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="seo">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        SEO & Analytics
                    </button>
                    <button onclick="switchTab('settings'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="settings">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                        Card Settings
                    </button>
                    @if($currentPlan && $currentPlan->price >= 99)
                    <button onclick="switchTab('qr'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="qr">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01"/></svg>
                        Custom QR
                    </button>
                    <button onclick="switchTab('video'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="video">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Video BG
                    </button>
                    <button onclick="switchTab('fonts'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="fonts">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                        Custom Fonts
                    </button>
                    <button onclick="switchTab('animation'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="animation">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                        Animation
                    </button>
                    <button onclick="switchTab('color'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700" data-tab="color">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343"/></svg>
                        Color Theme
                    </button>
                    @endif
                    <button onclick="switchTab('ai'); mobileMenuOpen = false" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700" data-tab="ai">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707"/></svg>
                        AI Tools
                    </button>
                </div>
            </div>
        </div>

       

        <div class="w-full">
            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                <div class="flex-1 min-w-0 space-y-4 sm:space-y-6">
                
                <!-- Basic Info Tab -->
                <div id="tab-basic" class="tab-content block">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Basic Information
                            </h2>
                        </div>
                        <form id="basicInfoForm" action="{{ route('cards.basic-info', $card) }}" method="POST" enctype="multipart/form-data" class="p-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                    <input type="text" name="first_name" value="{{ old('first_name', $card->first_name) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name', $card->last_name) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Designation</label>
                                    <input type="text" name="designation" value="{{ old('designation', $card->designation) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                                    <input type="text" name="company_name" value="{{ old('company_name', $card->company_name) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $card->email) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="tel" name="phone" value="{{ old('phone', $card->phone) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label>
                                    <input type="tel" name="whatsapp" value="{{ old('whatsapp', $card->whatsapp) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                    <input type="url" name="website" value="{{ old('website', $card->website) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">{{ old('address', $card->address) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        Bio / About Me
                                        <span class="text-xs text-gray-400 font-normal">(Use AI to generate)</span>
                                    </label>
                                    <textarea id="bio" name="bio" rows="3" placeholder="Write a short bio about yourself..." class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">{{ old('bio', $card->bio) }}</textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo</label>
                                <div class="flex items-center gap-4">
                                    <img src="{{ $card->profile_photo_url }}" alt="Profile" class="w-16 h-16 rounded-xl object-cover" id="profilePreview">
                                    <input type="file" name="profile_photo" accept="image/*" class="text-sm text-gray-500" onchange="previewImage(this, 'profilePreview')">
                                </div>
                            </div>
                            <div class="mt-4 flex gap-6">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ $card->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600">Card is active</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_public" value="1" {{ $card->is_public ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600">Publicly visible</span>
                                </label>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Changes</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Template Tab -->
                <div id="tab-template" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"/></svg>
                                Card Template
                            </h2>
                        </div>
                        <div class="p-6">
                            @php
                            $templates = [
                                ['id' => 'modern', 'name' => 'Modern', 'icon' => 'fa-solid fa-layer-group', 'color' => 'from-indigo-500 to-purple-600', 'plan' => 'free'],
                                ['id' => 'minimal', 'name' => 'Minimal', 'icon' => 'fa-solid fa-minus', 'color' => 'from-slate-400 to-slate-600', 'plan' => 'free'],
                                ['id' => 'dark', 'name' => 'Dark', 'icon' => 'fa-solid fa-moon', 'color' => 'from-slate-800 to-slate-900', 'plan' => 'pro'],
                                ['id' => 'corporate', 'name' => 'Corporate', 'icon' => 'fa-solid fa-building', 'color' => 'from-blue-600 to-blue-800', 'plan' => 'pro'],
                                ['id' => 'creative', 'name' => 'Creative', 'icon' => 'fa-solid fa-palette', 'color' => 'from-violet-500 to-fuchsia-500', 'plan' => 'pro'],
                                ['id' => 'tech', 'name' => 'Tech', 'icon' => 'fa-solid fa-microchip', 'color' => 'from-cyan-500 to-emerald-500', 'plan' => 'business'],
                                ['id' => 'luxury', 'name' => 'Luxury', 'icon' => 'fa-solid fa-crown', 'color' => 'from-amber-600 to-amber-800', 'plan' => 'business'],
                                ['id' => 'medical', 'name' => 'Medical', 'icon' => 'fa-solid fa-staff-snake', 'color' => 'from-cyan-500 to-teal-500', 'plan' => 'pro'],
                                ['id' => 'fitness', 'name' => 'Fitness', 'icon' => 'fa-solid fa-dumbbell', 'color' => 'from-red-500 to-red-700', 'plan' => 'pro'],
                                ['id' => 'elegant', 'name' => 'Elegant', 'icon' => 'fa-solid fa-gem', 'color' => 'from-gray-600 to-gray-800', 'plan' => 'free'],
                                ['id' => 'bold', 'name' => 'Bold', 'icon' => 'fa-solid fa-bolt', 'color' => 'from-orange-500 to-orange-700', 'plan' => 'business'],
                                ['id' => 'nature', 'name' => 'Nature', 'icon' => 'fa-solid fa-leaf', 'color' => 'from-green-500 to-emerald-600', 'plan' => 'free'],
                                ['id' => 'cosmic', 'name' => 'Cosmic', 'icon' => 'fa-solid fa-star', 'color' => 'from-purple-600 to-pink-600', 'plan' => 'free'],
                                ['id' => 'premium', 'name' => 'Premium', 'icon' => 'fa-solid fa-gem', 'color' => 'from-yellow-500 to-amber-600', 'plan' => 'free'],
                                ['id' => 'studio', 'name' => 'Studio', 'icon' => 'fa-solid fa-film', 'color' => 'from-amber-700 to-yellow-600', 'plan' => 'free'],
                            ];
                            @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
                                @foreach($templates as $template)
                                @php
                                $isLocked = false;
                                $lockPlan = '';
                                if ($template['plan'] === 'pro' && (!$currentPlan || $currentPlan->price == 0)) {
                                    $isLocked = true;
                                    $lockPlan = 'Pro';
                                } elseif ($template['plan'] === 'business' && (!$currentPlan || $currentPlan->price < 99)) {
                                    $isLocked = true;
                                    $lockPlan = 'Business';
                                }
                                $isSelected = $card->template == $template['id'] || (!$card->template && $template['id'] == 'modern');
                                @endphp
                                <div class="template-card relative" data-template="{{ $template['id'] }}">
                                    <div class="cursor-pointer rounded-xl overflow-hidden border-2 transition-all duration-200 hover:shadow-lg hover:-translate-y-1 {{ $isSelected ? 'border-indigo-500 shadow-lg' : 'border-gray-200 hover:border-gray-300' }} {{ $isLocked ? 'opacity-75' : '' }}"
                                         onclick="selectTemplate('{{ $template['id'] }}', {{ $isLocked ? 'true' : 'false' }}, '{{ $lockPlan }}')">
                                        <div class="h-16 bg-gradient-to-br {{ $template['color'] }} flex items-center justify-center relative">
                                            <i class="{{ $template['icon'] }} text-white text-xl"></i>
                                            @if($isLocked)
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                                <div class="bg-white/90 rounded-full p-1">
                                                    <i class="fas fa-lock text-gray-700 text-xs"></i>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="p-2 bg-white text-center">
                                            <p class="text-xs font-semibold text-gray-800">{{ $template['name'] }}</p>
                                        </div>
                                        @if($isSelected)
                                        <div class="absolute top-1 right-1 w-5 h-5 bg-indigo-500 rounded-full flex items-center justify-center shadow">
                                            <i class="fas fa-check text-white text-[10px]"></i>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <form id="templateForm" action="{{ route('cards.update-template', $card) }}" method="POST">
                                @csrf
                                <input type="hidden" name="template" id="selectedTemplate" value="{{ $card->template ?? 'modern' }}">
                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 flex items-center gap-2">
                                        <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        <span>Apply Template</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Social Links Tab -->
                <div id="tab-social" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-pink-500 to-rose-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                                Social Links
                            </h2>
                        </div>
                        <form id="socialLinksForm" action="{{ route('cards.social-links-ajax', $card) }}" method="POST" class="p-6">
                            @csrf
                            <div id="social-links-container" class="space-y-3">
                                @php $platforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'tiktok', 'github', 'dribbble', 'behance']; @endphp
                                @forelse($card->socialLinks as $index => $link)
                                <div class="flex gap-3 items-center social-link-item">
                                    <select name="social_links[{{ $index }}][platform]" class="px-3 py-2 border border-gray-300 rounded-lg">
                                        @foreach($platforms as $p)
                                        <option value="{{ $p }}" {{ $link->platform === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="social_links[{{ $index }}][id]" value="{{ $link->id }}">
                                    <input type="url" name="social_links[{{ $index }}][url]" value="{{ $link->url }}" placeholder="https://" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                                    <button type="button" onclick="this.closest('.social-link-item').remove()" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                                @empty
                                <div class="flex gap-3 items-center social-link-item">
                                    <select name="social_links[0][platform]" class="px-3 py-2 border border-gray-300 rounded-lg">
                                        @foreach($platforms as $p)
                                        <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="url" name="social_links[0][url]" placeholder="https://" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                                    <button type="button" onclick="this.closest('.social-link-item').remove()" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addSocialLink()" class="mt-4 text-sm text-pink-600 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add Another Link
                            </button>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-pink-600 text-white font-medium rounded-xl hover:bg-pink-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Social Links</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Services Tab -->
                <div id="tab-services" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745"/></svg>
                                Services
                            </h2>
                        </div>
                        <form id="servicesForm" action="{{ route('cards.services-ajax', $card) }}" method="POST" class="p-6">
                            @csrf
                            <div id="services-container" class="space-y-4">
                                @forelse($card->services as $index => $service)
                                <div class="p-4 bg-gray-50 rounded-xl space-y-3 service-item">
                                    <input type="hidden" name="services[{{ $index }}][id]" value="{{ $service->id }}">
                                    <input type="text" name="services[{{ $index }}][title]" value="{{ $service->title }}" placeholder="Service Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <textarea name="services[{{ $index }}][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ $service->description }}</textarea>
                                    <button type="button" onclick="this.closest('.service-item').remove()" class="text-red-500 text-sm">Remove</button>
                                </div>
                                @empty
                                <div class="p-4 bg-gray-50 rounded-xl space-y-3 service-item">
                                    <input type="text" name="services[0][title]" placeholder="Service Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <textarea name="services[0][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                                    <button type="button" onclick="this.closest('.service-item').remove()" class="text-red-500 text-sm">Remove</button>
                                </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addService()" class="mt-4 text-sm text-amber-600 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add Another Service
                            </button>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-amber-600 text-white font-medium rounded-xl hover:bg-amber-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Services</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Portfolio Tab -->
                <div id="tab-portfolio" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-blue-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                                Portfolio
                            </h2>
                        </div>
                        <form id="portfolioForm" action="{{ route('cards.portfolios-ajax', $card) }}" method="POST" class="p-6">
                            @csrf
                            <div id="portfolio-container" class="space-y-4">
                                @forelse($card->portfolios as $index => $portfolio)
                                <div class="p-4 bg-gray-50 rounded-xl space-y-3 portfolio-item">
                                    <input type="hidden" name="portfolios[{{ $index }}][id]" value="{{ $portfolio->id }}">
                                    <input type="text" name="portfolios[{{ $index }}][title]" value="{{ $portfolio->title }}" placeholder="Project Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <textarea name="portfolios[{{ $index }}][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ $portfolio->description }}</textarea>
                                    <input type="url" name="portfolios[{{ $index }}][link]" value="{{ $portfolio->link }}" placeholder="Project Link (optional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <button type="button" onclick="this.closest('.portfolio-item').remove()" class="text-red-500 text-sm">Remove</button>
                                </div>
                                @empty
                                <div class="p-4 bg-gray-50 rounded-xl space-y-3 portfolio-item">
                                    <input type="text" name="portfolios[0][title]" placeholder="Project Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <textarea name="portfolios[0][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                                    <input type="url" name="portfolios[0][link]" placeholder="Project Link (optional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <button type="button" onclick="this.closest('.portfolio-item').remove()" class="text-red-500 text-sm">Remove</button>
                                </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addPortfolio()" class="mt-4 text-sm text-indigo-600 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add Another Project
                            </button>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Portfolio</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Products Tab -->
                @if($currentPlan && $currentPlan->price > 0)
                <div id="tab-products" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 px-6 py-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4"/></svg>
                                Products
                            </h2>
                            <a href="{{ route('products.index') }}" class="text-white/80 hover:text-white text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4"/></svg>
                                Manage Products
                            </a>
                        </div>
                        <div class="p-6">
                            @if($card->products->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                    @foreach($card->products as $product)
                                    <div class="flex gap-3 p-3 bg-gray-50 rounded-xl">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" class="w-16 h-16 rounded-lg object-cover">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16"/></svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $product->formatted_price }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4"/></svg>
                                    <p class="text-gray-500 mb-4">No products added yet</p>
                                    <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Add Product
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- SEO Tab -->
                <div id="tab-seo" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-teal-500 to-cyan-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                SEO & Analytics
                            </h2>
                        </div>
                        <form id="marketingForm" action="{{ route('cards.marketing-ajax', $card) }}" method="POST" class="p-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO Title</label>
                                    <input type="text" name="seo_title" value="{{ $card->seo_title }}" placeholder="SEO Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO Keywords</label>
                                    <input type="text" name="seo_keywords" value="{{ $card->seo_keywords }}" placeholder="keyword1, keyword2" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO Description</label>
                                    <textarea name="seo_description" rows="2" placeholder="SEO Description" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ $card->seo_description }}</textarea>
                                </div>
                                @if($currentPlan && $currentPlan->price > 0)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook Pixel ID</label>
                                    <input type="text" name="facebook_pixel_id" value="{{ $card->facebook_pixel_id }}" placeholder="1234567890" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Analytics ID</label>
                                    <input type="text" name="google_analytics_id" value="{{ $card->google_analytics_id }}" placeholder="G-XXXXXXXXXX" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Calendly URL</label>
                                    <input type="url" name="calendly_url" value="{{ $card->calendly_url }}" placeholder="https://calendly.com/yourname" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                @endif
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-teal-600 text-white font-medium rounded-xl hover:bg-teal-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save SEO Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Settings Tab -->
                <div id="tab-settings" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-600 to-gray-800 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                                Card Settings
                            </h2>
                        </div>
                        <form id="settingsForm" action="{{ route('cards.settings-ajax', $card) }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="font-medium text-gray-900">Make Card Public</p>
                                    <p class="text-sm text-gray-500">Allow anyone to view this card</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_public" value="1" {{ $card->is_public ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                            @if($currentPlan && $currentPlan->price > 0)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="font-medium text-gray-900">Password Protection</p>
                                    <p class="text-sm text-gray-500">Require password to view card</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="password_enabled" value="1" {{ $card->password_enabled ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Password</label>
                                <input type="text" name="password" value="" placeholder="Leave empty to keep current" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                            @endif
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="font-medium text-gray-900">Card Status</p>
                                    <p class="text-sm text-gray-500">Enable or disable your card</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $card->is_active ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-gray-800 text-white font-medium rounded-xl hover:bg-gray-900 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- QR Code Tab -->
                @if($currentPlan && $currentPlan->price >= 99)
                <div id="tab-qr" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-pink-500 to-rose-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01"/></svg>
                                Custom QR Codes
                            </h2>
                        </div>
                        <form id="qrSettingsForm" action="{{ route('cards.qr-settings-ajax', $card) }}" method="POST" class="p-6 space-y-4" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">QR Color</label>
                                    <div class="flex gap-3 items-center">
                                        <input type="color" name="qr_color" value="{{ $card->custom_qr_settings['color'] ?? '#000000' }}" class="w-12 h-12 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="qr_color_text" value="{{ $card->custom_qr_settings['color'] ?? '#000000' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg" placeholder="#000000">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">QR Background</label>
                                    <div class="flex gap-3 items-center">
                                        <input type="color" name="qr_background_color" value="{{ $card->custom_qr_settings['background_color'] ?? '#ffffff' }}" class="w-12 h-12 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="qr_background_text" value="{{ $card->custom_qr_settings['background_color'] ?? '#ffffff' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg" placeholder="#ffffff">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">QR Style</label>
                                    <select name="qr_style" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="square" {{ ($card->custom_qr_settings['style'] ?? 'square') === 'square' ? 'selected' : '' }}>Square</option>
                                        <option value="rounded" {{ ($card->custom_qr_settings['style'] ?? '') === 'rounded' ? 'selected' : '' }}>Rounded</option>
                                        <option value="round" {{ ($card->custom_qr_settings['style'] ?? '') === 'round' ? 'selected' : '' }}>Round</option>
                                        <option value="dots" {{ ($card->custom_qr_settings['style'] ?? '') === 'dots' ? 'selected' : '' }}>Dots</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo (optional)</label>
                                    <input type="file" name="qr_logo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    @if(isset($card->custom_qr_settings['logo']))
                                        <p class="text-xs text-green-600 mt-1">Current logo uploaded</p>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo Size (px)</label>
                                    <input type="number" name="qr_logo_size" value="{{ $card->custom_qr_settings['logo_size'] ?? 50 }}" min="20" max="100" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <p class="text-xs text-gray-500 mt-1">Size: 20-100px</p>
                                </div>
                            </div>
                            <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                                <p class="text-sm font-medium text-gray-700 mb-2">QR Preview</p>
                                <div class="flex items-center justify-center bg-white p-4 rounded-lg border border-gray-200">
                                    <img id="qrPreview" src="{{ route('card.qr-image', $card->slug) }}?t={{ time() }}" alt="QR Preview" class="w-48 h-48 rounded-lg">
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-pink-600 text-white font-medium rounded-xl hover:bg-pink-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save QR Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Video Background Tab -->
                <div id="tab-video" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-indigo-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14"/></svg>
                                Video Background
                            </h2>
                        </div>
                        <form id="videoForm" action="{{ route('cards.marketing-ajax', $card) }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video URL</label>
                                <input type="url" name="video_background_url" value="{{ $card->video_background_url }}" placeholder="https://example.com/video.mp4" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">Upload a video file and paste the URL here</p>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-purple-600 text-white font-medium rounded-xl hover:bg-purple-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Video Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Custom Fonts Tab -->
                <div id="tab-fonts" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                                Custom Fonts
                            </h2>
                        </div>
                        <form id="fontsForm" action="{{ route('cards.marketing-ajax', $card) }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Select Your Font Style</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                    @php
                                    $fonts = [
                                        ['name' => 'Poppins', 'family' => 'Poppins, sans-serif', 'category' => 'Modern'],
                                        ['name' => 'Roboto', 'family' => 'Roboto, sans-serif', 'category' => 'Clean'],
                                        ['name' => 'Open Sans', 'family' => 'Open Sans, sans-serif', 'category' => 'Professional'],
                                        ['name' => 'Montserrat', 'family' => 'Montserrat, sans-serif', 'category' => 'Bold'],
                                        ['name' => 'Lato', 'family' => 'Lato, sans-serif', 'category' => 'Friendly'],
                                        ['name' => 'Playfair Display', 'family' => 'Playfair Display, serif', 'category' => 'Elegant'],
                                        ['name' => 'Merriweather', 'family' => 'Merriweather, serif', 'category' => 'Classic'],
                                        ['name' => 'Source Code', 'family' => 'Source Code Pro, monospace', 'category' => 'Tech'],
                                        ['name' => 'Raleway', 'family' => 'Raleway, sans-serif', 'category' => 'Elegant'],
                                        ['name' => 'Ubuntu', 'family' => 'Ubuntu, sans-serif', 'category' => 'Tech'],
                                        ['name' => 'Nunito', 'family' => 'Nunito, sans-serif', 'category' => 'Friendly'],
                                        ['name' => 'Oswald', 'family' => 'Oswald, sans-serif', 'category' => 'Bold'],
                                        ['name' => 'Quicksand', 'family' => 'Quicksand, sans-serif', 'category' => 'Modern'],
                                        ['name' => 'Bebas Neue', 'family' => 'Bebas Neue, sans-serif', 'category' => 'Impact'],
                                        ['name' => 'Archivo', 'family' => 'Archivo, sans-serif', 'category' => 'Professional'],
                                        ['name' => 'Inter', 'family' => 'Inter, sans-serif', 'category' => 'Clean'],
                                        ['name' => 'Outfit', 'family' => 'Outfit, sans-serif', 'category' => 'Modern'],
                                        ['name' => 'Space Grotesk', 'family' => 'Space Grotesk, sans-serif', 'category' => 'Tech'],
                                        ['name' => 'DM Sans', 'family' => 'DM Sans, sans-serif', 'category' => 'Modern'],
                                        ['name' => 'IBM Plex Sans', 'family' => 'IBM Plex Sans, sans-serif', 'category' => 'Professional'],
                                        ['name' => 'Work Sans', 'family' => 'Work Sans, sans-serif', 'category' => 'Clean'],
                                        ['name' => 'Cabin', 'family' => 'Cabin, sans-serif', 'category' => 'Friendly'],
                                        ['name' => 'Josefin Sans', 'family' => 'Josefin Sans, sans-serif', 'category' => 'Vintage'],
                                        ['name' => 'Libre Baskerville', 'family' => 'Libre Baskerville, serif', 'category' => 'Classic'],
                                        ['name' => 'Crimson Text', 'family' => 'Crimson Text, serif', 'category' => 'Elegant'],
                                        ['name' => 'Lora', 'family' => 'Lora, serif', 'category' => 'Elegant'],
                                        ['name' => 'PT Serif', 'family' => 'PT Serif, serif', 'category' => 'Classic'],
                                        ['name' => 'Cinzel', 'family' => 'Cinzel, serif', 'category' => 'Luxury'],
                                    ];
                                    @endphp
                                    @foreach($fonts as $font)
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="custom_font_family" value="{{ $font['family'] }}" {{ ($card->custom_font_family ?? '') === $font['family'] ? 'checked' : '' }} class="sr-only peer">
                                        <div class="p-4 border-2 border-gray-200 rounded-xl hover:border-amber-400 hover:shadow-md peer-checked:border-amber-500 peer-checked:bg-amber-50 transition-all duration-200 group-hover:border-amber-300">
                                            <div class="text-center">
                                                <span class="block text-lg font-medium text-gray-900 mb-1" style="font-family: {{ $font['family'] }}">{{ $font['name'] }}</span>
                                                <span class="block text-xs text-gray-400 uppercase tracking-wider">{{ $font['category'] }}</span>
                                            </div>
                                            <div class="mt-2 text-center">
                                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border-2 {{ ($card->custom_font_family ?? '') === $font['family'] ? 'bg-amber-500 border-amber-500' : 'border-gray-300' }} peer-checked:bg-amber-500 peer-checked:border-amber-500">
                                                    @if(($card->custom_font_family ?? '') === $font['family'])
                                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-6 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-200">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Selected Font Preview</h4>
                                        <p class="text-sm text-gray-500 mt-1">The font you select will be applied to your card template. Each font supports multiple weights for headings and body text.</p>
                                        @if($card->custom_font_family)
                                        <div class="mt-3 p-3 bg-white rounded-lg border border-amber-200">
                                            <p class="text-xs text-gray-500 mb-1">Current Selection:</p>
                                            <p class="text-lg font-medium" style="font-family: '{{ $card->custom_font_family }}'">{{ $card->full_name }}</p>
                                            <p class="text-sm text-gray-600 mt-1" style="font-family: '{{ $card->custom_font_family }}'">The quick brown fox jumps over the lazy dog.</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Save Font Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Animation Tab -->
                <div id="tab-animation" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-500 to-blue-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                                Animated Elements
                            </h2>
                        </div>
                        <form id="animationForm" action="{{ route('cards.marketing-ajax', $card) }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="font-medium text-gray-900">Enable Animations</p>
                                    <p class="text-sm text-gray-500">Add smooth animations to your card</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="animation_enabled" value="1" {{ $card->animation_enabled ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-cyan-600"></div>
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Animation Type</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    @php
                                    $animations = [
                                        ['name' => 'Fade In', 'value' => 'fadeIn'],
                                        ['name' => 'Slide Up', 'value' => 'slideUp'],
                                        ['name' => 'Bounce', 'value' => 'bounce'],
                                        ['name' => 'Pulse', 'value' => 'pulse'],
                                        ['name' => 'Shake', 'value' => 'shake'],
                                        ['name' => 'Zoom', 'value' => 'zoom'],
                                    ];
                                    @endphp
                                    @foreach($animations as $anim)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="animation_type" value="{{ $anim['value'] }}" {{ ($card->animation_type ?? 'fadeIn') === $anim['value'] ? 'checked' : '' }} class="sr-only peer">
                                        <div class="p-3 border-2 border-gray-200 rounded-xl text-center hover:border-gray-300 peer-checked:border-cyan-500 peer-checked:bg-cyan-50 transition">
                                            <span class="text-sm font-medium">{{ $anim['name'] }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-cyan-600 text-white font-medium rounded-xl hover:bg-cyan-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Animation Settings</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Color Theme Tab -->
                <div id="tab-color" class="tab-content hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-red-500 to-pink-500 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4z"/></svg>
                                Color Theme
                            </h2>
                        </div>
                        <form id="colorThemeForm" action="{{ route('cards.color-theme-ajax', $card) }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Primary Color</label>
                                    <div class="flex gap-2">
                                        <input type="color" name="primary_color" value="{{ $card->theme['primary_color'] ?? '#4f46e5' }}" class="w-14 h-14 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="primary_color_text" value="{{ $card->theme['primary_color'] ?? '#4f46e5' }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Secondary Color</label>
                                    <div class="flex gap-2">
                                        <input type="color" name="secondary_color" value="{{ $card->theme['secondary_color'] ?? '#7c3aed' }}" class="w-14 h-14 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="secondary_color_text" value="{{ $card->theme['secondary_color'] ?? '#7c3aed' }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Background Color</label>
                                    <div class="flex gap-2">
                                        <input type="color" name="background_color" value="{{ $card->theme['background_color'] ?? '#ffffff' }}" class="w-14 h-14 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="background_color_text" value="{{ $card->theme['background_color'] ?? '#ffffff' }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Text Color</label>
                                    <div class="flex gap-2">
                                        <input type="color" name="text_color" value="{{ $card->theme['text_color'] ?? '#1f2937' }}" class="w-14 h-14 rounded-lg cursor-pointer border-0">
                                        <input type="text" name="text_color_text" value="{{ $card->theme['text_color'] ?? '#1f2937' }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="ajax-submit-btn px-6 py-2.5 bg-red-600 text-white font-medium rounded-xl hover:bg-red-700 transition flex items-center gap-2">
                                    <svg class="w-5 h-5 hidden loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Save Color Theme</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- AI Tools Tab -->
                <div id="tab-ai" class="tab-content hidden">
                    <!-- AI Settings -->
                    @include('components.ai-settings')
                    
                    <!-- AI Bio Generator -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                        <div class="relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-violet-600 via-indigo-600 to-purple-600"></div>
                            <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                            <div class="relative px-6 py-4 flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                                    AI Bio Generator
                                </h2>
                                <span class="px-3 py-1 bg-white/20 backdrop-blur text-white text-xs font-semibold rounded-full flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                                    AI Powered
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 mb-5">Create professional bios with AI based on your profile information.</p>
                            
                            <!-- Input Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        Your Name
                                    </label>
                                    <input type="text" id="aiBioName" value="{{ $card->first_name }} {{ $card->last_name }}" placeholder="John Doe" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        Designation
                                    </label>
                                    <input type="text" id="aiBioDesignation" value="{{ $card->designation }}" placeholder="Software Engineer" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition">
                                </div>
                            </div>

                            <!-- Tone Selection -->
                            <div class="mb-5">
                                <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                    Writing Style
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="toneOptions">
                                    <label class="bio-tone-option cursor-pointer">
                                        <input type="radio" name="bioTone" value="professional" checked class="sr-only">
                                        <div class="tone-card px-4 py-3 border-2 border-violet-500 bg-violet-50 rounded-xl text-center selected" data-value="professional">
                                            <span class="text-lg">💼</span>
                                            <span class="block text-sm font-medium mt-1 text-violet-700">Professional</span>
                                        </div>
                                    </label>
                                    <label class="bio-tone-option cursor-pointer">
                                        <input type="radio" name="bioTone" value="friendly" class="sr-only">
                                        <div class="tone-card px-4 py-3 border-2 border-gray-200 rounded-xl text-center hover:border-gray-300 transition" data-value="friendly">
                                            <span class="text-lg">😊</span>
                                            <span class="block text-sm font-medium mt-1 text-gray-600">Friendly</span>
                                        </div>
                                    </label>
                                    <label class="bio-tone-option cursor-pointer">
                                        <input type="radio" name="bioTone" value="formal" class="sr-only">
                                        <div class="tone-card px-4 py-3 border-2 border-gray-200 rounded-xl text-center hover:border-gray-300 transition" data-value="formal">
                                            <span class="text-lg">🎩</span>
                                            <span class="block text-sm font-medium mt-1 text-gray-600">Formal</span>
                                        </div>
                                    </label>
                                    <label class="bio-tone-option cursor-pointer">
                                        <input type="radio" name="bioTone" value="casual" class="sr-only">
                                        <div class="tone-card px-4 py-3 border-2 border-gray-200 rounded-xl text-center hover:border-gray-300 transition" data-value="casual">
                                            <span class="text-lg">✨</span>
                                            <span class="block text-sm font-medium mt-1 text-gray-600">Casual</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="button" onclick="generateBio()" id="generateBioBtn" class="w-full px-6 py-4 bg-gradient-to-r from-violet-600 via-indigo-600 to-purple-600 hover:from-violet-700 hover:via-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3 relative overflow-hidden group">
                                <div class="absolute inset-0 bg-white/0 group-hover:bg-white/10 transition-colors"></div>
                                <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                <span class="relative z-10">Generate Professional Bio</span>
                            </button>

                            <!-- Loading State -->
                            <div id="bioLoadingState" class="hidden mt-6">
                                <div class="flex items-center justify-center gap-4 py-10">
                                    <div class="relative">
                                        <div class="w-14 h-14 border-4 border-violet-200 rounded-full"></div>
                                        <div class="absolute top-0 left-0 w-14 h-14 border-4 border-violet-600 rounded-full border-t-transparent animate-spin"></div>
                                    </div>
                                    <div>
                                        <span class="text-gray-700 font-semibold block">AI is crafting your bio...</span>
                                        <span class="text-gray-500 text-sm">Creating personalized content for you</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Generated Bios -->
                            <div id="bioResults" class="hidden mt-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800">Bios Generated Successfully!</p>
                                        <p class="text-sm text-gray-500">Choose the one that best fits your style</p>
                                    </div>
                                </div>
                                <div id="bioOptions" class="space-y-3"></div>
                            </div>
                        </div>
                    </div>

                    <!-- AI Analytics Insights -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-blue-500 px-6 py-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
                                AI Analytics Insights
                            </h2>
                            <span class="px-2 py-1 bg-white/20 rounded text-xs text-white">AI Feature</span>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 mb-4">Get AI-powered insights about your card performance.</p>
                            <div class="space-y-4">
                                <div class="p-4 bg-indigo-50 rounded-xl">
                                    <div class="flex items-center gap-3 mb-2">
                                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                        <span class="font-medium text-indigo-900">Performance Score</span>
                                    </div>
                                    <div class="text-3xl font-bold text-indigo-600" id="aiPerformanceScore">--</div>
                                    <p class="text-sm text-indigo-700 mt-1" id="aiPerformanceMessage">Click below to analyze</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="p-4 bg-green-50 rounded-xl">
                                        <div class="text-2xl font-bold text-green-600">{{ number_format($card->views_count) }}</div>
                                        <div class="text-sm text-green-700">Total Views</div>
                                    </div>
                                    <div class="p-4 bg-blue-50 rounded-xl">
                                        <div class="text-2xl font-bold text-blue-600">{{ number_format($card->qr_scans_count) }}</div>
                                        <div class="text-sm text-blue-700">QR Scans</div>
                                    </div>
                                </div>
                                <button type="button" onclick="getAIInsights()" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-blue-700 transition flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707"/></svg>
                                    Get AI Insights
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

                <!-- Preview Sidebar - Desktop Only -->
                <div class="hidden lg:block w-[480px] flex-shrink-0">
                    <div class="sticky top-6">
                        <!-- Android Phone Frame - Premium Design -->
                        <div class="relative mx-auto" style="width: 360px;">
                            <!-- Phone Container with Shadow -->
                            <div class="relative">
                                <!-- Outer Glow -->
                                <div class="absolute -inset-6 bg-gradient-to-b from-gray-900/30 to-black/50 rounded-[3rem] blur-2xl"></div>
                                
                                <!-- Phone Body - Premium Metal Frame -->
                                <div class="relative bg-gradient-to-b from-[#2d2d2d] via-[#1f1f1f] to-[#151515] rounded-[2.8rem] p-[4px] shadow-2xl shadow-black/60">
                                    <!-- Inner Frame with Metallic Edge -->
                                    <div class="absolute inset-[3px] rounded-[2.6rem] bg-gradient-to-b from-[#404040] via-[#2a2a2a] to-[#1a1a1a]"></div>
                                    
                                    <!-- Phone Screen Container -->
                                    <div class="relative rounded-[2.4rem] overflow-hidden bg-white">
                                        <!-- Status Bar -->
                                        <div class="bg-black/95 backdrop-blur-xl px-6 py-3 flex items-center justify-between text-white text-[11px] font-medium">
                                            <!-- Left Side - Status Icons -->
                                            <div class="flex items-center gap-2.5">
                                                <!-- Signal Bars with gradient -->
                                                <div class="flex items-end gap-[2px] h-3.5">
                                                    <div class="w-[2.5px] h-2 bg-gradient-to-t from-emerald-400 to-emerald-500 rounded-sm"></div>
                                                    <div class="w-[2.5px] h-3 bg-gradient-to-t from-emerald-400 to-emerald-500 rounded-sm"></div>
                                                    <div class="w-[2.5px] h-4 bg-gradient-to-t from-emerald-400 to-emerald-500 rounded-sm"></div>
                                                    <div class="w-[2.5px] h-5 opacity-40 rounded-sm bg-gradient-to-t from-slate-500 to-slate-600"></div>
                                                </div>
                                                
                                                <!-- Network Type -->
                                                <span class="text-[10px] font-semibold tracking-wide">5G</span>
                                                
                                                <!-- WiFi Icon -->
                                                <svg class="w-4 h-4 opacity-80 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/>
                                                </svg>
                                            </div>
                                            
                                            <!-- Center - Punch Hole Camera -->
                                            <div class="absolute left-1/2 -translate-x-1/2 top-0">
                                                <!-- Punch hole with camera lens -->
                                                <div class="w-10 h-10 bg-black rounded-full flex items-center justify-center">
                                                    <!-- Camera lens -->
                                                    <div class="relative w-6 h-6 rounded-full bg-gradient-to-br from-gray-700 via-gray-900 to-black border border-gray-800/50">
                                                        <!-- Lens reflection -->
                                                        <div class="absolute inset-0.5 rounded-full bg-gradient-to-br from-gray-600/20 via-transparent to-transparent"></div>
                                                        <!-- Camera dot -->
                                                        <div class="absolute inset-0 flex items-center justify-center">
                                                            <div class="w-2.5 h-2.5 rounded-full bg-gradient-to-br from-gray-600 to-gray-800 border border-gray-900/30"></div>
                                                        </div>
                                                        <!-- Lens highlights -->
                                                        <div class="absolute top-[2px] left-[3px] w-1.5 h-1 rounded-full bg-white/20"></div>
                                                        <div class="absolute top-[4px] right-[4px] w-0.5 h-0.5 rounded-full bg-white/40"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Right Side -->
                                            <div class="flex items-center gap-3">
                                                <!-- Time -->
                                                <span id="phone-time" class="font-semibold tracking-wide">9:41</span>
                                                
                                                <!-- Battery with percentage -->
                                                <div class="flex items-center gap-1">
                                                    <svg class="w-5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 14">
                                                        <rect x="0" y="1" width="20" height="12" rx="2.5" stroke-width="1.5" fill="rgba(255,255,255,0.1)"/>
                                                        <rect x="21" y="4.5" width="2" height="5" rx="1" fill="currentColor"/>
                                                        <rect x="2" y="3" width="15.5" height="8" rx="1.5" fill="#22c55e"/>
                                                    </svg>
                                                    <span class="text-[10px] opacity-90 font-medium">85%</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Phone Screen Content - Scrollable -->
                                        <div class="h-[640px] overflow-y-auto phone-screen bg-gradient-to-b from-gray-50 to-gray-100" style="scrollbar-width: none; -ms-overflow-style: none;">
                                            <div id="card-preview-container">
                                                @include('partials.card-preview', ['card' => $card])
                                            </div>
                                        </div>

                                        <!-- Navigation Bar - Android 12+ Style -->
                                        <div class="absolute bottom-0 left-0 right-0 h-10 bg-black/95 backdrop-blur-xl flex items-center justify-center">
                                            <!-- Gesture Indicator Line -->
                                            <div class="w-32 h-1 bg-white/30 rounded-full"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Side Buttons - Volume (Left) -->
                                <div class="absolute -left-[3px] top-[130px]">
                                    <div class="w-[3px] h-10 bg-gradient-to-b from-[#4a4a4a] to-[#2a2a2a] rounded-l-sm"></div>
                                </div>
                                <div class="absolute -left-[3px] top-[148px]">
                                    <div class="w-[3px] h-14 bg-gradient-to-b from-[#4a4a4a] to-[#2a2a2a] rounded-l-sm"></div>
                                </div>
                                <div class="absolute -left-[3px] top-[170px]">
                                    <div class="w-[3px] h-16 bg-gradient-to-b from-[#4a4a4a] to-[#2a2a2a] rounded-l-sm"></div>
                                </div>
                                
                                <!-- Side Button - Power (Right) -->
                                <div class="absolute -right-[3px] top-[150px]">
                                    <div class="w-[3px] h-12 bg-gradient-to-b from-[#4a4a4a] to-[#2a2a2a] rounded-r-sm"></div>
                                </div>
                            </div>

                            <!-- Phone Label -->
                            <div class="text-center mt-8">
                                <p class="text-sm font-semibold text-gray-700">Live Mobile Preview</p>
                                <p class="text-xs text-gray-400 mt-1">Updates in real-time</p>
                            </div>
                        </div>

                        <!-- Action Buttons Below Phone -->
                        <div class="mt-6 space-y-3 bg-white rounded-2xl p-4 shadow-lg shadow-gray-200/50 border border-gray-100">
                            <button onclick="copyCardLink()" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 bg-size-200 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-500/25 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                <span>Copy Card Link</span>
                            </button>
                            <a href="{{ route('card.show', $card->slug) }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition border border-gray-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>View Live Card</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- Tailwind CDN for template preview -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Plus Jakarta Sans', 'sans-serif'],
                },
            }
        }
    }
</script>

<style>
    /* Android Phone Frame Custom Scrollbar */
    .phone-screen::-webkit-scrollbar {
        width: 3px;
    }
    .phone-screen::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.02);
    }
    .phone-screen::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.12);
        border-radius: 4px;
    }
    
    /* Smooth scroll behavior for phone preview */
    #card-preview-container {
        scroll-behavior: smooth;
        width: 100%;
        overflow-x: hidden;
    }
    
    /* Mobile template preview styling - force proper sizing */
    #card-preview-container > * {
        max-width: 100% !important;
        width: 100% !important;
    }
    
    /* Template content inside phone preview */
    #card-preview-container .max-w-md {
        max-width: 100% !important;
    }
    
    #card-preview-container .min-h-screen {
        min-height: auto !important;
    }
    
    #card-preview-container .mx-auto {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    /* Ensure inner elements scale properly */
    #card-preview-container * {
        max-width: 100%;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/card-editor.js') }}"></script>
<script>
let socialLinkCount = {{ $card->socialLinks->count() > 0 ? $card->socialLinks->count() : 1 }};
let serviceCount = {{ $card->services->count() > 0 ? $card->services->count() : 1 }};
let portfolioCount = {{ $card->portfolios->count() > 0 ? $card->portfolios->count() : 1 }};

function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-indigo-500', 'text-indigo-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    document.getElementById('tab-' + tabName).classList.remove('hidden');
    const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('border-transparent', 'text-gray-500');
        activeBtn.classList.add('border-indigo-500', 'text-indigo-600');
        
        // Update mobile tab name
        const tabNameSpan = activeBtn.querySelector('span');
        if (tabNameSpan) {
            const text = tabNameSpan.textContent.trim();
            document.getElementById('currentTabName').textContent = text;
        }
    }
}

function selectTemplate(templateId, isLocked, lockPlan) {
    if (isLocked) {
        Toast.warning(lockPlan + ' plan required for this template');
        return;
    }
    
    document.querySelectorAll('.template-card').forEach(card => {
        card.querySelector('div').classList.remove('border-indigo-500', 'shadow-lg');
        card.querySelector('div').classList.add('border-gray-200');
        const check = card.querySelector('.absolute');
        if (check) check.remove();
    });
    
    const selectedCard = document.querySelector(`[data-template="${templateId}"]`);
    selectedCard.querySelector('div').classList.remove('border-gray-200');
    selectedCard.querySelector('div').classList.add('border-indigo-500', 'shadow-lg');
    
    const check = document.createElement('div');
    check.className = 'absolute top-1 right-1 w-5 h-5 bg-indigo-500 rounded-full flex items-center justify-center shadow';
    check.innerHTML = '<i class="fas fa-check text-white text-[10px]"></i>';
    selectedCard.querySelector('div').appendChild(check);
    
    document.getElementById('selectedTemplate').value = templateId;
    
    // Update preview in real-time
    updateTemplatePreview(templateId);
}

async function updateTemplatePreview(templateId) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const previewContainer = document.getElementById('card-preview-container');
    
    console.log('1. Template ID:', templateId);
    
    if (!csrfToken) {
        console.log('ERROR: CSRF token not found');
        return;
    }
    
    if (!previewContainer) {
        console.log('ERROR: Preview container not found');
        return;
    }
    
    console.log('2. CSRF and container found');
    
    try {
        const url = '{{ route("cards.template-preview", $card) }}';
        console.log('3. URL:', url);
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ template: templateId })
        });
        
        console.log('4. Response status:', response.status);
        
        if (!response.ok) {
            console.log('5. Response not OK');
            return;
        }
        
        const data = await response.json();
        console.log('6. Response data:', data);
        
        if (data.success && data.preview_html) {
            console.log('7. Updating preview...');
            previewContainer.innerHTML = data.preview_html;
            console.log('8. Preview updated');
        } else {
            console.log('7. No preview_html in response');
        }
    } catch (error) {
        console.error('9. Error:', error);
    }
}

function addSocialLink() {
    const container = document.getElementById('social-links-container');
    const platforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'tiktok', 'github', 'dribbble', 'behance'];
    const platformsHtml = platforms.map(p => `<option value="${p}">${p.charAt(0).toUpperCase() + p.slice(1)}</option>`).join('');
    
    const div = document.createElement('div');
    div.className = 'flex gap-3 items-center social-link-item';
    div.innerHTML = `
        <select name="social_links[${socialLinkCount}][platform]" class="px-3 py-2 border border-gray-300 rounded-lg">
            ${platformsHtml}
        </select>
        <input type="url" name="social_links[${socialLinkCount}][url]" placeholder="https://" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
        <button type="button" onclick="this.closest('.social-link-item').remove()" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    `;
    container.appendChild(div);
    socialLinkCount++;
}

function addService() {
    const container = document.getElementById('services-container');
    const div = document.createElement('div');
    div.className = 'p-4 bg-gray-50 rounded-xl space-y-3 service-item';
    div.innerHTML = `
        <input type="text" name="services[${serviceCount}][title]" placeholder="Service Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        <textarea name="services[${serviceCount}][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
        <button type="button" onclick="this.closest('.service-item').remove()" class="text-red-500 text-sm">Remove</button>
    `;
    container.appendChild(div);
    serviceCount++;
}

function addPortfolio() {
    const container = document.getElementById('portfolio-container');
    const div = document.createElement('div');
    div.className = 'p-4 bg-gray-50 rounded-xl space-y-3 portfolio-item';
    div.innerHTML = `
        <input type="text" name="portfolios[${portfolioCount}][title]" placeholder="Project Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        <textarea name="portfolios[${portfolioCount}][description]" placeholder="Description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
        <input type="url" name="portfolios[${portfolioCount}][link]" placeholder="Project Link (optional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        <button type="button" onclick="this.closest('.portfolio-item').remove()" class="text-red-500 text-sm">Remove</button>
    `;
    container.appendChild(div);
    portfolioCount++;
}

function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function copyCardLink() {
    const url = '{{ route("card.show", $card->slug) }}';
    navigator.clipboard.writeText(url).then(() => {
        Toast.success('Card link copied to clipboard!');
    });
}

// Real-time Preview System with Debounce
let previewDebounceTimer = null;
const PREVIEW_DEBOUNCE_MS = 600;

function triggerPreviewUpdate() {
    if (previewDebounceTimer) {
        clearTimeout(previewDebounceTimer);
    }
    previewDebounceTimer = setTimeout(() => {
        updatePreview();
    }, PREVIEW_DEBOUNCE_MS);
}

async function updatePreview() {
    const form = document.getElementById('basicInfoForm');
    if (!form) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const previewContainer = document.getElementById('card-preview-container');
    
    // Get form values
    const formData = new FormData();
    formData.append('first_name', form.querySelector('[name="first_name"]')?.value || '');
    formData.append('last_name', form.querySelector('[name="last_name"]')?.value || '');
    formData.append('designation', form.querySelector('[name="designation"]')?.value || '');
    formData.append('company_name', form.querySelector('[name="company_name"]')?.value || '');
    formData.append('email', form.querySelector('[name="email"]')?.value || '');
    formData.append('phone', form.querySelector('[name="phone"]')?.value || '');
    formData.append('whatsapp', form.querySelector('[name="whatsapp"]')?.value || '');
    formData.append('website', form.querySelector('[name="website"]')?.value || '');
    formData.append('address', form.querySelector('[name="address"]')?.value || '');
    formData.append('bio', form.querySelector('[name="bio"]')?.value || '');
    
    try {
        const response = await fetch('{{ route("cards.preview-ajax", $card) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });
        
        if (!response.ok) {
            return;
        }
        
        const data = await response.json();
        
        if (data.preview_html) {
            previewContainer.innerHTML = data.preview_html;
        }
    } catch (error) {
        // Silently fail for preview updates
    }
}

function updatePreviewFromForm() {
    // Trigger debounced preview update with current form data
    triggerPreviewUpdate();
}

// Initialize AJAX forms
document.addEventListener('DOMContentLoaded', function() {
    // Update phone time
    function updatePhoneTime() {
        const now = new Date();
        const hours = now.getHours();
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const timeEl = document.getElementById('phone-time');
        if (timeEl) {
            timeEl.textContent = `${hours}:${minutes}`;
        }
    }
    updatePhoneTime();
    setInterval(updatePhoneTime, 60000);
    
    // Real-time preview for text inputs
    const textInputs = document.querySelectorAll('#basicInfoForm input[type="text"], #basicInfoForm input[type="email"], #basicInfoForm input[type="tel"], #basicInfoForm input[type="url"], #basicInfoForm textarea');
    textInputs.forEach(input => {
        input.addEventListener('input', function() {
            updatePreviewFromForm();
        });
    });
    
    // Profile photo preview
    const profilePhotoInput = document.querySelector('#basicInfoForm input[name="profile_photo"]');
    if (profilePhotoInput) {
        profilePhotoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewImg = document.querySelector('#card-preview-container img');
                    if (previewImg) {
                        previewImg.src = e.target.result;
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
    
    // Handle all AJAX form submissions
    document.querySelectorAll('form').forEach(form => {
        if (form.id && form.action) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const formId = this.id;
                const btn = this.querySelector('.ajax-submit-btn');
                if (!btn) return;
                
                const loadingIcon = btn.querySelector('.loading-icon');
                const btnText = btn.querySelector('span');
                
                btn.disabled = true;
                loadingIcon.classList.remove('hidden');
                btnText.textContent = 'Saving...';
                
                const formData = new FormData(this);
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                
                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    
                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        // If not JSON, check for redirect or success
                        if (response.redirected) {
                            Toast.success('Changes saved successfully!');
                            btn.disabled = false;
                            loadingIcon.classList.add('hidden');
                            btnText.textContent = 'Save Changes';
                            return;
                        }
                        // Try to parse anyway
                        const text = await response.text();
                        if (text.includes('success') || response.ok) {
                            Toast.success('Changes saved successfully!');
                        } else {
                            throw new Error('Invalid response');
                        }
                        btn.disabled = false;
                        loadingIcon.classList.add('hidden');
                        btnText.textContent = 'Save Changes';
                        return;
                    }
                    
                    const data = await response.json();
                    
                    btn.disabled = false;
                    loadingIcon.classList.add('hidden');
                    btnText.textContent = 'Save Changes';
                    
                    if (response.ok && data.success) {
                        Toast.success(data.message);
                        
                        if (data.preview_html) {
                            document.getElementById('card-preview-container').innerHTML = data.preview_html;
                        }
                        
                        // Update preview elements
                        if (data.card) {
                            if (data.card.first_name || data.card.last_name) {
                                const previewNameEl = document.getElementById('preview-name');
                                if (previewNameEl) previewNameEl.textContent = (data.card.first_name || '') + ' ' + (data.card.last_name || '');
                            }
                            if (data.card.designation) {
                                const previewDesEl = document.getElementById('preview-designation');
                                if (previewDesEl) previewDesEl.textContent = data.card.designation;
                            }
                            if (data.card.profile_photo) {
                                const previewPhotoEl = document.getElementById('preview-profile-container');
                                if (previewPhotoEl) {
                                    previewPhotoEl.innerHTML = 
                                        `<img src="/storage/${data.card.profile_photo}" class="w-20 h-20 rounded-2xl mx-auto mb-3 border-4 border-white/30 shadow-lg object-cover">`;
                                }
                            }
                        }
                    } else {
                        Toast.error(data.message || 'An error occurred');
                    }
                } catch (error) {
                    console.error('Save error:', error);
                    btn.disabled = false;
                    loadingIcon.classList.add('hidden');
                    btnText.textContent = 'Save Changes';
                    Toast.error('Unable to save. Please try again.');
                }
            });
        }
    });
    
    // Sync color inputs
    document.querySelectorAll('input[type="color"]').forEach(input => {
        input.addEventListener('input', function() {
            const textInput = this.parentElement.querySelector('input[type="text"]');
            if (textInput) {
                textInput.value = this.value;
            }
        });
    });
});

// Tone Selection Handler
document.querySelectorAll('.tone-card').forEach(card => {
    card.addEventListener('click', function() {
        const parent = this.closest('#toneOptions');
        parent.querySelectorAll('.tone-card').forEach(c => {
            c.classList.remove('border-violet-500', 'bg-violet-50', 'selected');
            c.classList.add('border-gray-200');
            c.querySelector('span:last-child').classList.remove('text-violet-700');
            c.querySelector('span:last-child').classList.add('text-gray-600');
        });
        this.classList.remove('border-gray-200');
        this.classList.add('border-violet-500', 'bg-violet-50', 'selected');
        this.querySelector('span:last-child').classList.remove('text-gray-600');
        this.querySelector('span:last-child').classList.add('text-violet-700');
        this.previousElementSibling.checked = true;
    });
});

function generateBio() {
    const nameInput = document.getElementById('aiBioName').value.trim();
    const designation = document.getElementById('aiBioDesignation').value.trim();
    const tone = document.querySelector('input[name="bioTone"]:checked')?.value || 'professional';
    
    if (!nameInput) {
        Toast.warning('Please enter your name');
        return;
    }
    
    const nameParts = nameInput.split(' ');
    const firstName = nameParts[0] || '';
    const lastName = nameParts.slice(1).join(' ') || '';
    
    const btn = document.getElementById('generateBioBtn');
    const bioResults = document.getElementById('bioResults');
    const bioOptions = document.getElementById('bioOptions');
    const loadingState = document.getElementById('bioLoadingState');
    
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Generating...';
    
    bioResults.classList.add('hidden');
    loadingState.classList.remove('hidden');
    
    fetch('{{ route("ai.generate-bio") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            first_name: firstName,
            last_name: lastName,
            designation: designation,
            company_name: '{{ $card->company_name ?? "" }}',
            services: [],
            tone: tone
        })
    })
    .then(response => response.json())
    .then(data => {
        loadingState.classList.add('hidden');
        bioResults.classList.remove('hidden');
        bioOptions.innerHTML = '';
        
        if (data.error) {
            bioOptions.innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-600">' + data.error + '</div>';
            return;
        }
        
        const bios = [
            { label: 'Short Bio', text: data.short, icon: '📝', desc: 'Perfect for quick introductions' },
            { label: 'Medium Bio', text: data.medium, icon: '📄', desc: 'Ideal for social media profiles' },
            { label: 'Long Bio', text: data.long, icon: '📋', desc: 'Best for detailed descriptions' }
        ];
        
        bios.forEach((bio, index) => {
            if (bio.text) {
                const div = document.createElement('div');
                div.className = 'group bg-gradient-to-br from-gray-50 to-white rounded-xl border-2 border-gray-200 hover:border-violet-300 hover:shadow-md transition-all p-5';
                div.innerHTML = `
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="text-2xl">${bio.icon}</span>
                                <div>
                                    <span class="text-sm font-bold text-violet-600 uppercase tracking-wide">${bio.label}</span>
                                    <p class="text-xs text-gray-500">${bio.desc}</p>
                                </div>
                            </div>
                            <p class="text-gray-700 leading-relaxed bio-text">${bio.text}</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <button onclick="copyBioText(this, '${bio.text.replace(/'/g, "\\'").replace(/\n/g, ' ')}')" class="flex-shrink-0 px-4 py-2 bg-white text-gray-700 text-sm font-semibold rounded-lg border border-gray-200 hover:bg-gray-50 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" /></svg>
                                Copy
                            </button>
                            <button onclick="useBio('${bio.text.replace(/'/g, "\\'").replace(/\n/g, ' ')}')" class="flex-shrink-0 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-sm font-semibold rounded-lg hover:from-green-600 hover:to-emerald-600 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                Use
                            </button>
                        </div>
                    </div>
                `;
                bioOptions.appendChild(div);
            }
        });
        
        Toast.success('Bios generated successfully!');
    })
    .catch((error) => {
        console.error('Error:', error);
        loadingState.classList.add('hidden');
        bioResults.classList.remove('hidden');
        bioOptions.innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-600">Error generating bio. Please try again.</div>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg> Generate Professional Bio';
    });
}

function copyBioText(btn, text) {
    navigator.clipboard.writeText(text).then(() => {
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Copied!';
        btn.classList.add('bg-green-100', 'border-green-300');
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.classList.remove('bg-green-100', 'border-green-300');
        }, 2000);
    });
}

function useBio(text) {
    const textarea = document.getElementById('bio');
    if (textarea) {
        textarea.value = text;
        Toast.success('Bio applied to your card description!');
    } else {
        Toast.success('Bio copied to clipboard!');
        navigator.clipboard.writeText(text);
    }
    document.getElementById('bioResults').classList.add('hidden');
}

function useGeneratedBio() {
    const bio = document.getElementById('aiBioOutput').value;
    const textarea = document.getElementById('bio');
    if (textarea) {
        textarea.value = bio;
    }
    Toast.success('Bio saved!');
}

function getAIInsights() {
    const views = {{ $card->views_count }};
    const scans = {{ $card->qr_scans_count }};
    
    let score = 0;
    if (views > 100) score += 30;
    else if (views > 50) score += 20;
    else if (views > 10) score += 10;
    
    if (scans > 50) score += 30;
    else if (scans > 20) score += 20;
    else if (scans > 5) score += 10;
    
    if ({{ $card->socialLinks->count() }} > 0) score += 10;
    if ({{ $card->services->count() }} > 0) score += 10;
    if ({{ $card->portfolios->count() }} > 0) score += 10;
    if ('{{ $card->designation }}') score += 5;
    
    score = Math.min(score, 100);
    
    document.getElementById('aiPerformanceScore').textContent = score + '/100';
    
    let message = '';
    if (score >= 80) message = 'Excellent! Your card is performing very well.';
    else if (score >= 60) message = 'Good performance! Keep optimizing.';
    else if (score >= 40) message = 'Room for improvement. Add more content.';
    else message = 'Getting started! Add more details to your card.';
    
    document.getElementById('aiPerformanceMessage').textContent = message;
    Toast.success('AI insights generated!');
}
</script>
@endpush
@endsection
