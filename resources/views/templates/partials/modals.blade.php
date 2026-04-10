<!-- All Modals Partial -->

<!-- Map Modal -->
@if($card->address)
<div id="mapModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('map')">
    <div class="bg-white rounded-3xl max-w-md w-full modal-animate overflow-hidden" onclick="event.stopPropagation()">
        <div class="relative">
            <div class="bg-gradient-to-br from-red-500 to-orange-500 p-6">
                <button onclick="closeModal('map')" class="absolute top-4 right-4 w-8 h-8 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all z-10">
                    <i class="fas fa-times text-sm"></i>
                </button>
                
                <div class="text-center text-white">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-location-dot text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Visit Us</h3>
                    <p class="text-white/80 text-sm">{{ $card->address }}</p>
                </div>
            </div>
            
            <div class="p-4 bg-gray-50">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-4">
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-map-marked-alt text-red-500 text-2xl"></i>
                            </div>
                            <p class="text-gray-600 text-sm font-medium px-4">{{ $card->address }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($card->address) }}" target="_blank" 
                       class="flex-1 bg-gradient-to-r from-red-500 to-orange-500 text-white font-semibold py-3.5 rounded-xl flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-red-500/30 transition-all">
                        <i class="fas fa-directions"></i>
                        Get Directions
                    </a>
                    <button onclick="copyAddress()" class="px-5 py-3.5 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition-all">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- QR Code Modal -->
<div id="qrModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('qr')">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center transform transition-all modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('qr')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg" style="background:linear-gradient(135deg,var(--primary),var(--secondary))">
            <i class="fas fa-qrcode text-white text-2xl"></i>
        </div>
        
        <h3 class="text-xl font-bold text-gray-900 mb-2">Scan My Card</h3>
        <p class="text-gray-500 text-sm mb-6">Point your camera to save my contact</p>
        
        <div class="bg-white p-4 rounded-2xl shadow-xl inline-block mb-6 relative overflow-hidden">
            @if($card->animation_enabled)<div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -skew-x-12 animate-shine"></div>@endif
            <img src="{{ route('card.qr-image', $card->slug) }}" alt="QR Code" class="w-48 h-48 rounded-xl relative z-10">
        </div>
        
        <div class="flex gap-3">
            <button onclick="downloadQR()" class="flex-1 bg-gray-100 text-gray-700 font-semibold py-3.5 rounded-xl flex items-center justify-center gap-2 hover:bg-gray-200 transition-all">
                <i class="fas fa-download"></i>
                Download
            </button>
            <button onclick="openModal('share'); closeModal('qr')" class="flex-1 font-semibold py-3.5 rounded-xl flex items-center justify-center gap-2 transition-all text-white" style="background:linear-gradient(135deg,var(--primary),var(--secondary))">
                <i class="fas fa-share"></i>
                Share
            </button>
        </div>
    </div>
</div>

<!-- Share Modal -->
<div id="shareModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('share')">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('share')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/30">
            <i class="fas fa-share-nodes text-white text-2xl"></i>
        </div>
        
        <h3 class="text-xl font-bold text-gray-900 mb-2 text-center">Share Card</h3>
        <p class="text-gray-500 text-sm mb-6 text-center">Share my digital business card</p>
        
        <div class="mb-6">
            <div class="flex gap-2">
                <input type="text" id="shareUrl" value="{{ route('card.show', $card->slug) }}" readonly 
                       class="flex-1 px-4 py-3 bg-gray-100 border-0 rounded-xl text-sm text-gray-600">
                <button onclick="copyLink()" class="px-4 py-3 bg-gray-900 text-white rounded-xl hover:bg-gray-800 transition-colors">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-4 gap-3 mb-6">
            <button onclick="shareTo('whatsapp')" class="flex flex-col items-center gap-2 p-3 bg-green-500 rounded-2xl text-white hover:bg-green-600 transition-all hover:-translate-y-1">
                <i class="fab fa-whatsapp text-2xl"></i>
                <span class="text-xs font-medium">WhatsApp</span>
            </button>
            <button onclick="shareTo('telegram')" class="flex flex-col items-center gap-2 p-3 bg-blue-500 rounded-2xl text-white hover:bg-blue-600 transition-all hover:-translate-y-1">
                <i class="fab fa-telegram text-2xl"></i>
                <span class="text-xs font-medium">Telegram</span>
            </button>
            <button onclick="shareTo('linkedin')" class="flex flex-col items-center gap-2 p-3 bg-blue-700 rounded-2xl text-white hover:bg-blue-800 transition-all hover:-translate-y-1">
                <i class="fab fa-linkedin-in text-2xl"></i>
                <span class="text-xs font-medium">LinkedIn</span>
            </button>
            <button onclick="shareTo('twitter')" class="flex flex-col items-center gap-2 p-3 bg-gray-900 rounded-2xl text-white hover:bg-gray-800 transition-all hover:-translate-y-1">
                <i class="fab fa-x-twitter text-2xl"></i>
                <span class="text-xs font-medium">X</span>
            </button>
        </div>
        
        <button onclick="nativeShare()" class="w-full py-3.5 border-2 border-gray-200 rounded-xl text-gray-700 font-semibold flex items-center justify-center gap-2 hover:bg-gray-50 transition-all">
            <i class="fas fa-share-nodes"></i>
            More Options
        </button>
    </div>
