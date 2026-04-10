@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('leads.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Lead Details</h1>
                    <p class="text-gray-500">View and manage lead information</p>
                </div>
            </div>
            <div class="flex gap-3">
                <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-3">
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Lead Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Name</label>
                        <p class="text-gray-900">{{ $lead->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                        <p class="text-gray-900">{{ $lead->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                        <p class="text-gray-900">{{ $lead->phone ?? '-' }}</p>
                    </div>
                    @if($lead->company)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Company</label>
                        <p class="text-gray-900">{{ $lead->company }}</p>
                    </div>
                    @endif
                    @if($lead->message)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Message</label>
                        <p class="text-gray-900">{{ $lead->message }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Status & Card Info -->
            <div class="space-y-6">
                <!-- Card Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Source Card</h2>
                    <a href="{{ route('cards.show', $lead->card) }}" class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-600 font-semibold">{{ substr($lead->card->first_name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $lead->card->first_name }} {{ $lead->card->last_name }}</p>
                            <p class="text-sm text-gray-500">{{ $lead->card->designation ?? 'Digital Card' }}</p>
                        </div>
                    </a>
                </div>

                <!-- Update Status -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h2>
                    
                    <form action="{{ route('leads.update', $lead) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach(['new', 'contacted', 'qualified', 'converted', 'closed'] as $status)
                                <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition
                                    {{ $lead->status === $status ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }}">
                                    <input type="radio" name="status" value="{{ $status }}" class="text-indigo-600"
                                        {{ $lead->status === $status ? 'checked' : '' }}>
                                    <span class="text-sm">{{ ucfirst($status) }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                            <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $lead->notes ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            Update Lead
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div class="mt-6 bg-gray-50 rounded-xl p-4 flex items-center justify-between text-sm text-gray-500">
            <span>Created: {{ $lead->created_at->format('F j, Y \a\t g:i A') }}</span>
            <span>Updated: {{ $lead->updated_at->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>
</div>
@endsection
