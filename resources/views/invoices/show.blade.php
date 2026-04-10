@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('invoices.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
                    <p class="text-gray-500">Created {{ $invoice->created_at->format('M d, Y') }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <span class="px-3 py-1 rounded-full text-sm font-medium 
                    @if($invoice->status === 'paid') bg-green-100 text-green-700
                    @elseif($invoice->status === 'pending') bg-yellow-100 text-yellow-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ ucfirst($invoice->status) }}
                </span>
                <a href="{{ route('invoices.edit', $invoice) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download PDF
                </a>
                <button type="button" onclick="shareInvoice()" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                    </svg>
                    Share
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold mb-4">Customer</h2>
            <p class="font-medium">{{ $invoice->customer_name }}</p>
            <p class="text-gray-500">{{ $invoice->customer_email }}</p>
            @if($invoice->customer_phone)
            <p class="text-gray-500">{{ $invoice->customer_phone }}</p>
            @endif
            @if($invoice->customer_address)
            <p class="text-gray-500 mt-2">{{ $invoice->customer_address }}</p>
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
                    @foreach($invoice->items as $item)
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
                    <span>₹{{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                @if($invoice->tax > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax</span>
                    <span>₹{{ number_format($invoice->tax, 2) }}</span>
                </div>
                @endif
                @if($invoice->discount > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Discount</span>
                    <span>-₹{{ number_format($invoice->discount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-xl font-bold pt-2 border-t">
                    <span>Total</span>
                    <span>₹{{ number_format($invoice->total, 2) }}</span>
                </div>
            </div>
        </div>

        @if($invoice->status !== 'paid')
        <div class="mt-6 flex justify-end">
            <form action="{{ route('invoices.markAsPaid', $invoice) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Mark as Paid
                </button>
            </form>
        </div>
        @endif
        
        <div class="mt-6 flex justify-between items-center">
            <button type="button" onclick="confirmDelete('{{ $invoice->id }}', '{{ $invoice->invoice_number }}')" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                Delete Invoice
            </button>
            <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-800">
                ← Back to Invoices
            </a>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 hidden justify-center items-center z-[9999]" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-red-500 to-rose-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Delete Invoice</h3>
                </div>
                <button onclick="closeDeleteModal()" class="text-white/80 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="p-6">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-700 mb-2">Are you sure you want to delete this invoice?</p>
                    <p class="text-sm text-gray-500">This action cannot be undone. The invoice will be permanently deleted.</p>
                </div>
            </div>
            
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <p class="text-sm text-gray-600 mb-1">Invoice to delete:</p>
                <p id="deleteInvoiceNumber" class="font-semibold text-gray-900">-</p>
            </div>
            
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-gradient-to-r from-red-500 to-rose-600 text-white font-medium rounded-xl hover:from-red-600 hover:to-rose-700 transition shadow-lg shadow-red-500/30">
                        Delete Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Share Modal -->
<div id="shareModal" class="fixed inset-0 bg-black/60 hidden justify-center items-center z-[9999]" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-4 py-3 flex items-center justify-between">
            <h3 class="text-base font-semibold text-white flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                </svg>
                Share Invoice
            </h3>
            <button onclick="closeShareModal()" class="text-white/80 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="p-4">
            <div class="mb-3">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Secure Share Link</label>
                <div class="flex gap-2">
                    <input type="text" id="shareUrl" readonly class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-xs font-mono truncate">
                    <button type="button" id="copyBtn" onclick="copyShareUrl()" class="px-3 py-2 bg-gray-900 text-white text-xs rounded-lg hover:bg-gray-800 transition font-medium whitespace-nowrap">
                        Copy
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Encrypted & Secure
                </p>
            </div>
            
            <div id="messagePreview" class="mb-3 p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500 text-center">Loading preview...</p>
            </div>
            
            <div class="flex gap-2">
                <a id="whatsappShare" href="#" target="_blank" class="flex items-center justify-center gap-1.5 px-3 py-2 bg-green-500 text-white text-xs rounded-lg hover:bg-green-600 transition font-medium">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <a id="emailShare" href="#" target="_blank" class="flex items-center justify-center gap-1.5 px-3 py-2 bg-blue-500 text-white text-xs rounded-lg hover:bg-blue-600 transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Email
                </a>
                <button id="copyMsgBtn" onclick="copyMessage()" class="flex items-center justify-center gap-1.5 px-3 py-2 border border-indigo-600 text-indigo-600 text-xs rounded-lg hover:bg-indigo-50 transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                    Copy
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentShareData = null;

async function shareInvoice() {
    const modal = document.getElementById('shareModal');
    const urlInput = document.getElementById('shareUrl');
    const whatsappLink = document.getElementById('whatsappShare');
    const emailLink = document.getElementById('emailShare');
    const copyBtn = document.getElementById('copyBtn');
    const messagePreview = document.getElementById('messagePreview');
    
    if (!modal || !urlInput || !whatsappLink) {
        console.error('Modal elements not found');
        alert('Error: Modal not found');
        return;
    }
    
    // Show modal with loading state
    urlInput.value = 'Loading share link...';
    urlInput.classList.add('animate-pulse');
    if (messagePreview) {
        messagePreview.innerHTML = `
            <div class="flex flex-col items-center justify-center py-6">
                <svg class="animate-spin h-10 w-10 text-indigo-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-sm text-gray-500">Loading invoice details...</p>
            </div>
        `;
    }
    
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    
    try {
        copyBtn.disabled = true;
        
        const response = await fetch("{{ route('invoices.share', $invoice) }}");
        
        if (!response.ok) {
            throw new Error(`Server error: ${response.status} ${response.statusText}`);
        }
        
        const data = await response.json();
        
        if (!data.success) {
            throw new Error('Invalid response from server');
        }
        
        currentShareData = data;
        
        // Update UI with data
        urlInput.value = data.url;
        urlInput.classList.remove('animate-pulse');
        
        if (messagePreview) {
            messagePreview.innerHTML = `
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-4 border border-indigo-100">
                    <p class="text-xs text-indigo-600 font-semibold mb-2">📋 Invoice Message Preview</p>
                    <pre class="text-xs text-gray-700 whitespace-pre-wrap font-sans">${data.message}</pre>
                </div>
            `;
        }
        
        whatsappLink.href = `https://wa.me/?text=${encodeURIComponent(data.message)}`;
        emailLink.href = `mailto:?subject=${encodeURIComponent(data.title)}&body=${encodeURIComponent(data.message)}`;
        
    } catch (error) {
        console.error('Share error:', error);
        urlInput.value = 'Failed to load';
        urlInput.classList.remove('animate-pulse');
        
        if (messagePreview) {
            messagePreview.innerHTML = `
                <div class="bg-red-50 rounded-xl p-4 border border-red-200 text-center">
                    <svg class="w-8 h-8 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-red-600 font-medium">Failed to load share data</p>
                    <p class="text-xs text-red-400 mt-1">${error.message}</p>
                </div>
            `;
        }
        
        setTimeout(() => {
            alert('Failed to share invoice. Please try again.\n\nError: ' + error.message);
        }, 100);
    } finally {
        copyBtn.disabled = false;
    }
}

async function copyShareUrl() {
    const urlInput = document.getElementById('shareUrl');
    const copyBtn = document.getElementById('copyBtn');
    
    try {
        copyBtn.textContent = 'Copying...';
        copyBtn.disabled = true;
        
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(urlInput.value);
        } else {
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            document.execCommand('copy');
        }
        
        copyBtn.textContent = 'Copied!';
        setTimeout(() => {
            copyBtn.textContent = 'Copy';
        }, 2000);
    } catch (error) {
        copyBtn.textContent = 'Failed';
        setTimeout(() => {
            copyBtn.textContent = 'Copy';
        }, 2000);
    } finally {
        copyBtn.disabled = false;
    }
}

async function copyMessage() {
    const copyMsgBtn = document.getElementById('copyMsgBtn');
    
    try {
        copyMsgBtn.textContent = 'Copying...';
        copyMsgBtn.disabled = true;
        
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(currentShareData.message);
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = currentShareData.message;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        }
        
        copyMsgBtn.textContent = 'Copied!';
        setTimeout(() => {
            copyMsgBtn.textContent = 'Copy Message';
        }, 2000);
    } catch (error) {
        copyMsgBtn.textContent = 'Failed';
        setTimeout(() => {
            copyMsgBtn.textContent = 'Copy Message';
        }, 2000);
    } finally {
        copyMsgBtn.disabled = false;
    }
}

function closeShareModal() {
    const modal = document.getElementById('shareModal');
    modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const shareModal = document.getElementById('shareModal');
    if (shareModal) {
        shareModal.addEventListener('click', function(e) {
            if (e.target === this) closeShareModal();
        });
    }
    
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    }
});

function confirmDelete(invoiceId, invoiceNumber) {
    const modal = document.getElementById('deleteModal');
    const invoiceNumberEl = document.getElementById('deleteInvoiceNumber');
    const deleteForm = document.getElementById('deleteForm');
    
    invoiceNumberEl.textContent = invoiceNumber;
    deleteForm.action = `/invoices/${invoiceId}`;
    
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
}
</script>
@endpush
