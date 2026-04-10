<!-- Portfolio -->
@if($card->portfolios->count() > 0)
<button onclick="openModal('portfolio')" class="w-full flex items-center justify-center gap-3 py-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-2xl border border-pink-100 hover:from-pink-100 hover:to-rose-100 transition-all duration-300 group">
    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-rose-500 rounded-xl flex items-center justify-center shadow-lg shadow-pink-500/30 group-hover:scale-110 transition-transform duration-300">
        <i class="fas fa-images text-white text-lg"></i>
    </div>
    <div class="text-left">
        <h3 class="font-bold text-gray-800 text-lg">Portfolio</h3>
        <p class="text-sm text-gray-500">{{ $card->portfolios->count() }} {{ Str::plural('project', $card->portfolios->count()) }} showcased</p>
    </div>
    <i class="fas fa-chevron-right text-pink-500 ml-auto group-hover:translate-x-1 transition-transform"></i>
</button>
@endif
