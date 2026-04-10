@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('invoices.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Invoice</h1>
                <p class="text-gray-500">Update invoice #{{ $invoice->invoice_number }}</p>
            </div>
        </div>

        <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoiceForm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Customer Details
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name *</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name', $invoice->customer_name) }}" required 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Email *</label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email', $invoice->customer_email) }}" required 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                    <input type="tel" name="customer_phone" value="{{ old('customer_phone', $invoice->customer_phone) }}" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                                    <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Billing Address</label>
                                    <textarea name="customer_address" rows="2" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('customer_address', $invoice->customer_address) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                        <option value="pending" {{ $invoice->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $invoice->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="overdue" {{ $invoice->status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                        <option value="cancelled" {{ $invoice->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                Invoice Items
                            </h2>
                            <button type="button" onclick="addItem()" class="px-3 py-1.5 bg-white/20 text-white text-sm font-medium rounded-lg hover:bg-white/30 transition">
                                + Add Item
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto">
                                <table class="w-full" id="itemsTable">
                                    <thead>
                                        <tr class="border-b border-gray-200">
                                            <th class="text-left text-xs font-semibold text-gray-500 uppercase pb-3 w-1/2">Item Description</th>
                                            <th class="text-center text-xs font-semibold text-gray-500 uppercase pb-3 w-20">Qty</th>
                                            <th class="text-right text-xs font-semibold text-gray-500 uppercase pb-3 w-32">Price (₹)</th>
                                            <th class="text-right text-xs font-semibold text-gray-500 uppercase pb-3 w-32">Total (₹)</th>
                                            <th class="w-12"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsContainer">
                                        @foreach($invoice->items as $index => $item)
                                        <tr class="item-row group">
                                            <td class="py-2 pr-2">
                                                <input type="text" name="items[{{ $index }}][name]" value="{{ $item->name }}" required 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" required min="1" 
                                                    onchange="calculateTotals()" oninput="calculateTotals()"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-500 qty-input">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <input type="number" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}" required min="0" step="0.01" 
                                                    onchange="calculateTotals()" oninput="calculateTotals()"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-right focus:ring-2 focus:ring-blue-500 focus:border-blue-500 price-input">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <span class="block px-3 py-2 text-right font-medium text-gray-900 item-total">{{ number_format($item->total, 2) }}</span>
                                            </td>
                                            <td class="py-2">
                                                <button type="button" onclick="removeItem(this)" class="p-1 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Additional Notes</h2>
                        <textarea name="notes" rows="3" placeholder="Terms & Conditions, Bank Details, or any additional notes..." 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('notes', $invoice->notes) }}</textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white">Invoice Summary</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold text-gray-900" id="subtotalDisplay">₹{{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-gray-600">Tax (GST)</span>
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="taxRate" name="tax" min="0" max="100" step="0.1" value="{{ $invoice->tax > 0 ? round($invoice->tax / $invoice->subtotal * 100, 1) : 0 }}" 
                                            onchange="calculateTotals()" oninput="calculateTotals()"
                                            class="w-20 px-3 py-1.5 border border-gray-300 rounded-lg text-right text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <span class="text-sm text-gray-500">%</span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Tax Amount</span>
                                    <span class="text-sm text-gray-900" id="taxAmountDisplay">₹{{ number_format($invoice->tax, 2) }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Discount</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-500">₹</span>
                                    <input type="number" id="discountInput" name="discount" min="0" step="0.01" value="{{ $invoice->discount }}" 
                                        onchange="calculateTotals()" oninput="calculateTotals()"
                                        class="w-24 px-3 py-1.5 border border-gray-300 rounded-lg text-right text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center text-xl font-bold">
                                    <span class="text-gray-900">Total</span>
                                    <span class="text-blue-600" id="totalDisplay">₹{{ number_format($invoice->total, 2) }}</span>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                                Update Invoice
                            </button>
                            
                            <a href="{{ route('invoices.index') }}" class="block w-full py-2.5 text-center border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = {{ $invoice->items->count() }};

function addItem() {
    const tbody = document.getElementById('itemsContainer');
    const row = document.createElement('tr');
    row.className = 'item-row group';
    row.innerHTML = `
        <td class="py-2 pr-2">
            <input type="text" name="items[${itemCount}][name]" required placeholder="Item name or description" 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </td>
        <td class="py-2 pr-2">
            <input type="number" name="items[${itemCount}][quantity]" required min="1" value="1" 
                onchange="calculateTotals()" oninput="calculateTotals()"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-500 qty-input">
        </td>
        <td class="py-2 pr-2">
            <input type="number" name="items[${itemCount}][unit_price]" required min="0" step="0.01" placeholder="0.00" 
                onchange="calculateTotals()" oninput="calculateTotals()"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-right focus:ring-2 focus:ring-blue-500 focus:border-blue-500 price-input">
        </td>
        <td class="py-2 pr-2">
            <span class="block px-3 py-2 text-right font-medium text-gray-900 item-total">0.00</span>
        </td>
        <td class="py-2">
            <button type="button" onclick="removeItem(this)" class="p-1 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    itemCount++;
}

function removeItem(button) {
    const tbody = document.getElementById('itemsContainer');
    if (tbody.children.length > 1) {
        button.closest('tr').remove();
        calculateTotals();
    }
}

function calculateTotals() {
    let subtotal = 0;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const total = qty * price;
        row.querySelector('.item-total').textContent = total.toFixed(2);
        subtotal += total;
    });

    const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;
    const taxAmount = subtotal * (taxRate / 100);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = subtotal + taxAmount - discount;

    document.getElementById('subtotalDisplay').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('taxAmountDisplay').textContent = '₹' + taxAmount.toFixed(2);
    document.getElementById('totalDisplay').textContent = '₹' + total.toFixed(2);
}

document.addEventListener('DOMContentLoaded', calculateTotals);
</script>
@endsection
