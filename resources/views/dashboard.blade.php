@extends('layouts.app')

@section('content')
<div class="py-6 px-4">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @php
        $adSettings = \App\Models\AdSetting::getSettings();
        $isFreeUser = !Auth::user()->current_plan || Auth::user()->current_plan->name === 'Free';
        @endphp
        
        @if($adSettings->ads_enabled && $adSettings->show_on_dashboard && (!$adSettings->show_to_free_users_only || $isFreeUser))
        <div class="mb-6">
            <x-google-ad slot="{{ $adSettings->ad_slot_dashboard }}" height="90px" format="horizontal" />
        </div>
        @endif
        
        <div class="mb-8">
            <div class="relative overflow-hidden bg-gradient-to-br from-primary-600 via-primary-500 to-accent-500 rounded-2xl p-8 text-white shadow-xl shadow-primary-500/25">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.08"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
                <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute -left-10 -bottom-10 w-60 h-60 bg-accent-400/20 rounded-full blur-3xl"></div>
                <div class="relative">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! <span class="inline-block animate-wiggle">👋</span></h1>
                            <p class="text-primary-100 text-lg">Here's an overview of your digital cards performance.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('cards.create') }}" class="inline-flex items-center gap-2 bg-white text-primary-600 font-semibold px-6 py-3 rounded-xl hover:bg-primary-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create New Card
                            </a>
                            <a href="{{ route('cards.index') }}" class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/30 transition-all border border-white/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                View All Cards
                            </a>
                        </div>
                    </div>
                    
                    @if(Auth::user()->current_plan)
                    <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium border border-white/20">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        {{ Auth::user()->current_plan->name }} Plan Active
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary-500/25 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <span class="flex items-center gap-1 text-xs font-medium text-green-600 bg-green-100 dark:bg-green-900/30 dark:text-green-400 px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                        +12%
                    </span>
                </div>
                <p class="text-sm font-medium text-surface-500 dark:text-surface-400">Total Cards</p>
                <p class="text-3xl font-bold text-surface-900 dark:text-white mt-1">{{ $cardsCount }}</p>
                <div class="mt-3 flex items-center text-xs text-surface-400">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    All time
                </div>
            </div>

            <div class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <span class="flex items-center gap-1 text-xs font-medium text-green-600 bg-green-100 dark:bg-green-900/30 dark:text-green-400 px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                        +8%
                    </span>
                </div>
                <p class="text-sm font-medium text-surface-500 dark:text-surface-400">Total Views</p>
                <p class="text-3xl font-bold text-surface-900 dark:text-white mt-1">{{ number_format($totalViews) }}</p>
                <div class="mt-3 flex items-center text-xs text-surface-400">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    This month
                </div>
            </div>

            <div class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-accent-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-accent-500/25 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <span class="flex items-center gap-1 text-xs font-medium text-green-600 bg-green-100 dark:bg-green-900/30 dark:text-green-400 px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                        +24%
                    </span>
                </div>
                <p class="text-sm font-medium text-surface-500 dark:text-surface-400">QR Scans</p>
                <p class="text-3xl font-bold text-surface-900 dark:text-white mt-1">{{ number_format($totalQrScans) }}</p>
                <div class="mt-3 flex items-center text-xs text-surface-400">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    This month
                </div>
            </div>

            <div class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="flex items-center gap-1 text-xs font-medium text-green-600 bg-green-100 dark:bg-green-900/30 dark:text-green-400 px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                        +18%
                    </span>
                </div>
                <p class="text-sm font-medium text-surface-500 dark:text-surface-400">Total Leads</p>
                <p class="text-3xl font-bold text-surface-900 dark:text-white mt-1">{{ number_format($totalLeads) }}</p>
                <div class="mt-3 flex items-center text-xs text-surface-400">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    All time
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8 mb-8">
            <div class="lg:col-span-2 bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft">
                <h2 class="text-lg font-semibold text-surface-900 dark:text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Recent Activity
                </h2>
                <div class="space-y-4">
                    @forelse($recentCards as $card)
                    <div class="flex items-center gap-4 p-4 bg-surface-50 dark:bg-surface-700/50 rounded-xl hover:bg-surface-100 dark:hover:bg-surface-700 transition-colors group">
                        <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-14 h-14 rounded-xl object-cover shadow-md group-hover:scale-105 transition-transform">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-surface-900 dark:text-white group-hover:text-primary-600 transition-colors">{{ $card->full_name }}</p>
                            <p class="text-sm text-surface-500 dark:text-surface-400">{{ $card->designation ?? 'No designation' }} {{ $card->company_name ? '• ' . $card->company_name : '' }}</p>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <div class="text-center">
                                <p class="font-bold text-surface-900 dark:text-white">{{ $card->views_count }}</p>
                                <p class="text-xs text-surface-400">Views</p>
                            </div>
                            <div class="text-center">
                                <p class="font-bold text-surface-900 dark:text-white">{{ $card->qr_scans_count }}</p>
                                <p class="text-xs text-surface-400">Scans</p>
                            </div>
                            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $card->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-surface-200 text-surface-600 dark:bg-surface-600 dark:text-surface-300' }}">
                                {{ $card->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-surface-100 dark:bg-surface-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-surface-900 dark:text-white mb-2">No cards yet</h3>
                        <p class="text-surface-500 dark:text-surface-400 mb-4">Create your first digital business card to get started.</p>
                        <a href="{{ route('cards.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 gradient-primary text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create First Card
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft">
                <h2 class="text-lg font-semibold text-surface-900 dark:text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Recent Leads
                </h2>
                @if($recentLeads->isEmpty())
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-surface-100 dark:bg-surface-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <p class="text-surface-500 dark:text-surface-400 text-sm">No leads yet. Share your card to get leads!</p>
                </div>
                @else
                <div class="space-y-4">
                    @foreach($recentLeads as $lead)
                    <div class="flex items-center gap-4 p-3 bg-surface-50 dark:bg-surface-700/50 rounded-xl hover:bg-surface-100 dark:hover:bg-surface-700 transition-colors group">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-accent-500 rounded-xl flex items-center justify-center text-white text-sm font-bold shadow-md">
                            {{ strtoupper(substr($lead->name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-surface-900 dark:text-white truncate">{{ $lead->name }}</p>
                            <p class="text-sm text-surface-500 dark:text-surface-400 truncate">{{ $lead->email }}</p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full 
                            @switch($lead->status)
                                @case('new') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 @break
                                @case('contacted') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @break
                                @case('qualified') bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400 @break
                                @case('closed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 @break
                                @default bg-surface-200 text-surface-600 dark:bg-surface-600 dark:text-surface-300
                            @endswitch">
                            {{ ucfirst($lead->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('leads.index') }}" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 border border-primary-200 dark:border-primary-700 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors">
                    View All Leads
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
                @endif
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('cards.create') }}" class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300 flex items-center gap-4 hover:border-primary-300 dark:hover:border-primary-600">
                <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-surface-900 dark:text-white group-hover:text-primary-600 transition-colors">Create Card</p>
                    <p class="text-sm text-surface-500 dark:text-surface-400">Add new digital card</p>
                </div>
            </a>
            <a href="{{ route('cards.index') }}" class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300 flex items-center gap-4 hover:border-accent-300 dark:hover:border-accent-600">
                <div class="w-14 h-14 bg-gradient-to-br from-accent-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-accent-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-surface-900 dark:text-white group-hover:text-accent-600 transition-colors">Manage Cards</p>
                    <p class="text-sm text-surface-500 dark:text-surface-400">View all your cards</p>
                </div>
            </a>
            <a href="{{ route('leads.index') }}" class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300 flex items-center gap-4 hover:border-green-300 dark:hover:border-green-600">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-surface-900 dark:text-white group-hover:text-green-600 transition-colors">View Leads</p>
                    <p class="text-sm text-surface-500 dark:text-surface-400">Manage your leads</p>
                </div>
            </a>
            <a href="{{ route('profile.edit') }}" class="group bg-white dark:bg-surface-800 rounded-2xl p-6 border border-surface-200 dark:border-surface-700 shadow-soft hover:shadow-soft-lg transition-all duration-300 flex items-center gap-4 hover:border-blue-300 dark:hover:border-blue-600">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-surface-900 dark:text-white group-hover:text-blue-600 transition-colors">Profile</p>
                    <p class="text-sm text-surface-500 dark:text-surface-400">Update your info</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