</div>

<!-- Call Modal -->
@if($card->phone)
<div id="callModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('call')">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('call')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-500/30 {{ $card->animation_enabled ? 'animate-pulse-subtle' : '' }}">
            <i class="fas fa-phone text-white text-3xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Call Now</h3>
        <p class="text-gray-500 mb-6">{{ $card->phone }}</p>
        
        <a href="tel:{{ $card->phone }}" class="block w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4 hover:shadow-lg hover:shadow-emerald-500/30 transition-all">
            <i class="fas fa-phone"></i>
            Tap to Call
        </a>
        
        @if($card->whatsapp)
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}" target="_blank" class="block w-full bg-gradient-to-r from-emerald-400 to-green-500 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 hover:shadow-lg transition-all">
            <i class="fab fa-whatsapp text-xl"></i>
            Message on WhatsApp
        </a>
        @endif
    </div>
</div>
@endif

<!-- WhatsApp Modal -->
@if($card->whatsapp)
<div id="whatsappModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('whatsapp')">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('whatsapp')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="w-20 h-20 bg-gradient-to-br from-emerald-400 to-green-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-green-500/30">
            <i class="fab fa-whatsapp text-white text-4xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-gray-900 mb-2">WhatsApp</h3>
        <p class="text-gray-500 mb-6">{{ $card->whatsapp }}</p>
        
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}" target="_blank" class="block w-full bg-gradient-to-r from-emerald-400 to-green-500 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4 hover:shadow-lg transition-all">
            <i class="fab fa-whatsapp text-xl"></i>
            Open WhatsApp
        </a>
        
        <a href="https://wa.me/send?phone={{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}&text={{ urlencode('Hi! I found your digital business card.') }}" target="_blank" class="block w-full bg-gray-100 text-gray-700 font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 hover:bg-gray-200 transition-all">
            <i class="fas fa-comment-dots"></i>
            Send Message
        </a>
    </div>
</div>
@endif

<!-- Email Modal -->
@if($card->email)
<div id="emailModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('email')">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('email')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-500/30">
            <i class="fas fa-envelope text-white text-3xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Send Email</h3>
        <p class="text-gray-500 mb-6">{{ $card->email }}</p>
        
        <a href="mailto:{{ $card->email }}" class="block w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4 hover:shadow-lg hover:shadow-blue-500/30 transition-all">
            <i class="fas fa-paper-plane"></i>
            Open Email App
        </a>
        
        <button onclick="openModal('contact'); closeModal('email')" class="block w-full bg-gray-100 text-gray-700 font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 hover:bg-gray-200 transition-all">
            <i class="fas fa-comment-dots"></i>
            Send Message
        </button>
    </div>
</div>
@endif

<!-- Contact Modal -->
<div id="contactModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('contact')">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full max-h-[90vh] overflow-y-auto modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('contact')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-violet-500/30">
                <i class="fas fa-paper-plane text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Get In Touch</h3>
            <p class="text-gray-500 text-sm mt-1">Send a message to {{ $card->first_name }}</p>
        </div>
        
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            {{ session('success') }}
        </div>
        @endif
        
        <form action="{{ route('card.lead', $card->slug) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="text" name="name" placeholder="Your Name *" required 
                       class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
            </div>
            <div>
                <input type="email" name="email" placeholder="Your Email *" required 
                       class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
            </div>
            <div>
                <input type="tel" name="phone" placeholder="Phone Number" 
                       class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
            </div>
            <div>
                <textarea name="message" placeholder="Your Message *" rows="4" required
                          class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-purple-500/30 transition-all">
                <i class="fas fa-paper-plane"></i>
                Send Message
            </button>
        </form>
    </div>
