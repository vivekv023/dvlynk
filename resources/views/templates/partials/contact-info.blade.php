<!-- Contact Info with Modal Triggers -->
@if($card->phone || $card->email)
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($card->phone)
    <div onclick="openModal('call')" class="group flex items-center gap-4 p-4 hover:bg-gray-50 transition-colors cursor-pointer border-b border-gray-50">
        <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-emerald-500/30">
            <i class="fas fa-phone text-white text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Phone</p>
            <p class="font-semibold text-gray-900">{{ $card->phone }}</p>
        </div>
        <i class="fas fa-arrow-right opacity-0 group-hover:opacity-100 transition-opacity" style="color:var(--primary)"></i>
    </div>
    @endif

    @if($card->whatsapp)
    <div onclick="openModal('whatsapp')" class="group flex items-center gap-4 p-4 hover:bg-gray-50 transition-colors cursor-pointer border-b border-gray-50">
        <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-green-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-500/30">
            <i class="fab fa-whatsapp text-white text-xl"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">WhatsApp</p>
            <p class="font-semibold text-gray-900">{{ $card->whatsapp }}</p>
        </div>
        <i class="fas fa-arrow-right opacity-0 group-hover:opacity-100 transition-opacity" style="color:var(--primary)"></i>
    </div>
    @endif

    @if($card->email)
    <div onclick="openModal('email')" class="group flex items-center gap-4 p-4 hover:bg-gray-50 transition-colors cursor-pointer border-b border-gray-50">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-blue-500/30">
            <i class="fas fa-envelope text-white text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Email</p>
            <p class="font-semibold text-gray-900 truncate">{{ $card->email }}</p>
        </div>
        <i class="fas fa-arrow-right opacity-0 group-hover:opacity-100 transition-opacity" style="color:var(--primary)"></i>
    </div>
    @endif

    @if($card->website)
    <a href="{{ $card->website }}" target="_blank" class="group flex items-center gap-4 p-4 hover:bg-gray-50 transition-colors border-b border-gray-50">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg" style="background:linear-gradient(135deg,var(--primary),var(--secondary))">
            <i class="fas fa-globe text-white text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Website</p>
            <p class="font-semibold text-gray-900 truncate">{{ parse_url($card->website, PHP_URL_HOST) }}</p>
        </div>
        <i class="fas fa-external-link-alt text-gray-400 group-hover:opacity-100 transition-colors" style="color:var(--primary)"></i>
    </a>
    @endif
</div>
@endif
