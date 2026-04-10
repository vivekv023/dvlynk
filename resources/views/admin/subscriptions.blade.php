@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Subscriptions</h1>
    <p class="text-gray-600">Manage user subscriptions</p>
</div>

<!-- Pending Approvals -->
@php
$pendingSubs = $subscriptions->whereIn('status', ['pending_manual', 'pending_upgrade', 'pending']);
@endphp
@if($pendingSubs->count() > 0)
<div class="mb-8">
    <h2 class="text-lg font-semibold text-yellow-600 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Pending Approvals ({{ $pendingSubs->count() }})
    </h2>
    <div class="bg-yellow-50 rounded-lg border border-yellow-200 overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-yellow-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-700 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-700 uppercase">Plan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-700 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-yellow-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-200">
                @foreach($pendingSubs as $sub)
                <tr>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $sub->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $sub->user->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $sub->plan->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                            {{ ucfirst(str_replace('_', ' ', $sub->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $sub->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.subscriptions.approve', $sub) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                                Approve
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Starts</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ends</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($subscriptions->whereNotIn('status', ['pending_manual', 'pending_upgrade', 'pending']) as $sub)
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ $sub->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $sub->user->email }}</p>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $sub->plan->name }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full 
                        @if($sub->status === 'active') bg-green-100 text-green-700
                        @elseif($sub->status === 'trialing') bg-blue-100 text-blue-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ ucfirst($sub->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $sub->starts_at?->format('M d, Y') ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $sub->ends_at?->format('M d, Y') ?? 'Never' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $subscriptions->links() }}
    </div>
</div>
@endsection
