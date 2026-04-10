<!-- Share Modal -->
<div id="shareModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeShareModal(event)">
    <div class="bg-white rounded-3xl p-6 w-full max-w-sm transform transition-all" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-gray-900">Share Card</h3>
            <button onclick="hideShareModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
                <i class="fas fa-times text-gray-400"></i>
            </button>
        </div>
        
        <div class="mb-5">
            <label class="text-xs text-gray-500 mb-2 block">Card Link</label>
            <div class="flex gap-2">
                <input type="text" value="{{ route('card.show', $card->slug) }}" readonly class="flex-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600">
                <button onclick="copyLink()" class="px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-4 gap-3">
            <button onclick="shareToWhatsApp()" class="flex flex-col items-center gap-2 p-3 bg-green-50 rounded-xl hover:bg-green-100 transition-colors btn-tap">
                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                    <i class="fab fa-whatsapp text-white"></i>
                </div>
                <span class="text-xs text-gray-600 font-medium">WhatsApp</span>
            </button>
            <button onclick="shareToTelegram()" class="flex flex-col items-center gap-2 p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors btn-tap">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                    <i class="fab fa-telegram text-white"></i>
                </div>
                <span class="text-xs text-gray-600 font-medium">Telegram</span>
            </button>
            <button onclick="shareToLinkedIn()" class="flex flex-col items-center gap-2 p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors btn-tap">
                <div class="w-10 h-10 bg-blue-700 rounded-full flex items-center justify-center">
                    <i class="fab fa-linkedin-in text-white"></i>
                </div>
                <span class="text-xs text-gray-600 font-medium">LinkedIn</span>
            </button>
            <button onclick="shareToTwitter()" class="flex flex-col items-center gap-2 p-3 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors btn-tap">
                <div class="w-10 h-10 bg-black rounded-full flex items-center justify-center">
                    <i class="fab fa-x-twitter text-white"></i>
                </div>
                <span class="text-xs text-gray-600 font-medium">X</span>
            </button>
        </div>
        
        <button onclick="shareNative()" class="w-full mt-5 py-3 bg-gray-900 text-white rounded-xl font-semibold hover:bg-gray-800 transition-colors btn-tap">
            <i class="fas fa-share-nodes mr-2"></i>
            More Options
        </button>
    </div>
</div>
