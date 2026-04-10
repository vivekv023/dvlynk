@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('cards.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h2 class="font-bold text-xl text-gray-800">Marketing & Analytics Settings</h2>
            </div>
            <a href="{{ route('cards.edit', $card) }}" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                </svg>
                Back to Edit
            </a>
        </div>
        
        <form action="{{ route('cards.marketing.update', $card) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @feature('facebook-pixel')
                <!-- Facebook Pixel -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Facebook Pixel</h3>
                                <p class="text-blue-100 text-xs">Track conversions and optimize ads</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Facebook Pixel ID</label>
                            <input type="text" name="facebook_pixel_id" value="{{ old('facebook_pixel_id', $card->facebook_pixel_id) }}" 
                                placeholder="1234567890"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Enter your Facebook Pixel ID (numbers only)</p>
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-gray-400 to-gray-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Facebook Pixel</h3>
                                <p class="text-gray-200 text-xs">Upgrade to unlock</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 text-center">
                        <a href="{{ route('plans.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            Upgrade to Pro
                        </a>
                    </div>
                </div>
                @endfeature

                @feature('google-analytics')
                <!-- Google Analytics -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-red-600 to-orange-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.84 2.998c-.668 0-1.344.089-2 .266v2.258c-.656-.124-1.322-.187-2-.187-4.418 0-8 3.582-8 8 0 1.53.432 2.967 1.177 4.206l-1.104 1.104c-.552-.783-.872-1.754-.872-2.81 0-3.167 2.571-5.737 5.737-5.737.678 0 1.328.119 1.93.329l.946-2.243c-.762-.301-1.584-.466-2.434-.466-4.418 0-8 3.582-8 8s3.582 8 8 8c2.209 0 4.156-1.001 5.381-2.558l1.113 1.113C19.659 21.932 16.467 23 13 23c-5.514 0-10-4.486-10-10 0-2.138.674-4.139 1.816-5.741l1.236 1.236C4.261 9.548 3 11.602 3 14c0 4.418 3.582 8 8 8 2.057 0 3.955-.78 5.358-2.045l1.205 1.205C16.043 22.736 14.214 23.75 12.083 23.75c-5.514 0-10-4.486-10-10 0-2.479.906-4.752 2.405-6.466l1.36 1.36C4.408 10.001 3 12.324 3 15c0 3.866 3.134 7 7 7 1.821 0 3.503-.697 4.777-1.845l1.205 1.205C14.799 22.544 12.622 23.25 10.25 23.25c-5.514 0-10-4.486-10-10 0-2.622.997-5.026 2.634-6.822l1.442 1.442C2.929 8.996 2 11.352 2 14c0 4.418 3.582 8 8 8 2.413 0 4.612-.998 6.264-2.624l1.221 1.221C15.794 21.778 13.357 22.75 10.75 22.75c-5.514 0-10-4.486-10-10 0-3.098 1.411-5.901 3.678-7.961l1.513 1.513C4.641 7.854 3.25 10.513 3.25 13.5c0 4.142 3.357 7.5 7.5 7.5 2.021 0 3.867-.801 5.25-2.113l1.238 1.238C15.457 21.299 13.323 22.25 11 22.25c-5.514 0-10-4.486-10-10 0-3.519 1.806-6.665 4.513-8.523l1.568 1.568C4.879 7.086 3.25 9.835 3.25 13c0 4.418 3.582 8 8 8 2.485 0 4.743-1.137 6.22-2.922l1.268 1.268C16.987 20.597 14.636 21.75 12 21.75c-5.514 0-10-4.486-10-10 0-2.775 1.135-5.306 2.986-7.176l1.539 1.539C4.879 6.856 3.25 9.621 3.25 12.75c0 4.418 3.582 8 8 8 2.622 0 5.001-1.262 6.516-3.221l1.276 1.276C17.484 20.044 14.955 21.25 12.25 21.25c-5.514 0-10-4.486-10-10 0-3.098 1.406-5.901 3.678-7.961l1.513 1.513C5.879 5.856 4.25 8.621 4.25 11.75c0 4.418 3.582 8 8 8 2.485 0 4.743-1.137 6.22-2.922l1.268 1.268C16.987 18.597 14.636 19.75 12 19.75c-5.514 0-10-4.486-10-10 0-2.775 1.135-5.306 2.986-7.176l1.539 1.539C4.879 4.856 3.25 7.621 3.25 10.75c0 4.418 3.582 8 8 8 2.157 0 4.123-.855 5.561-2.268l1.308 1.308C16.427 18.912 14.184 19.75 11.75 19.75c-5.514 0-10-4.486-10-10 0-2.622.997-5.026 2.634-6.822l1.442 1.442C2.929 6.996 2 9.352 2 12c0 4.418 3.582 8 8 8 1.613 0 3.109-.48 4.402-1.311l1.336 1.336C14.218 21.454 11.903 22.25 9.5 22.25c-5.514 0-10-4.486-10-10 0-2.622.997-5.026 2.634-6.822l1.442 1.442C.929 8.996 0 11.352 0 14c0 5.514 4.486 10 10 10 2.209 0 4.226-.719 5.879-1.937l1.28 1.28C15.589 23.908 13.084 24.75 10.5 24.75c-5.514 0-10-4.486-10-10 0-2.775 1.135-5.306 2.986-7.176l1.539 1.539C2.879 10.856 1.25 13.621 1.25 16.75c0 5.514 4.486 10 10 10 2.485 0 4.743-1.137 6.22-2.922l1.268 1.268C16.987 26.597 14.636 27.75 12 27.75c-5.514 0-10-4.486-10-10 0-3.098 1.406-5.901 3.678-7.961l1.513 1.513C5.879 11.856 4.25 14.621 4.25 17.75c0 5.514 4.486 10 10 10 2.485 0 4.743-1.137 6.22-2.922l1.268 1.268C20.987 26.597 18.636 27.75 16 27.75c-.379 0-.752-.021-1.121-.062l1.309 1.309C15.078 28.391 13.584 28.75 12 28.75c-5.514 0-10-4.486-10-10 0-2.775 1.135-5.306 2.986-7.176l1.539 1.539C4.879 14.856 3.25 17.621 3.25 20.75c0 5.514 4.486 10 10 10 3.193 0 6.053-1.498 7.891-3.825l1.317 1.317C20.473 29.456 16.867 30.25 13 30.25c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C4.342 12.92 2.25 15.773 2.25 19c0 6.075 4.925 11 11 11 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C20.234 28.164 16.378 29.75 12.25 29.75c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C4.246 12.876 2.25 15.629 2.25 18.75c0 5.514 4.486 10 10 10 2.622 0 5.001-1.012 6.516-2.621l1.276 1.276C18.484 28.044 15.205 29.25 11.75 29.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C3.462 12.773 1.25 15.702 1.25 19c0 5.514 4.486 10 10 10 2.965 0 5.65-1.294 7.559-3.399l1.309 1.309C18.505 28.473 14.769 29.75 10.75 29.75c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C2.462 13.273.25 16.202.25 19.5c0 5.514 4.486 10 10 10 2.965 0 5.65-1.294 7.559-3.399l1.309 1.309C17.505 27.473 13.769 28.75 9.75 28.75c-.207 0-.412-.005-.616-.015l1.295 1.295C9.113 29.674 8.438 29.75 7.75 29.75c-5.514 0-10-4.486-10-10 0-2.775 1.135-5.306 2.986-7.176l1.539 1.539C.879 15.356-.75 18.621-.75 22.25c0 5.514 4.486 10 10 10 3.357 0 6.361-1.658 8.164-4.205l1.339 1.339C17.284 30.835 13.813 31.75 10.083 31.75c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C1.425 13.92-.75 17.273-.75 21c0 5.514 4.486 10 10 10 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C16.317 29.664 12.461 31.25 8.333 31.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C.329 13.876-1.75 17.129-1.75 20.75c0 5.514 4.486 10 10 10 3.193 0 6.053-1.498 7.891-3.825l1.317 1.317C16.556 28.956 12.95 29.75 9.083 29.75c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C.425 10.92-1.75 14.273-1.75 18c0 5.514 4.486 10 10 10 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C15.317 26.664 11.461 28.25 7.333 28.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C-.671 10.876-2.75 13.629-2.75 16.75c0 5.514 4.486 10 10 10 2.885 0 5.492-1.219 7.327-3.221l1.321 1.321C15.284 26.288 11.659 27.25 7.833 27.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C-.671 10.273-2.75 12.702-2.75 15.25c0 5.514 4.486 10 10 10 3.357 0 6.361-1.658 8.164-4.205l1.339 1.339C15.284 23.835 11.813 24.75 8.083 24.75c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C-.425 5.92-2.75 9.273-2.75 13c0 5.514 4.486 10 10 10 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C14.317 21.664 10.461 23.25 6.333 23.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C-2.671 5.876-4.75 8.129-4.75 11.25c0 5.514 4.486 10 10 10 2.965 0 5.65-1.294 7.559-3.399l1.309 1.309C14.505 19.473 10.769 20.75 6.75 20.75c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C-2.671 3.273-4.75 5.702-4.75 8.25c0 5.514 4.486 10 10 10 3.357 0 6.361-1.658 8.164-4.205l1.339 1.339C14.284 16.835 10.813 17.75 7.083 17.75c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C-.425 4.92-2.75 8.273-2.75 12c0 5.514 4.486 10 10 10 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C14.317 20.664 10.461 22.25 6.333 22.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C-2.671 4.876-4.75 7.129-4.75 10.25c0 5.514 4.486 10 10 10 2.885 0 5.492-1.219 7.327-3.221l1.321 1.321C14.284 18.288 10.659 19.25 6.833 19.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C-2.671 1.273-4.75 3.702-4.75 6.25c0 5.514 4.486 10 10 10 3.357 0 6.361-1.658 8.164-4.205l1.339 1.339C14.284 14.835 10.813 15.75 7.083 15.75c-6.627 0-12-5.373-12-12 0-3.313 1.341-6.314 3.516-8.485l1.491 1.491C-.425 3.92-2.75 7.273-2.75 11c0 5.514 4.486 10 10 10 2.897 0 5.532-1.123 7.536-2.971l1.299 1.299C14.317 19.664 10.461 21.25 6.333 21.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.317 1.402-6.312 3.647-8.502l1.514 1.514C-2.671 3.876-4.75 6.129-4.75 9.25c0 5.514 4.486 10 10 10 2.885 0 5.492-1.219 7.327-3.221l1.321 1.321C14.284 17.288 10.659 18.25 6.833 18.25c-6.351 0-11.5-5.149-11.5-11.5 0-3.185 1.294-6.066 3.366-8.153l1.511 1.511C-2.671 1.273-4.75 3.702-4.75 6.25c0 5.514 4.486 10 10 10 3.357 0 6.361-1.658 8.164-4.205l1.339 1.339C22.84 14.998 22.84 15 22.84 15v2.998z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Google Analytics</h3>
                                <p class="text-red-100 text-xs">Track website traffic and user behavior</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Google Analytics Measurement ID</label>
                            <input type="text" name="google_analytics_id" value="{{ old('google_analytics_id', $card->google_analytics_id) }}" 
                                placeholder="G-XXXXXXXXXX"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Enter your GA4 Measurement ID (e.g., G-XXXXXXXXXX)</p>
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-green-600 to-teal-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">SEO Settings</h3>
                                <p class="text-green-100 text-xs">Optimize your card for search engines</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">SEO Title</label>
                            <input type="text" name="seo_title" value="{{ old('seo_title', $card->seo_title) }}" 
                                placeholder="{{ $card->full_name }} - {{ $card->designation ?? 'Digital Card' }}"
                                maxlength="70"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1"><span id="seoTitleCount">0</span>/70 characters</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">SEO Description</label>
                            <textarea name="seo_description" rows="3" 
                                maxlength="160"
                                placeholder="Learn about {{ $card->full_name }} - {{ $card->designation ?? 'Professional' }} at {{ $card->company_name ?? 'their company' }}"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition">{{ old('seo_description', $card->seo_description) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1"><span id="seoDescCount">0</span>/160 characters</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">SEO Keywords</label>
                            <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $card->seo_keywords) }}" 
                                placeholder="digital card, visiting card, {{ $card->designation ?? 'professional' }}, {{ $card->company_name ?? 'business' }}"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Separate keywords with commas</p>
                        </div>
                    </div>
                </div>

                <!-- Video Background -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Video Background</h3>
                                <p class="text-purple-100 text-xs">Add an intro video to your card</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Video URL</label>
                            <input type="url" name="video_background_url" value="{{ old('video_background_url', $card->video_background_url) }}" 
                                placeholder="https://example.com/video.mp4"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Enter a direct link to an MP4 video file (recommended: less than 5MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Custom Fonts -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Custom Fonts</h3>
                                <p class="text-orange-100 text-xs">Use custom fonts on your card</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Font Family Name</label>
                            <input type="text" name="custom_font_family" value="{{ old('custom_font_family', $card->custom_font_family) }}" 
                                placeholder="Poppins, Roboto, Open Sans"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Google Fonts URL (optional)</label>
                            <input type="url" name="custom_font_url" value="{{ old('custom_font_url', $card->custom_font_url) }}" 
                                placeholder="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Get your font URL from <a href="https://fonts.google.com" target="_blank" class="text-orange-500 underline">Google Fonts</a></p>
                        </div>
                    </div>
                </div>

                <!-- Animations -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-cyan-500 to-blue-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Animations</h3>
                                <p class="text-cyan-100 text-xs">Add animations to your card</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Enable Animations</label>
                                <p class="text-xs text-gray-500">Show subtle animations when loading</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="animation_enabled" value="1" {{ $card->animation_enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Animation Style</label>
                            <select name="animation_type" class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 outline-none transition bg-white dark:bg-gray-700">
                                <option value="fade" {{ $card->animation_type == 'fade' ? 'selected' : '' }}>Fade In</option>
                                <option value="slide" {{ $card->animation_type == 'slide' ? 'selected' : '' }}>Slide Up</option>
                                <option value="zoom" {{ $card->animation_type == 'zoom' ? 'selected' : '' }}>Zoom In</option>
                                <option value="bounce" {{ $card->animation_type == 'bounce' ? 'selected' : '' }}>Bounce</option>
                                <option value="none" {{ $card->animation_type == 'none' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Calendly Integration -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.5 3h-15A1.5 1.5 0 003 4.5v15A1.5 1.5 0 004.5 21h15a1.5 1.5 0 001.5-1.5v-15A1.5 1.5 0 0019.5 3zM12 17a5 5 0 110-10 5 5 0 010 10z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Video Call Booking (Calendly)</h3>
                                <p class="text-blue-100 text-xs">Let visitors book a call with you</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Calendly URL</label>
                            <input type="url" name="calendly_url" value="{{ old('calendly_url', $card->calendly_url) }}" 
                                placeholder="https://calendly.com/your-username/30min"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Enter your Calendly event link. <a href="https://calendly.com" target="_blank" class="text-blue-500 underline">Get your link</a></p>
                        </div>
                    </div>
                </div>

                <!-- Password Protection -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-red-600 to-rose-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Password Protection</h3>
                                <p class="text-red-100 text-xs">Protect your card with a password</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Enable Password</label>
                                <p class="text-xs text-gray-500">Require password to view card</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="password_enabled" value="1" {{ $card->password_enabled ? 'checked' : '' }} class="sr-only peer" onchange="togglePasswordField()">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 dark:peer-focus:ring-red-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-red-600"></div>
                            </label>
                        </div>
                        <div id="passwordField" class="{{ $card->password_enabled ? '' : 'hidden' }}">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                            <input type="password" name="password" value="" 
                                placeholder="Enter password (min 4 characters)"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current password</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all shadow-lg hover:shadow-xl">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.querySelector('input[name="seo_title"]');
            const descInput = document.querySelector('textarea[name="seo_description"]');
            const titleCount = document.getElementById('seoTitleCount');
            const descCount = document.getElementById('seoDescCount');

            if (titleInput) {
                titleInput.addEventListener('input', function() {
                    titleCount.textContent = this.value.length;
                    titleCount.className = this.value.length > 60 ? 'text-red-500' : 'text-green-500';
                });
                titleInput.dispatchEvent(new Event('input'));
            }

            if (descInput) {
                descInput.addEventListener('input', function() {
                    descCount.textContent = this.value.length;
                    descCount.className = this.value.length > 150 ? 'text-red-500' : 'text-green-500';
                });
                descInput.dispatchEvent(new Event('input'));
            }
        });

        function togglePasswordField() {
            const checkbox = document.querySelector('input[name="password_enabled"]');
            const field = document.getElementById('passwordField');
            if (checkbox.checked) {
                field.classList.remove('hidden');
            } else {
                field.classList.add('hidden');
            }
        }
    </script>
@endsection
