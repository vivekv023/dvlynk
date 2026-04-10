<!-- Action Buttons -->
<div class="flex gap-3">
    <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3.5 rounded-xl font-semibold transition-all text-white" style="background:linear-gradient(135deg,var(--primary),var(--secondary))">
        <i class="fas fa-user-plus"></i>
        Save Contact
    </a>
    <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3.5 bg-gray-900 text-white rounded-xl font-semibold hover:bg-gray-800 transition-all hover:shadow-lg">
        <i class="fas fa-share-nodes"></i>
        Share Card
    </button>
</div>

@if($features['hasCustomQrCodes'] || true)
<div class="flex gap-3 mt-3">
    <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all">
        <i class="fas fa-qrcode"></i>
        QR Code
    </button>
    <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl font-medium hover:shadow-lg hover:shadow-emerald-500/30 transition-all">
        <i class="fas fa-comment-dots"></i>
        Get In Touch
    </button>
</div>
@endif
