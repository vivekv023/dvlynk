<!-- Bio / About Me Section -->
@if($card->bio)
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="flex items-center gap-4 p-4">
        <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-violet-500/30">
            <i class="fas fa-user text-white text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">About Me</p>
            <p class="text-sm text-gray-700 mt-1 leading-relaxed">{{ $card->bio }}</p>
        </div>
    </div>
</div>
@endif