</div>

<!-- Services Modal -->
@if($card->services->count() > 0)
<div id="servicesModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('services')">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('services')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all z-10">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-amber-500/30">
                <i class="fas fa-briefcase text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Services</h3>
            <p class="text-gray-500 text-sm mt-1">Professional services offered</p>
        </div>
        
        <div class="space-y-4">
            @foreach($card->services as $index => $service)
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-5 hover:shadow-lg transition-all border border-gray-200">
                <div class="flex items-start gap-4">
                    @if($service->icon)
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                        <i class="{{ $service->icon }} text-amber-600 text-xl"></i>
                    </div>
                    @else
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                        <i class="fas fa-star text-amber-600 text-xl"></i>
                    </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900 text-lg">{{ $service->title }}</h4>
                        @if($service->description)
                        <p class="text-gray-600 text-sm mt-2 leading-relaxed">{{ $service->description }}</p>
                        @endif
                        <div class="flex gap-2 mt-4">
                            <button onclick="closeModal('services'); openModal('contact')" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                                <i class="fas fa-paper-plane"></i>
                                Inquire
                            </button>
                            @if($card->phone)
                            <a href="tel:{{ $card->phone }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all flex items-center gap-2">
                                <i class="fas fa-phone"></i>
                                Call
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6 flex gap-3">
            <button onclick="openModal('contact'); closeModal('services')" class="flex-1 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold py-3.5 rounded-2xl flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-purple-500/30 transition-all">
                <i class="fas fa-envelope"></i>
                Contact Me
            </button>
        </div>
    </div>
</div>
@endif

<!-- Products Modal -->
@if($card->products->count() > 0)
<div id="productsModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('products')">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('products')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all z-10">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-cyan-500/30">
                <i class="fas fa-box-open text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Products</h3>
            <p class="text-gray-500 text-sm mt-1">Explore our product collection</p>
        </div>
        
        <div class="space-y-4">
            @foreach($card->products as $index => $product)
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl overflow-hidden hover:shadow-lg transition-all border border-gray-200">
                @if($product->image_url)
                <div class="relative overflow-hidden">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-40 object-cover hover:scale-105 transition-transform duration-500">
                </div>
                @else
                <div class="w-full h-32 bg-gradient-to-br from-cyan-100 to-teal-100 flex items-center justify-center">
                    <i class="fas fa-box text-cyan-400 text-4xl"></i>
                </div>
                @endif
                <div class="p-5">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-bold text-gray-900 text-lg">{{ $product->name }}</h4>
                        <span class="px-3 py-1 bg-gradient-to-r from-cyan-500 to-teal-500 text-white text-sm font-bold rounded-full">{{ $product->formatted_price }}</span>
                    </div>
                    @if($product->description)
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $product->description }}</p>
                    @endif
                    <div class="flex gap-2 mt-4">
                        @if($product->product_url)
                        <a href="{{ $product->product_url }}" target="_blank" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-teal-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fas fa-external-link-alt"></i>
                            View Details
                        </a>
                        @endif
                        <button onclick="closeModal('products'); openModal('contact')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all flex items-center gap-2">
                            <i class="fas fa-comment-dots"></i>
                            Inquire
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6 flex gap-3">
            <button onclick="openModal('contact'); closeModal('products')" class="flex-1 bg-gradient-to-r from-cyan-500 to-teal-600 text-white font-semibold py-3.5 rounded-2xl flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-cyan-500/30 transition-all">
                <i class="fas fa-envelope"></i>
                Contact Us
            </button>
        </div>
    </div>
</div>
@endif

