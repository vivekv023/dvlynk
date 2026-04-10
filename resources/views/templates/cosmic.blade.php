<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#6366f1';
        $secondaryColor = $card->theme['secondary_color'] ?? '#8b5cf6';
        $backgroundColor = $card->theme['background_color'] ?? '#0f172a';
    @endphp
    <title>{{ $card->full_name }} - Digital Card</title>
    <meta name="theme-color" content="{{ $primaryColor }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{slate:{850:'#1a2234'}},fontFamily:{sans:['Inter','sans-serif']}}}}</script>
    <style>
        body{font-family:'Inter',sans-serif;background:linear-gradient(135deg,{{ $backgroundColor }} 0%,#1e293b 100%);min-height:100vh}
        .glass{background:rgba(255,255,255,0.05);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.1)}
        .glass-dark{background:rgba(0,0,0,0.3);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.08)}
        .gradient-text{background:linear-gradient(135deg,{{ $primaryColor }},{{ $secondaryColor }});-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .icon-btn{transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
        .icon-btn:hover{transform:translateY(-3px) scale(1.05)}
        .icon-btn:active{transform:scale(0.95)}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
        @keyframes pulse-glow{0%,100%{box-shadow:0 0 20px rgba(99,102,241,0.3)}50%{box-shadow:0 0 40px rgba(99,102,241,0.6)}}
        .float-anim{animation:float 6s ease-in-out infinite}
        .pulse-glow{animation:pulse-glow 3s ease-in-out infinite}
        .section-card{transition:all 0.4s cubic-bezier(0.4,0,0.2,1)}
        .section-card:hover{transform:translateY(-2px);border-color:rgba(99,102,241,0.3)}
    </style>
</head>
<body class="antialiased">
    <div class="max-w-lg mx-auto px-4 py-8">
        
        <!-- Row 1: Profile Section -->
        <div class="glass rounded-3xl p-6 mb-4 float-anim">
            <div class="flex items-center gap-5">
                <!-- Profile Image -->
                <div class="relative flex-shrink-0">
                    <div class="w-24 h-24 rounded-2xl overflow-hidden border-2 border-transparent pulse-glow" style="border-color:{{ $primaryColor }}40">
                        <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:{{ $primaryColor }}">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
                
                <!-- Name & Company -->
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold text-white truncate">{{ $card->full_name }}</h1>
                    @if($card->designation)
                    <p class="text-sm font-medium mt-1 truncate" style="color:{{ $primaryColor }}">{{ $card->designation }}</p>
                    @endif
                    @if($card->company_name)
                    <p class="text-xs text-gray-400 mt-1 truncate">{{ $card->company_name }}</p>
                    @endif
                </div>
                
                <!-- QR Code -->
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 rounded-xl overflow-hidden border border-gray-700 bg-white p-1">
                        <img src="{{ route('card.qr-image', $card->slug) }}" alt="QR" class="w-full h-full">
                    </div>
                </div>
            </div>
            
            <!-- Bio (if exists) -->
            @if($card->bio)
            <div class="mt-4 pt-4 border-t border-gray-700/50">
                <p class="text-sm text-gray-300 leading-relaxed">{{ Str::limit($card->bio, 150) }}</p>
            </div>
            @endif
        </div>
        
        <!-- Row 2: Contact Icons -->
        @if($card->phone || $card->whatsapp || $card->email || $card->website || $card->address || $card->paymentLinks->where('is_active', true)->count() > 0)
        <div class="glass-dark rounded-2xl p-4 mb-4">
            <div class="flex justify-center gap-3 flex-wrap">
                @if($card->phone)
                <button onclick="openModal('call')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,#10b981,#059669)">
                    <i class="fas fa-phone text-sm"></i>
                </button>
                @endif
                @if($card->whatsapp)
                <button onclick="openModal('whatsapp')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,#22c55e,#16a34a)">
                    <i class="fab fa-whatsapp text-lg"></i>
                </button>
                @endif
                @if($card->email)
                <button onclick="openModal('email')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,#3b82f6,#2563eb)">
                    <i class="fas fa-envelope text-sm"></i>
                </button>
                @endif
                @if($card->website)
                <button onclick="window.open('{{ $card->website }}','_blank')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)">
                    <i class="fas fa-globe text-sm"></i>
                </button>
                @endif
                @if($card->address)
                <button onclick="openModal('map')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,#f43f5e,#e11d48)">
                    <i class="fas fa-location-dot text-sm"></i>
                </button>
                @endif
                @if($card->paymentLinks->where('is_active', true)->count() > 0)
                <button onclick="openModal('payment')" class="icon-btn w-12 h-12 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,{{ $primaryColor }},{{ $secondaryColor }})">
                    <i class="fas fa-credit-card text-sm"></i>
                </button>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Row 3: Services -->
        @if($card->services->count() > 0)
        <div class="glass rounded-2xl p-5 mb-4 section-card">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fas fa-briefcase" style="color:{{ $primaryColor }}"></i> Services
            </h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach($card->services->take(4) as $service)
                <div class="bg-white/5 rounded-xl p-3 border border-gray-700/50">
                    <div class="flex items-start gap-2">
                        @if($service->icon)
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:{{ $primaryColor }}20">
                            <i class="{{ $service->icon }}" style="color:{{ $primaryColor }};font-size:12px"></i>
                        </div>
                        @endif
                        <div class="min-w-0">
                            <h4 class="text-sm font-semibold text-white truncate">{{ $service->title }}</h4>
                            @if($service->price)
                            <p class="text-xs font-bold" style="color:{{ $primaryColor }}">{{ $service->currency ?? 'USD' }} {{ number_format($service->price, 2) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Row 4: Products -->
        @if($card->products->count() > 0)
        <div class="glass rounded-2xl p-5 mb-4 section-card">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fas fa-box-open" style="color:{{ $secondaryColor }}"></i> Products
            </h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach($card->products->take(4) as $product)
                <div class="bg-white/5 rounded-xl overflow-hidden border border-gray-700/50">
                    @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-24 object-cover">
                    @else
                    <div class="w-full h-24 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                        <i class="fas fa-image text-gray-600 text-2xl"></i>
                    </div>
                    @endif
                    <div class="p-3">
                        <h4 class="text-sm font-semibold text-white truncate">{{ $product->name }}</h4>
                        @if($product->price)
                        <p class="text-sm font-bold mt-1" style="color:{{ $secondaryColor }}">{{ $product->formatted_price }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Row 5: Portfolio -->
        @if($card->portfolios->count() > 0)
        <div class="glass rounded-2xl p-5 mb-4 section-card">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fas fa-images" style="color:{{ $primaryColor }}"></i> Portfolio
            </h3>
            <div class="grid grid-cols-3 gap-2">
                @foreach($card->portfolios->take(6) as $portfolio)
                <div class="aspect-square rounded-xl overflow-hidden border border-gray-700/50">
                    @if($portfolio->image_url)
                    <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                        <i class="fas fa-image text-gray-600"></i>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Row 6: Social Media -->
        @if($card->socialLinks->count() > 0)
        <div class="glass-dark rounded-2xl p-4 mb-4">
            <div class="flex justify-center gap-3 flex-wrap">
                @foreach($card->socialLinks as $link)
                <a href="{{ $link->url }}" target="_blank" class="icon-btn w-10 h-10 rounded-lg flex items-center justify-center bg-white/10 border border-gray-700/50 hover:border-gray-500">
                    <i class="{{ $link->platform_icon }} text-gray-300"></i>
                </a>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Action Buttons -->
        <div class="grid grid-cols-2 gap-3 mb-4">
            <a href="{{ route('card.vcard', $card->slug) }}" class="icon-btn flex items-center justify-center gap-2 py-3 rounded-xl font-semibold text-white" style="background:linear-gradient(135deg,{{ $primaryColor }},{{ $secondaryColor }})">
                <i class="fas fa-user-plus"></i>
                <span>Save Contact</span>
            </a>
            <button onclick="openModal('share')" class="icon-btn flex items-center justify-center gap-2 py-3 rounded-xl font-semibold text-white bg-white/10 border border-gray-700">
                <i class="fas fa-share-nodes"></i>
                <span>Share Card</span>
            </button>
        </div>
        
        <!-- Quick Actions -->
        <div class="grid grid-cols-3 gap-2">
            <button onclick="openModal('qr')" class="icon-btn flex items-center justify-center gap-1 py-2.5 rounded-lg text-xs font-medium text-gray-400 bg-white/5 border border-gray-700/50">
                <i class="fas fa-qrcode"></i>
                <span>QR</span>
            </button>
            <button onclick="openModal('contact')" class="icon-btn flex items-center justify-center gap-1 py-2.5 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-500">
                <i class="fas fa-comment-dots"></i>
                <span>Inquiry</span>
            </button>
            <button onclick="openModal('services')" class="icon-btn flex items-center justify-center gap-1 py-2.5 rounded-lg text-xs font-medium text-gray-400 bg-white/5 border border-gray-700/50">
                <i class="fas fa-th-large"></i>
                <span>More</span>
            </button>
        </div>
        
    </div>
    
    @include('templates.partials.modals')
    @include('templates.partials.scripts')
</body>
</html>
