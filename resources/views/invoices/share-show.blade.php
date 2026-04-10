<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }} - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-white font-bold text-xl">{{ $invoice->card->user->name ?? 'Business' }}</h1>
                        <p class="text-indigo-100 text-sm">{{ $invoice->card->user->email ?? '' }}</p>
                    </div>
                    <div class="text-right text-white">
                        <div class="text-2xl font-bold">INVOICE</div>
                        <div class="text-indigo-100 text-sm">{{ $invoice->invoice_number }}</div>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex flex-wrap gap-4 justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Bill To</p>
                        <p class="font-semibold text-gray-900">{{ $invoice->customer_name }}</p>
                        <p class="text-gray-600 text-sm">{{ $invoice->customer_email }}</p>
                        @if($invoice->customer_phone)
                            <p class="text-gray-600 text-sm">{{ $invoice->customer_phone }}</p>
                        @endif
                        @if($invoice->customer_address)
                            <p class="text-gray-600 text-sm mt-1 whitespace-pre-line">{{ $invoice->customer_address }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Invoice Details</p>
                        <p class="text-gray-700"><span class="text-gray-500">Date:</span> {{ $invoice->created_at->format('M d, Y') }}</p>
                        @if($invoice->due_date)
                            <p class="text-gray-700"><span class="text-gray-500">Due:</span> {{ $invoice->due_date->format('M d, Y') }}</p>
                        @endif
                        <div class="mt-3">
                            @if($invoice->status === 'paid')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                    PAID
                                </span>
                            @elseif($invoice->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                                    PENDING
                                </span>
                            @elseif($invoice->status === 'overdue')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    OVERDUE
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                                    {{ strtoupper($invoice->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($invoice->items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-900">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-gray-600 text-center">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-gray-600 text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-6 py-4 text-gray-900 font-medium text-right">₹{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
            <div class="p-6">
                <div class="flex justify-end">
                    <div class="w-64">
                        <div class="flex justify-between py-2 text-gray-600">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->tax > 0)
                        <div class="flex justify-between py-2 text-gray-600">
                            <span>Tax</span>
                            <span>₹{{ number_format($invoice->tax, 2) }}</span>
                        </div>
                        @endif
                        @if($invoice->discount > 0)
                        <div class="flex justify-between py-2 text-gray-600">
                            <span>Discount</span>
                            <span class="text-green-600">-₹{{ number_format($invoice->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between py-3 border-t-2 border-indigo-600 mt-2">
                            <span class="text-lg font-bold text-gray-900">Total</span>
                            <span class="text-lg font-bold text-indigo-600">₹{{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes -->
        @if($invoice->notes)
        <div class="bg-amber-50 border-l-4 border-amber-400 rounded-r-xl p-4 mb-6">
            <h3 class="font-semibold text-amber-800 mb-1">Notes</h3>
            <p class="text-amber-700 text-sm whitespace-pre-line">{{ $invoice->notes }}</p>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden no-print">
            <div class="p-6">
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" 
                        class="inline-flex items-center justify-center px-6 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition shadow-lg shadow-purple-500/30">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download PDF
                    </a>
                    @if($invoice->status !== 'paid')
                    <button onclick="window.print()" 
                        class="inline-flex items-center justify-center px-6 py-3 bg-gray-900 text-white font-semibold rounded-xl hover:bg-gray-800 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print Invoice
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-500 text-sm mt-8">
            <p>Generated by <span class="font-semibold text-indigo-600">{{ config('app.name') }}</span></p>
            <p class="mt-1">Secure Invoice Sharing</p>
        </div>
    </div>

    <script>
        // Auto-focus for printing
        window.onload = function() {
            // Add subtle animation
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.3s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        };
    </script>
</body>
</html>
