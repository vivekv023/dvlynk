@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Appointments</h1>
        </div>

        <div class="mb-6">
            <select id="cardFilter" onchange="filterByCard(this.value)" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">All Cards</option>
                @foreach($cards as $card)
                    <option value="{{ $card->id }}" {{ request('card_id') == $card->id ? 'selected' : '' }}>
                        {{ $card->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
            <div class="p-6">
                @if($appointments->isEmpty())
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-gray-500 text-lg">No appointments found</p>
                        <p class="text-gray-400 mt-2">Appointments will appear here when visitors book them</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Name</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Email</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Phone</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Date & Time</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $appointment->name }}</td>
                                        <td class="py-3 px-4">{{ $appointment->email }}</td>
                                        <td class="py-3 px-4">{{ $appointment->phone ?? '-' }}</td>
                                        <td class="py-3 px-4">
                                            {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <form action="{{ route('appointments.status', $appointment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1 
                                                    @if($appointment->status === 'pending') border-yellow-300 bg-yellow-50 text-yellow-700
                                                    @elseif($appointment->status === 'confirmed') border-green-300 bg-green-50 text-green-700
                                                    @elseif($appointment->status === 'cancelled') border-red-300 bg-red-50 text-red-700
                                                    @else border-gray-300 bg-gray-50 text-gray-700
                                                    @endif">
                                                    <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                    <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-3 px-4">
                                            <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function filterByCard(cardId) {
    const url = new URL(window.location.href);
    if (cardId) {
        url.searchParams.set('card_id', cardId);
    } else {
        url.searchParams.delete('card_id');
    }
    window.location.href = url.toString();
}
</script>
@endsection
