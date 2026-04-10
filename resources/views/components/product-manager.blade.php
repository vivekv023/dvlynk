<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Products</h3>
                    <p class="text-emerald-100 text-sm">Showcase your products & services</p>
                </div>
            </div>
            <button type="button" onclick="toggleProductModal()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm font-medium rounded-lg transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Product
            </button>
        </div>
    </div>

    <div class="p-6">
        @if($card->products->isEmpty())
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <p class="text-gray-500 dark:text-gray-400">No products yet</p>
                <button type="button" onclick="toggleProductModal()" class="mt-2 text-emerald-600 hover:text-emerald-700 text-sm font-medium">Add your first product</button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($card->products as $product)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl {{ $product->is_active ? '' : 'opacity-50' }}">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $product->name }}</p>
                            <p class="text-lg font-bold text-emerald-600">{{ $product->formatted_price }}</p>
                        </div>
                        <div class="flex gap-1">
                            <form action="{{ route('products.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition" title="{{ $product->is_active ? 'Active' : 'Inactive' }}">
                                    <span class="{{ $product->is_active ? 'text-green-500' : 'text-gray-400' }}">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="6" />
                                        </svg>
                                    </span>
                                </button>
                            </form>
                            <form action="{{ route('products.destroy', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this product?')" class="p-2 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 text-red-500 transition" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div id="productModal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4">
            <h3 class="text-lg font-bold text-white" id="productModalTitle">Add Product</h3>
        </div>
        <div class="p-6">
            <form id="productForm" action="{{ route('cards.products.store', $card) }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="productMethod" value="POST">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Product Name *</label>
                        <input type="text" name="name" id="productName" required class="w-full border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Price *</label>
                            <input type="number" name="price" id="productPrice" step="0.01" required class="w-full border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Currency</label>
                            <select name="currency" id="productCurrency" class="w-full border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                                <option value="USD">USD ($)</option>
                                <option value="INR">INR (₹)</option>
                                <option value="EUR">EUR (€)</option>
                                <option value="GBP">GBP (£)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Image URL</label>
                        <input type="url" name="image_url" id="productImage" placeholder="https://example.com/image.jpg" class="w-full border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Product Link</label>
                        <input type="url" name="product_url" id="productUrl" placeholder="https://example.com/product" class="w-full border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="toggleProductModal()" class="flex-1 px-4 py-2.5 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-teal-700 transition shadow-lg">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleProductModal() {
        const modal = document.getElementById('productModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            document.getElementById('productModalTitle').textContent = 'Add Product';
            document.getElementById('productForm').action = '{{ route("cards.products.store", $card) }}';
            document.getElementById('productMethod').value = 'POST';
            document.getElementById('productName').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productCurrency').value = 'USD';
            document.getElementById('productImage').value = '';
            document.getElementById('productUrl').value = '';
        }
    }
</script>
