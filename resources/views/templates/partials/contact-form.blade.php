<!-- Contact Form -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-50">
        <h3 class="font-semibold text-gray-900 flex items-center gap-2">
            <i class="fas fa-message text-green-600"></i>
            Get In Touch
        </h3>
    </div>
    <div class="p-4">
        @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif
        <form action="{{ route('card.lead', $card->slug) }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <input type="text" name="name" placeholder="Your Name *" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all">
            </div>
            <div>
                <input type="email" name="email" placeholder="Your Email *" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all">
            </div>
            <div>
                <input type="tel" name="phone" placeholder="Phone Number" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all">
            </div>
            <div>
                <textarea name="message" placeholder="Message (Optional)" rows="2" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all resize-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3.5 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all hover:shadow-lg hover:shadow-primary-500/30 btn-tap">
                <i class="fas fa-paper-plane mr-2"></i>
                Send Message
            </button>
        </form>
    </div>
</div>
