<!-- QR Code -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
    <div class="flex items-center justify-center">
        <img src="{{ route('card.qr-image', $card->slug) }}" alt="QR Code" class="w-32 h-32 rounded-xl border-4 border-gray-100">
    </div>
    <p class="text-center text-xs text-gray-400 mt-3">Scan to save my contact</p>
</div>
