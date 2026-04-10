<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $card->seo_title ?? $card->full_name . ' - Digital VCard' }}</title>
    <meta name="description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    <meta name="author" content="{{ $card->full_name }}">
    <meta name="theme-color" content="#0f172a">
    
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $card->seo_title ?? $card->full_name }}">
    <meta property="og:description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { slate: { 850: '#1a2234', 950: '#0f172a' } }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); min-height: 100vh; }
        .glass-card { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); }
        .glass-card:hover { background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 255, 255, 0.12); }
        .gradient-border { position: relative; }
        .gradient-border::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1px; background: linear-gradient(135deg, rgba(139, 92, 246, 0.5), rgba(59, 130, 246, 0.5), rgba(236, 72, 153, 0.5)); -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0); -webkit-mask-composite: xor; mask-composite: exclude; }
        .glow { box-shadow: 0 0 60px -10px rgba(139, 92, 246, 0.3), 0 0 100px -20px rgba(59, 130, 246, 0.2); }
        .action-btn { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .action-btn:hover { transform: translateY(-4px) scale(1.02); }
        .action-btn:active { transform: translateY(-2px) scale(0.98); }
        .modal-overlay { backdrop-filter: blur(8px); background: rgba(0, 0, 0, 0.7); }
        .modal-content { animation: modalIn 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.9) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .float-animation { animation: float 4s ease-in-out infinite; }
        .shimmer { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent); background-size: 200% 100%; animation: shimmer 3s infinite; }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
        .social-icon { transition: all 0.3s ease; }
        .social-icon:hover { transform: translateY(-3px) scale(1.1); }
        .qr-shine { position: relative; overflow: hidden; }
        .qr-shine::after { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.1) 50%, transparent 60%); animation: qrShine 3s infinite; }
        @keyframes qrShine { 0% { transform: translateX(-100%) rotate(45deg); } 100% { transform: translateX(100%) rotate(45deg); } }
        .profile-ring { background: linear-gradient(135deg, #8b5cf6, #3b82f6, #ec4899); padding: 4px; border-radius: 50%; }
        input:focus, textarea:focus { outline: none; border-color: rgba(139, 92, 246, 0.5); box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%); transition: all 0.3s ease; }
        .btn-primary:hover { background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); transform: translateY(-2px); box-shadow: 0 10px 30px -10px rgba(139, 92, 246, 0.5); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Beautiful Card -->
        <div class="glass-card rounded-3xl overflow-hidden glow">
            <!-- Header -->
            <div class="relative h-32 bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.03\"%3E%3Cpath d=\"M20 20c0-5.5 4.5-10 10-10s10 4.5 10 10-4.5 10-10 10c0 5.5-4.5 10-10 10s-10-4.5-10-10 4.5-10 10-10zM20 20c0 5.5-4.5 10-10 10s-10-4.5-10-10S4.5 10 10 10s10 4.5 10 10z'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                <div class="absolute -bottom-1 left-0 right-0 h-16 bg-gradient-to-t from-white dark:from-slate-50"></div>
                
                <button onclick="openModal('share')" class="absolute top-4 right-4 w-10 h-10 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center text-white/80 hover:bg-white/20 hover:text-white transition-all z-10">
                    <i class="fas fa-share-nodes text-sm"></i>
                </button>
            </div>
            
            <!-- Profile -->
            <div class="relative -mt-16 px-6">
                <div class="flex justify-center">
                    <div class="profile-ring float-animation">
                        <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-28 h-28 rounded-full object-cover border-4 border-white dark:border-slate-50 shadow-2xl">
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $card->full_name }}</h1>
                    @if($card->designation)<p class="text-slate-600 dark:text-slate-400 font-medium mt-1">{{ $card->designation }}</p>@endif
                    @if($card->company_name)<p class="text-slate-500 dark:text-slate-500 text-sm mt-0.5">{{ $card->company_name }}</p>@endif
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="px-6 py-5">
                <div class="flex justify-center gap-3">
                    @if($card->phone)
                    <button onclick="openModal('call')" class="action-btn w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                        <i class="fas fa-phone text-lg"></i>
                    </button>
                    @endif
                    @if($card->whatsapp)
                    <button onclick="openModal('whatsapp')" class="action-btn w-14 h-14 bg-gradient-to-br from-emerald-400 to-green-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                        <i class="fab fa-whatsapp text-2xl"></i>
                    </button>
                    @endif
                    @if($card->email)
                    <button onclick="openModal('email')" class="action-btn w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                        <i class="fas fa-envelope text-lg"></i>
                    </button>
                    @endif
                    @if($card->website)
                    <button onclick="window.open('{{ $card->website }}', '_blank')" class="action-btn w-14 h-14 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-violet-500/30">
                        <i class="fas fa-globe text-lg"></i>
                    </button>
                    @endif
                    @if($card->paymentLinks->where('is_active', true)->count() > 0)
                    <button onclick="openModal('payment')" class="action-btn w-14 h-14 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-violet-500/30">
                        <i class="fas fa-credit-card text-lg"></i>
                    </button>
                    @endif
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="px-6 pb-4">
                <div class="space-y-2">
                    @if($card->phone)
                    <div onclick="openModal('call')" class="group flex items-center gap-4 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer">
                        <div class="w-11 h-11 bg-white dark:bg-slate-700 rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                            <i class="fas fa-phone text-emerald-500"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-slate-400 uppercase tracking-wide">Phone</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $card->phone }}</p>
                        </div>
                        <i class="fas fa-chevron-right text-slate-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                    @endif
                    
                    @if($card->email)
                    <div onclick="openModal('email')" class="group flex items-center gap-4 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer">
                        <div class="w-11 h-11 bg-white dark:bg-slate-700 rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                            <i class="fas fa-envelope text-blue-500"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-slate-400 uppercase tracking-wide">Email</p>
                            <p class="text-slate-900 dark:text-white font-medium truncate">{{ $card->email }}</p>
                        </div>
                        <i class="fas fa-chevron-right text-slate-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                    @endif
                    
                    @if($card->address)
                    <div class="group flex items-center gap-4 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/50">
                        <div class="w-11 h-11 bg-white dark:bg-slate-700 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-location-dot text-orange-500"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-slate-400 uppercase tracking-wide">Address</p>
                            <p class="text-slate-900 dark:text-white font-medium text-sm">{{ $card->address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Social Links -->
            @if($card->socialLinks->count() > 0)
            <div class="px-6 pb-4">
                <div class="flex items-center justify-center gap-3">
                    @foreach($card->socialLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" class="social-icon w-11 h-11 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-primary-500 hover:text-white transition-all">
                        <i class="{{ $link->platform_icon }}"></i>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Action Buttons -->
            <div class="px-6 pb-6">
                <div class="flex gap-3">
                    <button onclick="openModal('contact')" class="flex-1 btn-primary text-white font-semibold py-3.5 rounded-2xl flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane text-sm"></i>
                        Get In Touch
                    </button>
                    <button onclick="openModal('qr')" class="w-14 h-14 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                        <i class="fas fa-qrcode text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="px-6 pb-6">
                <div class="text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-slate-400 hover:text-primary-500 transition-colors">
                        <i class="fas fa-id-card"></i>
                        <span>Powered by DigitalVCard</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Modal -->
    <div id="qrModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('qr')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-sm w-full text-center" onclick="event.stopPropagation()">
            <button onclick="closeModal('qr')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Scan My Card</h3>
            <p class="text-slate-500 text-sm mb-6">Scan this QR code to save my contact</p>
            
            <div class="bg-white p-4 rounded-2xl shadow-xl inline-block mb-6 qr-shine">
                <img src="{{ route('card.qr-image', $card->slug) }}" alt="QR Code" class="w-48 h-48 rounded-xl">
            </div>
            
            <div class="flex gap-3">
                <button onclick="downloadQR()" class="flex-1 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold py-3 rounded-xl flex items-center justify-center gap-2 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                    <i class="fas fa-download"></i>
                    Download
                </button>
                <button onclick="openModal('share'); closeModal('qr')" class="flex-1 btn-primary text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                    <i class="fas fa-share"></i>
                    Share
                </button>
            </div>
        </div>
    </div>

    <!-- Share Modal -->
    <div id="shareModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('share')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-sm w-full" onclick="event.stopPropagation()">
            <button onclick="closeModal('share')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Share Card</h3>
            <p class="text-slate-500 text-sm mb-6">Share my digital business card</p>
            
            <div class="mb-6">
                <div class="flex gap-2">
                    <input type="text" id="shareUrl" value="{{ route('card.show', $card->slug) }}" readonly class="flex-1 px-4 py-3 bg-slate-100 dark:bg-slate-800 border-0 rounded-xl text-sm text-slate-600 dark:text-slate-300">
                    <button onclick="copyLink()" class="px-4 py-3 bg-slate-900 dark:bg-slate-700 text-white rounded-xl hover:bg-slate-800 dark:hover:bg-slate-600 transition-colors">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-4 gap-3 mb-6">
                <button onclick="shareTo('whatsapp')" class="flex flex-col items-center gap-2 p-3 bg-green-500 rounded-2xl text-white hover:bg-green-600 transition-colors">
                    <i class="fab fa-whatsapp text-2xl"></i>
                    <span class="text-xs font-medium">WhatsApp</span>
                </button>
                <button onclick="shareTo('telegram')" class="flex flex-col items-center gap-2 p-3 bg-blue-500 rounded-2xl text-white hover:bg-blue-600 transition-colors">
                    <i class="fab fa-telegram text-2xl"></i>
                    <span class="text-xs font-medium">Telegram</span>
                </button>
                <button onclick="shareTo('linkedin')" class="flex flex-col items-center gap-2 p-3 bg-blue-700 rounded-2xl text-white hover:bg-blue-800 transition-colors">
                    <i class="fab fa-linkedin-in text-2xl"></i>
                    <span class="text-xs font-medium">LinkedIn</span>
                </button>
                <button onclick="shareTo('twitter')" class="flex flex-col items-center gap-2 p-3 bg-slate-900 rounded-2xl text-white hover:bg-slate-800 transition-colors">
                    <i class="fab fa-x-twitter text-2xl"></i>
                    <span class="text-xs font-medium">X</span>
                </button>
            </div>
            
            <button onclick="nativeShare()" class="w-full py-3 border-2 border-slate-200 dark:border-slate-700 rounded-xl text-slate-700 dark:text-slate-300 font-semibold flex items-center justify-center gap-2 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                <i class="fas fa-share-nodes"></i>
                More Options
            </button>
        </div>
    </div>

    <!-- Call Modal -->
    @if($card->phone)
    <div id="callModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('call')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-sm w-full text-center" onclick="event.stopPropagation()">
            <button onclick="closeModal('call')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-500/30">
                <i class="fas fa-phone text-white text-3xl"></i>
            </div>
            
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Call Now</h3>
            <p class="text-slate-500 mb-6">{{ $card->phone }}</p>
            
            <a href="tel:{{ $card->phone }}" class="block w-full btn-primary text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4">
                <i class="fas fa-phone"></i>
                Tap to Call
            </a>
            
            @if($card->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}" target="_blank" class="block w-full bg-gradient-to-r from-emerald-400 to-green-500 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3">
                <i class="fab fa-whatsapp text-xl"></i>
                Message on WhatsApp
            </a>
            @endif
        </div>
    </div>
    @endif

    <!-- WhatsApp Modal -->
    @if($card->whatsapp)
    <div id="whatsappModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('whatsapp')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-sm w-full text-center" onclick="event.stopPropagation()">
            <button onclick="closeModal('whatsapp')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="w-20 h-20 bg-gradient-to-br from-emerald-400 to-green-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-green-500/30">
                <i class="fab fa-whatsapp text-white text-4xl"></i>
            </div>
            
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">WhatsApp</h3>
            <p class="text-slate-500 mb-6">{{ $card->whatsapp }}</p>
            
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}" target="_blank" class="block w-full bg-gradient-to-r from-emerald-400 to-green-500 text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4">
                <i class="fab fa-whatsapp text-xl"></i>
                Open WhatsApp
            </a>
            
            <a href="https://wa.me/send?phone={{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}&text={{ urlencode('Hi! I found your digital business card.') }}" target="_blank" class="block w-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold py-4 rounded-2xl flex items-center justify-center gap-3">
                <i class="fas fa-comment-dots"></i>
                Send Message
            </a>
        </div>
    </div>
    @endif

    <!-- Email Modal -->
    @if($card->email)
    <div id="emailModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('email')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-sm w-full text-center" onclick="event.stopPropagation()">
            <button onclick="closeModal('email')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-500/30">
                <i class="fas fa-envelope text-white text-3xl"></i>
            </div>
            
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Send Email</h3>
            <p class="text-slate-500 mb-6">{{ $card->email }}</p>
            
            <a href="mailto:{{ $card->email }}" class="block w-full btn-primary text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-3 mb-4">
                <i class="fas fa-paper-plane"></i>
                Open Email App
            </a>
            
            <button onclick="openModal('contact'); closeModal('email')" class="block w-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold py-4 rounded-2xl flex items-center justify-center gap-3">
                <i class="fas fa-comment-dots"></i>
                Send Message
            </button>
        </div>
    </div>
    @endif

    <!-- Contact Modal -->
    <div id="contactModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('contact')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-md w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <button onclick="closeModal('contact')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-violet-500/30">
                    <i class="fas fa-paper-plane text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Get In Touch</h3>
                <p class="text-slate-500 text-sm mt-1">Send a message to {{ $card->first_name }}</p>
            </div>
            
            @if(session('success'))
            <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 p-4 rounded-2xl mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
                {{ session('success') }}
            </div>
            @endif
            
            <form action="{{ route('card.lead', $card->slug) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="name" placeholder="Your Name *" required class="w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 transition-all">
                </div>
                <div>
                    <input type="email" name="email" placeholder="Your Email *" required class="w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 transition-all">
                </div>
                <div>
                    <input type="tel" name="phone" placeholder="Phone Number" class="w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 transition-all">
                </div>
                <div>
                    <textarea name="message" placeholder="Your Message *" rows="4" required class="w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 transition-all resize-none"></textarea>
                </div>
                <button type="submit" class="w-full btn-primary text-white font-semibold py-4 rounded-2xl flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    Send Message
                </button>
            </form>
        </div>
    </div>

    <script>
        const cardUrl = '{{ route('card.show', $card->slug) }}';
        const cardTitle = '{{ $card->full_name }}';
        
        function openModal(name) {
            const modal = document.getElementById(name + 'Modal');
            if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow = 'hidden'; }
        }
        
        function closeModal(name) {
            const modal = document.getElementById(name + 'Modal');
            if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; }
        }
        
        function copyLink() {
            navigator.clipboard.writeText(document.getElementById('shareUrl').value).then(() => {
                const btn = event.target.closest('button');
                const icon = btn.querySelector('i');
                icon.className = 'fas fa-check';
                btn.classList.add('bg-green-500');
                setTimeout(() => { icon.className = 'fas fa-copy'; btn.classList.remove('bg-green-500'); }, 2000);
            });
        }
        
        function shareTo(platform) {
            const text = encodeURIComponent('Check out this digital business card: ' + cardTitle);
            const url = encodeURIComponent(cardUrl);
            const urls = {
                whatsapp: `https://wa.me/?text=${text}%20${url}`,
                telegram: `https://t.me/share/url?url=${url}&text=${text}`,
                linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${url}`,
                twitter: `https://twitter.com/intent/tweet?text=${text}&url=${url}`
            };
            if (urls[platform]) window.open(urls[platform], '_blank');
        }
        
        function nativeShare() {
            if (navigator.share) { navigator.share({ title: cardTitle, text: 'Check out this digital business card', url: cardUrl }).catch(() => {}); }
            else { copyLink(); }
        }
        
        function downloadQR() {
            const qrImage = document.querySelector('#qrModal img').src;
            fetch(qrImage).then(response => response.blob()).then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url; a.download = '{{ $card->slug }}-qrcode.png';
                document.body.appendChild(a); a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
            });
        }
        
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') { document.querySelectorAll('.modal-overlay').forEach(m => { m.classList.add('hidden'); m.classList.remove('flex'); }); document.body.style.overflow = ''; } });
    </script>
    
    @if($card->facebook_pixel_id)
    <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $card->facebook_pixel_id }}');fbq('track','PageView');</script>
    @endif
    
    @if($card->google_analytics_id)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $card->google_analytics_id }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $card->google_analytics_id }}');</script>
    @endif
    
    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 modal-overlay hidden items-center justify-center z-50 p-4" onclick="closeModal('payment')">
        <div class="modal-content bg-white dark:bg-slate-900 rounded-3xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <button onclick="closeModal('payment')" class="absolute top-4 right-4 w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-violet-500/30">
                    <i class="fas fa-credit-card text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Payment Options</h3>
                <p class="text-slate-500 text-sm mt-1">Select your preferred payment method</p>
            </div>
            
            <div class="space-y-3" id="paymentOptionsList">
                @foreach($card->paymentLinks->where('is_active', true) as $index => $paymentLink)
                <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-4 hover:border-violet-300 dark:hover:border-violet-600 transition-all">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-violet-100 dark:bg-violet-900/30 rounded-xl flex items-center justify-center">
                                <i class="fas fa-receipt text-violet-600 dark:text-violet-400"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-900 dark:text-white">{{ $paymentLink->title }}</h4>
                                <p class="text-sm text-slate-500">{{ $paymentLink->currency }} {{ number_format($paymentLink->amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                    @if($paymentLink->description)
                    <p class="text-xs text-slate-500 mb-3 pl-13">{{ $paymentLink->description }}</p>
                    @endif
                    
                    <div class="flex gap-2">
                        @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                        <button onclick="showUpiQr('{{ $paymentLink->upi_id }}', {{ $paymentLink->amount }}, '{{ $paymentLink->currency }}', '{{ $paymentLink->title }}', {{ $index }})" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:from-emerald-600 hover:to-green-700 transition-all">
                            <i class="fas fa-qrcode"></i>
                            <span>Pay with UPI</span>
                        </button>
                        @endif
                        
                        @if($paymentLink->stripe_link || $paymentLink->razorpay_link)
                        <a href="{{ $paymentLink->stripe_link ?: $paymentLink->razorpay_link }}" target="_blank" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:from-blue-600 hover:to-indigo-700 transition-all">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Pay Now</span>
                        </a>
                        @endif
                        
                        @if($paymentLink->payment_type === 'bank')
                        <button onclick="showBankDetails({{ $index }})" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:from-amber-600 hover:to-orange-700 transition-all">
                            <i class="fas fa-university"></i>
                            <span>Bank Details</span>
                        </button>
                        @endif
                    </div>
                    
                    <!-- UPI QR Section -->
                    @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                    <div id="upiQrSection{{ $index }}" class="hidden mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <div class="text-center">
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">Scan QR code to pay</p>
                            <div class="bg-white p-4 rounded-2xl inline-block shadow-lg mb-3" id="qrCodeContainer{{ $index }}">
                                <img id="qrCodeImg{{ $index }}" src="" alt="Payment QR Code" class="w-40 h-40 mx-auto">
                            </div>
                            <div class="flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800 rounded-xl p-3 mb-3">
                                <span class="text-sm text-slate-600 dark:text-slate-400">UPI ID:</span>
                                <span class="font-mono font-semibold text-slate-900 dark:text-white">{{ $paymentLink->upi_id }}</span>
                                <button onclick="copyUpiId('{{ $paymentLink->upi_id }}')" class="w-8 h-8 bg-violet-100 dark:bg-violet-900/30 rounded-lg flex items-center justify-center text-violet-600 dark:text-violet-400 hover:bg-violet-200 dark:hover:bg-violet-900/50 transition-colors">
                                    <i class="fas fa-copy text-xs"></i>
                                </button>
                            </div>
                            <button onclick="downloadQrCode({{ $index }}, '{{ $paymentLink->title }}')" class="w-full px-4 py-2.5 border-2 border-slate-200 dark:border-slate-700 rounded-xl text-slate-700 dark:text-slate-300 font-medium text-sm flex items-center justify-center gap-2 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <i class="fas fa-download"></i>
                                <span>Download QR Code</span>
                            </button>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Bank Details Section -->
                    @if($paymentLink->payment_type === 'bank')
                    <div id="bankDetailsSection{{ $index }}" class="hidden mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-3 text-center">Bank transfer details will be shared after confirmation</p>
                        <a href="mailto:{{ $card->email }}?subject=Request for Bank Transfer Details - {{ $paymentLink->title }}" class="block w-full px-4 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-medium text-sm flex items-center justify-center gap-2 hover:from-amber-600 hover:to-orange-700 transition-all">
                            <i class="fas fa-envelope"></i>
                            <span>Request Bank Details</span>
                        </a>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-700 text-center">
                <div class="flex items-center justify-center gap-2 text-xs text-slate-400">
                    <i class="fas fa-lock"></i>
                    <span>Secure payment via trusted gateways</span>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showUpiQr(upiId, amount, currency, title, index) {
            const qrSection = document.getElementById('upiQrSection' + index);
            const qrImg = document.getElementById('qrCodeImg' + index);
            
            // Toggle visibility
            qrSection.classList.toggle('hidden');
            
            // If showing and QR not loaded, generate it
            if (!qrSection.classList.contains('hidden') && !qrImg.src) {
                const upiUrl = `upi://pay?pa=${upiId}&pn=${encodeURIComponent(title)}&am=${amount}&cu=${currency}&tn=${encodeURIComponent(title)}`;
                qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(upiUrl)}&bgcolor=ffffff&color=4f46e5`;
            }
        }
        
        function showBankDetails(index) {
            const bankSection = document.getElementById('bankDetailsSection' + index);
            bankSection.classList.toggle('hidden');
        }
        
        function copyUpiId(upiId) {
            navigator.clipboard.writeText(upiId).then(() => {
                showToast('UPI ID copied to clipboard!');
            });
        }
        
        function downloadQrCode(index, title) {
            const qrImg = document.getElementById('qrCodeImg' + index);
            if (qrImg.src) {
                fetch(qrImg.src)
                    .then(response => response.blob())
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = title.replace(/\s+/g, '-').toLowerCase() + '-qr-code.png';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                        showToast('QR Code downloaded!');
                    });
            }
        }
        
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white px-6 py-3 rounded-xl shadow-xl z-50 flex items-center gap-2';
            toast.innerHTML = '<i class="fas fa-check-circle text-green-400"></i><span>' + message + '</span>';
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }
    </script>
</body>
</html>
