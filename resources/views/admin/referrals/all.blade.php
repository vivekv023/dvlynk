@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">All Referrals</h1>
    <p class="text-gray-600">View all referral records</p>
</div>

<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-4 border-b">
        <form method="GET" class="flex gap-4">
            <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Registered</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="upgraded" {{ request('status') == 'upgraded' ? 'selected' : '' }}>Upgraded</option>
            </select>
            <input type="text" name="search" placeholder="Search user..." value="{{ request('search') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Search</button>
        </form>
    </div>
    <div class="p-6">
        @forelse($referrals as $referral)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center gap-4">
                    <div>
                        <p class="font-medium text-gray-800">{{ $referral->referrer->name ?? 'Unknown' }}</p>
                        <p class="text-sm text-gray-500">{{ $referral->referrer->email ?? '' }}</p>
                    </div>
                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-arrow-right text-gray-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $referral->referee->name ?? 'Unknown' }}</p>
                        <p class="text-sm text-gray-500">{{ $referral->referee->email ?? '' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-mono">{{ $referral->referral_code }}</span>
                    @php
                        $colors = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'registered' => 'bg-blue-100 text-blue-700',
                            'paid' => 'bg-green-100 text-green-700',
                            'upgraded' => 'bg-purple-100 text-purple-700',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $colors[$referral->status] ?? 'bg-gray-100' }}">{{ ucfirst($referral->status) }}</span>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-8">No referrals found</p>
        @endforelse
    </div>
    @if($referrals->hasPages())
    <div class="p-4 border-t">
        {{ $referrals->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
