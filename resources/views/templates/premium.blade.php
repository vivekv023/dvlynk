<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#f59e0b';
        $secondaryColor = $card->theme['secondary_color'] ?? '#d97706';
        $backgroundColor = $card->theme['background_color'] ?? '#ffffff';
    @endphp
    <title>{{ $card->full_name }} - Digital Card</title>
    <meta name="theme-color" content="{{ $primaryColor }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Poppins','sans-serif']}}}}</script>
    <style>
        body{font-family:'Poppins',sans-serif;background:{{ $backgroundColor }};min-height:100vh}
        .premium-shadow{box-shadow:0 25px 50px -12px rgba(0,0,0,0.15)}
        .card-shadow{box-shadow:0 4px 6px -1px rgba(0,0,0,0.1),0 2px 4px -2px rgba(0,0,0,0.1)}
        .gradient-border{position:relative}
        .gradient-border::before{content:'';position:absolute;inset:0;padding:2px;background:linear-gradient(135deg,{{ $primaryColor }},{{ $secondaryColor }});border-radius:inherit;-webkit-mask:linear-gradient(#fff 0 0) content-box,linear-gradient(#fff 0 0);-webkit-mask-composite:xor;mask-composite:exclude}
        .icon-btn{transition:all 0.3s ease}
        .icon-btn:hover{transform:translateY(-2px)}
        .icon-btn:active{transform:scale(0.95)}
        @keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .animate-slide{animation:slideUp 0.5s ease forwards}
        .service-card{transition:all 0.3s ease}
        .service-card:hover{transform:translateY(-4px);box-shadow:0 10px 40px -10px rgba(0,0,0,0.2)}
        .product-img{transition:transform 0.5s ease}
        .product-card:hover .product-img{transform:scale(1.05)}
    </style>
</head>
<body class="antialiased">
    <div class="max-w-lg mx-auto px-4 py-6">
        
        <!-- Row 1: Profile Section -->
        <div class="bg-white rounded-3xl card-shadow p-6 mb-4 animate-slide">
            <div class="flex items-center gap-4">
                <!-- Profile Image -->
                <div class="relative flex-shrink-0">
                    <div class="w-28 h-28 rounded-2xl overflow-hidden gradient-border">
                        <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full flex items-center justify-center text-white" style="background:{{ $primaryColor }}">
                        <i class="fas fa-check text-xs"></i>
                    </div>
                </div>
                
                <!-- Name & Company -->
                <div class="flex-1 min-w-0">
                    <h1 class="text-xl font-bold text-gray-900">{{ $card->full_name }}</h1>
                    @if($card->designation)
                    <p class="text-sm font-medium mt-0.5" style="color:{{ $primaryColor }}">{{ $card->designation }}</p>
                    @endif
                    @if($card->company_name)
                    <p class="text-xs text-gray-500 mt-0.5">{{ $card->company_name }}</p>
                    @endif
                    
                    <!-- QR Code -->
                    <div class="mt-3 flex items-center gap-3">
                        <div class="w-14 h-14 rounded-lg overflow-hidden bg-gray-100 p-1">
                            <img src="{{ route('card.qr-image', $card->slug) }}" alt="QR" class="w-full h-full">
                        </div>
                        <button onclick="openModal('qr')" class="text-xs font-medium text-gray-500 hover:text-gray-700">
                            <i class="fas fa-qrcode mr-1"></i>View Full QR
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Bio -->
            @if($card->bio)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-sm text-gray-600 leading-relaxed">{{ Str::limit($card->bio, 200) }}</p>
            </div>
            @endif
        </div>
        
        <!-- Row 2: Contact Icons -->
        @if($card->phone || $card->whatsapp || $card->email || $card->website || $card->address || $card->paymentLinks->where('is_active', true)->count() > 0)
        <div class="bg-white rounded-2xl p-4 mb-4 card-shadow">
            <div class="flex justify-center gap-2 flex-wrap">
                @if($card->phone)
                <button onclick="openModal('call')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white" style="background:{{ $primaryColor }}">
                    <i class="fas fa-phone text-sm"></i>
                </button>
                @endif
                @if($card->whatsapp)
                <button onclick="openModal('whatsapp')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white bg-green-500">
                    <i class="fab fa-whatsapp text-base"></i>
                </button>
                @endif
                @if($card->email)
                <button onclick="openModal('email')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white bg-blue-500">
                    <i class="fas fa-envelope text-sm"></i>
                </button>
                @endif
                @if($card->website)
                <button onclick="window.open('{{ $card->website }}','_blank')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white bg-purple-500">
                    <i class="fas fa-globe text-sm"></i>
                </button>
                @endif
                @if($card->address)
                <button onclick="openModal('map')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white bg-red-500">
                    <i class="fas fa-location-dot text-sm"></i>
                </button>
                @endif
                @if($card->paymentLinks->where('is_active', true)->count() > 0)
                <button onclick="openModal('payment')" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center text-white" style="background:linear-gradient(135deg,{{ $primaryColor }},{{ $secondaryColor }})">
                    <i class="fas fa-credit-card text-sm"></i>
                </button>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Row 3: Services -->
        @if($card->services->count() > 0)
        <div class="bg-white rounded-2xl p-5 mb-4 card-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-briefcase" style="color:{{ $primaryColor }}"></i> Services
                </h3>
                <span class="text-xs text-gray-400">{{ $card->services->count() }} items</span>
            </div>
            <div class="space-y-3">
                @foreach($card->services->take(3) as $service)
                <div class="service-card bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <div class="flex items-start gap-3">
                        @if($service->icon)
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:{{ $primaryColor }}15">
                            <i class="{{ $service->icon }}" style="color:{{ $primaryColor }}"></i>
                        </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-gray-900">{{ $service->title }}</h4>
                            @if($service->description)
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $service->description }}</p>
                            @endif
                            @if($service->price)
                            <p class="text-sm font-bold mt-2" style="color:{{ $primaryColor }}">{{ $service->currency ?? 'USD' }} {{ number_format($service->price, 2) }}</p>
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
        <div class="bg-white rounded-2xl p-5 mb-4 card-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-box-open" style="color:{{ $secondaryColor }}"></i> Products
                </h3>
                <span class="text-xs text-gray-400">{{ $card->products->count() }} items</span>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach($card->products->take(4) as $product)
                <div class="product-card rounded-xl overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden h-32">
                        @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-img w-full h-full object-cover">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-2xl"></i>
                        </div>
                        @endif
                        @if($product->price)
                        <div class="absolute top-2 right-2 px-2 py-1 rounded-lg text-xs font-bold text-white" style="background:{{ $secondaryColor }}">
                            {{ $product->formatted_price }}
                        </div>
                        @endif
                    </div>
                    <div class="p-3">
                        <h4 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h4>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Row 5: Portfolio -->
        @if($card->portfolios->count() > 0)
        <div class="bg-white rounded-2xl p-5 mb-4 card-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-images" style="color:{{ $primaryColor }}"></i> Portfolio
                </h3>
                <span class="text-xs text-gray-400">{{ $card->portfolios->count() }} items</span>
            </div>
            <div class="grid grid-cols-4 gap-2">
                @foreach($card->portfolios->take(8) as $portfolio)
                <div class="aspect-square rounded-lg overflow-hidden border border-gray-100">
                    @if($portfolio->image_url)
                    <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400"></i>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Row 6: Social Media -->
        @if($card->socialLinks->count() > 0)
        <div class="bg-white rounded-2xl p-4 mb-4 card-shadow">
            <div class="flex justify-center gap-3 flex-wrap">
                @foreach($card->socialLinks as $link)
                <a href="{{ $link->url }}" target="_blank" class="icon-btn w-11 h-11 rounded-xl flex items-center justify-center bg-gray-100 hover:bg-gray-200">
                    <i class="{{ $link->platform_icon }} text-gray-600"></i>
                </a>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Action Buttons -->
        <div class="grid grid-cols-2 gap-3 mb-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="icon-btn flex items-center justify-center gap-2 py-3.5 rounded-xl font-semibold text-white" style="background:{{ $primaryColor }}">
                <i class="fas fa-download"></i>
                <span>Save Contact</span>
            </a>
            <button onclick="openModal('share')" class="icon-btn flex items-center justify-center gap-2 py-3.5 rounded-xl font-semibold text-gray-700 bg-gray-100">
                <i class="fas fa-share-alt"></i>
                <span>Share</span>
            </button>
        </div>
        
        <!-- Quick Actions -->
        <div class="flex gap-2">
            <button onclick="openModal('contact')" class="icon-btn flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-medium text-white" style="background:{{ $primaryColor }}">
                <i class="fas fa-paper-plane"></i>
                <span>Get In Touch</span>
            </button>
            <button onclick="openModal('qr')" class="icon-btn flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-medium text-gray-600 bg-gray-100">
                <i class="fas fa-qrcode"></i>
            </button>
        </div>
        
    </div>
    
    @include('templates.partials.modals')
    @include('templates.partials.scripts')
</body>
</html>
