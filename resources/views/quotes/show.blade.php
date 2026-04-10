@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('quotes.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Quote {{ $quote->quote_number }}</h1>
                    <p class="text-gray-500">Created {{ $quote->created_at->format('M d, Y') }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <span class="px-3 py-1 rounded-full text-sm font-medium 
                    @if($quote->status === 'accepted') bg-green-100 text-green-700
                    @elseif($quote->status === 'pending') bg-yellow-100 text-yellow-700
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ ucfirst($quote->status) }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold mb-4">Customer</h2>
            <p class="font-medium">{{ $quote->customer_name }}</p>
            <p class="text-gray-500">{{ $quote->customer_email }}</p>
            @if($quote->customer_phone)
            <p class="text-gray-500">{{ $quote->customer_phone }}</p>
            @endif
            @if($quote->customer_company)
            <p class="text-gray-500">{{ $quote->customer_company }}</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold mb-2">{{ $quote->title }}</h2>
            @if($quote->description)
            <p class="text-gray-500">{{ $quote->description }}</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($quote->items as $item)
                    <tr>
                        <td class="px-6 py-4">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-right">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span>₹{{ number_format($quote->subtotal, 2) }}</span>
                </div>
                @if($quote->tax > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax</span>
                    <span>₹{{ number_format($quote->tax, 2) }}</span>
                </div>
                @endif
                @if($quote->discount > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Discount</span>
                    <span>-₹{{ number_format($quote->discount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-xl font-bold pt-2 border-t">
                    <span>Total</span>
                    <span>₹{{ number_format($quote->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
