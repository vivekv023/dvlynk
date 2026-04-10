@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('quotes.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Create Quote</h1>
                <p class="text-gray-500">Create a professional quote for your customer</p>
            </div>
        </div>

        <form action="{{ route('quotes.store') }}" method="POST" id="quoteForm">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer Details -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4">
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
                                    <input type="text" name="customer_name" required placeholder="Enter customer name" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Email *</label>
                                    <input type="email" name="customer_email" required placeholder="customer@example.com" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                    <input type="tel" name="customer_phone" placeholder="+91 9876543210" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                                    <input type="text" name="customer_company" placeholder="Company name" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Quote Title *</label>
                                    <input type="text" name="title" required placeholder="e.g., Website Development Proposal" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea name="description" rows="2" placeholder="Brief description of the quote" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Valid Until</label>
                                    <input type="date" name="valid_until" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Quote Items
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
                                        <tr class="item-row group">
                                            <td class="py-2 pr-2">
                                                <input type="text" name="items[0][name]" required placeholder="Item name or description" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <input type="number" name="items[0][quantity]" required min="1" value="1" 
                                                    onchange="calculateTotals()" oninput="calculateTotals()"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 qty-input">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <input type="number" name="items[0][unit_price]" required min="0" step="0.01" placeholder="0.00" 
                                                    onchange="calculateTotals()" oninput="calculateTotals()"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-right focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 price-input">
                                            </td>
                                            <td class="py-2 pr-2">
                                                <span class="block px-3 py-2 text-right font-medium text-gray-900 item-total">0.00</span>
                                            </td>
                                            <td class="py-2">
                                                <button type="button" onclick="removeItem(this)" class="p-1 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <button type="button" onclick="addItem()" class="mt-4 inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-800 font-medium transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Another Item
                            </button>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Terms & Notes</h2>
                        <textarea name="notes" rows="3" placeholder="Payment terms, validity, or any additional notes..." 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"></textarea>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Summary -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white">Quote Summary</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold text-gray-900" id="subtotalDisplay">₹0.00</span>
                            </div>
                            
                            <!-- Tax Settings -->
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-gray-600">Tax (GST)</span>
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="taxRate" name="tax" min="0" max="100" step="0.1" value="0" 
                                            onchange="calculateTotals()" oninput="calculateTotals()"
                                            class="w-20 px-3 py-1.5 border border-gray-300 rounded-lg text-right text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        <span class="text-sm text-gray-500">%</span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Tax Amount</span>
                                    <span class="text-sm text-gray-900" id="taxAmountDisplay">₹0.00</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Discount</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-500">₹</span>
                                    <input type="number" id="discountInput" name="discount" min="0" step="0.01" value="0" 
                                        onchange="calculateTotals()" oninput="calculateTotals()"
                                        class="w-24 px-3 py-1.5 border border-gray-300 rounded-lg text-right text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center text-xl font-bold">
                                    <span class="text-gray-900">Total</span>
                                    <span class="text-emerald-600" id="totalDisplay">₹0.00</span>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-semibold rounded-xl hover:from-emerald-600 hover:to-teal-700 transition shadow-lg">
                                Create Quote
                            </button>
                            
                            <a href="{{ route('quotes.index') }}" class="block w-full py-2.5 text-center border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition">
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
let itemCount = 1;

function addItem() {
    const tbody = document.getElementById('itemsContainer');
    const row = document.createElement('tr');
    row.className = 'item-row group';
    row.innerHTML = `
        <td class="py-2 pr-2">
            <input type="text" name="items[${itemCount}][name]" required placeholder="Item name or description" 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </td>
        <td class="py-2 pr-2">
            <input type="number" name="items[${itemCount}][quantity]" required min="1" value="1" 
                onchange="calculateTotals()" oninput="calculateTotals()"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 qty-input">
        </td>
        <td class="py-2 pr-2">
            <input type="number" name="items[${itemCount}][unit_price]" required min="0" step="0.01" placeholder="0.00" 
                onchange="calculateTotals()" oninput="calculateTotals()"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-right focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 price-input">
        </td>
        <td class="py-2 pr-2">
            <span class="block px-3 py-2 text-right font-medium text-gray-900 item-total">0.00</span>
        </td>
        <td class="py-2">
            <button type="button" onclick="removeItem(this)" class="p-1 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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

// Initialize
document.addEventListener('DOMContentLoaded', calculateTotals);
</script>
@endsection