<!-- Portfolio Modal -->
@if($card->portfolios->count() > 0)
<div id="portfolioModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('portfolio')">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('portfolio')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all z-10">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-pink-500/30">
                <i class="fas fa-images text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Portfolio</h3>
            <p class="text-gray-500 text-sm mt-1">My recent work & projects</p>
        </div>
        
        <div class="space-y-4">
            @foreach($card->portfolios as $index => $portfolio)
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl overflow-hidden hover:shadow-lg transition-all border border-gray-200">
                @if($portfolio->image_url)
                <div class="relative overflow-hidden group">
                    <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-white text-sm font-medium">View Project</span>
                    </div>
                </div>
                @else
                <div class="w-full h-40 bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center">
                    <i class="fas fa-image text-pink-400 text-4xl"></i>
                </div>
                @endif
                <div class="p-5">
                    <h4 class="font-bold text-gray-900 text-lg mb-2">{{ $portfolio->title }}</h4>
                    @if($portfolio->description)
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ $portfolio->description }}</p>
                    @endif
                    <div class="flex gap-2">
                        @if($portfolio->link)
                        <a href="{{ $portfolio->link }}" target="_blank" class="px-4 py-2 bg-gradient-to-r from-pink-500 to-rose-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fas fa-external-link-alt"></i>
                            View Project
                        </a>
                        @endif
                        <button onclick="closeModal('portfolio'); openModal('contact')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all flex items-center gap-2">
                            <i class="fas fa-comment-dots"></i>
                            Discuss
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6 flex gap-3">
            <button onclick="openModal('contact'); closeModal('portfolio')" class="flex-1 bg-gradient-to-r from-pink-500 to-rose-600 text-white font-semibold py-3.5 rounded-2xl flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-pink-500/30 transition-all">
                <i class="fas fa-envelope"></i>
                Work With Me
            </button>
        </div>
    </div>
</div>
@endif

<style>
@keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.modal-animate { animation: modalSlideUp 0.3s ease-out; }
</style>

<!-- Payment Modal -->
@if($card->paymentLinks->where('is_active', true)->count() > 0)
<div id="paymentModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeModal('payment')">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto modal-animate" onclick="event.stopPropagation()">
        <button onclick="closeModal('payment')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all z-10">
            <i class="fas fa-times text-sm"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-violet-500/30">
                <i class="fas fa-credit-card text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Payment Options</h3>
            <p class="text-gray-500 text-sm mt-1">Select your preferred payment method</p>
        </div>
        
        <div class="space-y-3">
            @foreach($card->paymentLinks->where('is_active', true) as $index => $paymentLink)
            <div class="border-2 border-gray-200 rounded-2xl p-4 hover:border-violet-300 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-violet-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-receipt text-violet-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $paymentLink->title }}</h4>
                            <p class="text-sm text-gray-500">{{ $paymentLink->currency }} {{ number_format($paymentLink->amount, 2) }}</p>
                        </div>
                    </div>
                </div>
                @if($paymentLink->description)
                <p class="text-xs text-gray-500 mb-3">{{ $paymentLink->description }}</p>
                @endif
                
                <div class="flex gap-2 flex-wrap">
                    @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                    <button onclick="toggleUpiDetails({{ $index }}, '{{ $paymentLink->upi_id }}', {{ $paymentLink->amount }}, '{{ $paymentLink->currency }}', '{{ $paymentLink->title }}')" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-emerald-500/30 transition-all">
                        <i class="fas fa-qrcode"></i>
                        <span>Pay with UPI</span>
                    </button>
                    @endif
                    
                    @if($paymentLink->stripe_link || $paymentLink->razorpay_link)
                    <a href="{{ $paymentLink->stripe_link ?: $paymentLink->razorpay_link }}" target="_blank" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-blue-500/30 transition-all">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Pay Now</span>
                    </a>
                    @endif
                </div>
                
                @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                <div id="upiQrSection{{ $index }}" class="hidden mt-4 pt-4 border-t border-gray-200">
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-3">Scan QR code to pay</p>
                        <div class="bg-white p-4 rounded-2xl inline-block shadow-lg mb-3 relative min-h-[120px] min-w-[120px]">
                            <div id="qrLoader{{ $index }}" class="absolute inset-0 flex items-center justify-center bg-white rounded-2xl z-10">
                                <div class="relative w-12 h-12">
                                    <div class="absolute inset-0 border-4 border-gray-200 rounded-full"></div>
                                    <div class="absolute inset-0 border-4 border-violet-600 rounded-full border-t-transparent animate-spin"></div>
                                </div>
                            </div>
                            <img id="qrCodeImg{{ $index }}" src="" alt="Payment QR Code" class="w-40 h-40 mx-auto block opacity-0 transition-opacity duration-300" style="opacity: 0;">
                        </div>
                        <div class="flex items-center justify-center gap-2 bg-gray-100 rounded-xl p-3 mb-3">
                            <span class="text-sm text-gray-600">UPI ID:</span>
                            <span class="font-mono font-semibold text-gray-900">{{ $paymentLink->upi_id }}</span>
                            <button onclick="copyUpiId('{{ $paymentLink->upi_id }}')" class="w-8 h-8 bg-violet-100 rounded-lg flex items-center justify-center text-violet-600 hover:bg-violet-200 transition-colors">
                                <i class="fas fa-copy text-xs"></i>
                            </button>
                        </div>
                        <button onclick="downloadQrCode({{ $index }}, '{{ $paymentLink->upi_id }}', {{ $paymentLink->amount }}, '{{ $paymentLink->currency }}', '{{ $paymentLink->title }}')" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-gray-700 font-medium text-sm flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-download"></i>
                            <span>Download QR Code</span>
                        </button>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        
        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <div class="flex items-center justify-center gap-2 text-sm text-gray-400">
                <i class="fas fa-lock"></i>
                <span>Secure payment via trusted gateways</span>
            </div>
        </div>
    </div>
