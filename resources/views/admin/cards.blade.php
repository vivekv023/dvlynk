@extends('admin.layout')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Cards</h1>
        <p class="text-gray-600">Manage all digital cards</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Card</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($cards as $card)
            <tr>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $card->profile_photo_url }}" alt="" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-medium text-gray-800">{{ $card->full_name }}</p>
                            <p class="text-sm text-gray-500">{{ $card->slug }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $card->user->email }}</td>
                <td class="px-6 py-4 text-gray-600">{{ number_format($card->views_count) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $card->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $card->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <form action="{{ route('admin.cards.toggle', $card) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-indigo-600 hover:text-indigo-900">
                            {{ $card->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $cards->links() }}
    </div>
</div>
@endsection
