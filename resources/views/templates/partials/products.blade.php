<!-- Products -->
@if($card->products->count() > 0)
<button onclick="openModal('products')" class="w-full flex items-center justify-center gap-3 py-4 bg-gradient-to-r from-cyan-50 to-teal-50 rounded-2xl border border-cyan-100 hover:from-cyan-100 hover:to-teal-100 transition-all duration-300 group">
    <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-teal-500 rounded-xl flex items-center justify-center shadow-lg shadow-cyan-500/30 group-hover:scale-110 transition-transform duration-300">
        <i class="fas fa-box-open text-white text-lg"></i>
    </div>
    <div class="text-left">
        <h3 class="font-bold text-gray-800 text-lg">Products</h3>
        <p class="text-sm text-gray-500">{{ $card->products->count() }} {{ Str::plural('product', $card->products->count()) }} available</p>
    </div>
    <i class="fas fa-chevron-right text-cyan-500 ml-auto group-hover:translate-x-1 transition-transform"></i>
</button>
@endif
