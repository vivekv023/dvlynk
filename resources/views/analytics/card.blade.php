@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('analytics.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $card->first_name }} {{ $card->last_name }}</h1>
                    <p class="text-gray-500">Analytics for this card</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('card.show', $card->slug) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    View Card
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500 mb-1">Total Views</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($card->views_count) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500 mb-1">QR Scans</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($card->qr_scans_count) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500 mb-1">Leads</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($card->leads_count) }}</p>
            </div>
        </div>

        <!-- Views Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Views Over Time</h2>
            @if($views->count() > 0)
            <div class="space-y-3">
                @foreach($views as $view)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($view->date)->format('M d') }}</span>
                    <div class="flex-1 mx-4">
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-500 rounded-full" style="width: {{ ($view->count / $views->max('count')) * 100 }}%"></div>
                        </div>
                    </div>
                    <span class="text-sm font-medium text-gray-900">{{ $view->count }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-8">No views data available</p>
            @endif
        </div>

        <!-- Recent Leads -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Leads</h2>
            </div>
            @if($leads->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($leads as $lead)
                    <tr>
                        <td class="px-6 py-4 text-gray-900">{{ $lead->name }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $lead->email }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $lead->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="p-12 text-center">
                <p class="text-gray-500">No leads yet</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
