<!-- Services -->
@if($card->services->count() > 0)
<button onclick="openModal('services')" class="w-full flex items-center justify-center gap-3 py-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-100 hover:from-amber-100 hover:to-orange-100 transition-all duration-300 group">
    <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform duration-300">
        <i class="fas fa-briefcase text-white text-lg"></i>
    </div>
    <div class="text-left">
        <h3 class="font-bold text-gray-800 text-lg">Services</h3>
        <p class="text-sm text-gray-500">{{ $card->services->count() }} {{ Str::plural('service', $card->services->count()) }} available</p>
    </div>
    <i class="fas fa-chevron-right text-amber-500 ml-auto group-hover:translate-x-1 transition-transform"></i>
</button>
@endif