</div>

<script>
function toggleUpiDetails(index, upiId, amount, currency, title) {
    var qrSection = document.getElementById('upiQrSection' + index);
    var qrImg = document.getElementById('qrCodeImg' + index);
    var loader = document.getElementById('qrLoader' + index);
    
    qrSection.classList.toggle('hidden');
    
    if (!qrSection.classList.contains('hidden')) {
        qrImg.onload = function() {
            qrImg.style.opacity = '1';
            if (loader) loader.style.display = 'none';
        };
        
        qrImg.onerror = function() {
            if (loader) loader.style.display = 'none';
            showToast('QR load failed');
        };
        
        qrImg.src = '/qr/upi?upi_id=' + encodeURIComponent(upiId) + '&amount=' + amount + '&currency=' + encodeURIComponent(currency) + '&name=' + encodeURIComponent(title) + '&t=' + Date.now();
    }
}

function copyUpiId(upiId) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(upiId).then(function() {
            showToast('UPI ID copied!');
        }).catch(function() {
            fallbackCopy(upiId);
        });
    } else {
        fallbackCopy(upiId);
    }
}

function fallbackCopy(text) {
    var textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-9999px';
    document.body.appendChild(textArea);
    textArea.select();
    try {
        document.execCommand('copy');
        showToast('UPI ID copied!');
    } catch (err) {
        showToast('Failed to copy');
    }
    document.body.removeChild(textArea);
}

function downloadQrCode(index, upiId, amount, currency, title) {
    var qrImg = document.getElementById('qrCodeImg' + index);
    
    if (!qrImg.src || qrImg.src === '') {
        qrImg.src = '/qr/upi?upi_id=' + encodeURIComponent(upiId) + '&amount=' + amount + '&currency=' + encodeURIComponent(currency) + '&name=' + encodeURIComponent(title) + '&t=' + Date.now();
        showToast('Generating QR...');
        setTimeout(function() {
            downloadQrCode(index, upiId, amount, currency, title);
        }, 2000);
        return;
    }
    
    var canvas = document.createElement('canvas');
    canvas.width = qrImg.naturalWidth || 250;
    canvas.height = qrImg.naturalHeight || 250;
    var ctx = canvas.getContext('2d');
    ctx.drawImage(qrImg, 0, 0);
    
    try {
        canvas.toBlob(function(blob) {
            if (blob && blob.size > 500) {
                var url = URL.createObjectURL(blob);
                var link = document.createElement('a');
                link.href = url;
                link.download = 'payment-qr.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
                showToast('QR Code downloaded!');
            } else {
                showToast('Please wait...');
            }
        }, 'image/png');
    } catch(e) {
        showToast('Download not supported');
    }
}

function showToast(message) {
    var existing = document.querySelector('.payment-toast');
    if (existing) existing.remove();
    
    var toast = document.createElement('div');
    toast.className = 'payment-toast fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white px-6 py-3 rounded-xl shadow-xl z-[60] flex items-center gap-2';
    toast.innerHTML = '<i class="fas fa-check-circle text-green-400"></i><span>' + message + '</span>';
    document.body.appendChild(toast);
    
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(function() {
            if (toast.parentNode) toast.remove();
        }, 300);
    }, 2500);
}
</script>
@endif
