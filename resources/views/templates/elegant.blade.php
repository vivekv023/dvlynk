<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#4f46e5';
        $secondaryColor = $card->theme['secondary_color'] ?? '#7c3aed';
        $backgroundColor = $card->theme['background_color'] ?? '#ffffff';
        $textColor = $card->theme['text_color'] ?? '#1f2937';
    @endphp
    @if($features['hasSeoOptimization'] && $card->seo_title)
    <title>{{ $card->seo_title }}</title>
    <meta name="description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    <meta name="keywords" content="{{ $card->seo_keywords ?? 'digital card, visiting card, professional' }}">
    <meta name="author" content="{{ $card->full_name }}">
    <meta property="og:title" content="{{ $card->seo_title }}">
    <meta property="og:description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    @else
    <title>{{ $card->full_name }} - Digital Card</title>
    <meta name="description" content="{{ $card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name }}">
    <meta property="og:title" content="{{ $card->full_name }}">
    <meta property="og:description" content="{{ $card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name }}">
    @endif
    <meta name="theme-color" content="{{ $primaryColor }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <meta property="og:url" content="{{ route('card.show', $card->slug) }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    @if($card->custom_font_family)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif
    
    @if($features['hasFacebookPixel'] && $card->facebook_pixel_id)
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init','{{ $card->facebook_pixel_id }}');
        fbq('track','PageView');
    </script>
    @endif
    
    @if($features['hasGoogleAnalytics'] && $card->google_analytics_id)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $card->google_analytics_id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $card->google_analytics_id }}');
    </script>
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{fontFamily:{serif:['Libre Baskerville','serif'],sans:['Open Sans','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Open Sans', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}
        .btn-tap{-webkit-tap-highlight-color:transparent;transition:all 0.3s ease}
        .btn-tap:active{transform:scale(0.95)}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
        .float-animation{animation:float 3s ease-in-out infinite}
        @keyframes modalIn{from{opacity:0;transform:scale(0.9) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
        .modal-animate{animation:modalIn 0.4s cubic-bezier(0.4,0,0.2,1)}
        .action-btn{transition:all 0.3s ease}
        .action-btn:hover{transform:translateY(-2px)}
        input:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent)}
        .gradient-primary{background:linear-gradient(135deg,var(--primary),var(--secondary))}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
<div class="max-w-md mx-auto min-h-screen">
    <!-- Elegant Card -->
    <div class="bg-white shadow-2xl rounded-none overflow-hidden">
        <!-- Header -->
        <div class="gradient-header px-6 pt-10 pb-8 relative overflow-hidden" style="background:linear-gradient(135deg,var(--primary),var(--secondary))">
            @if($card->video_background_url)
                @if(str_contains($card->video_background_url, 'youtube.com') || str_contains($card->video_background_url, 'youtu.be'))
                    @php
                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $card->video_background_url, $matches);
                        $youtubeId = $matches[1] ?? null;
                    @endphp
                    @if($youtubeId)
                    <div class="absolute inset-0">
                        <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0&playsinline=1" class="w-full h-full object-cover" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    @endif
                @else
                    <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline controls id="bgVideo">
                        <source src="{{ $card->video_background_url }}" type="video/mp4">
                    </video>
                @endif
                <div class="absolute inset-0" style="background-color:color-mix(in srgb, var(--primary) 70%, transparent)"></div>
            @endif
            <button onclick="openModal('share')" class="absolute top-4 right-4 w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition-all @if($card->video_background_url) z-10 @endif">
                <i class="fas fa-share-nodes"></i>
            </button>
            <div class="text-center">
                <div class="inline-block mb-4 {{ $card->animation_enabled ? 'float-animation' : '' }}">
                    <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-lg object-cover shadow-2xl border-4 border-white/20">
                </div>
                <h1 class="text-2xl font-bold text-white font-serif">{{ $card->full_name }}</h1>
                @if($card->designation)<p class="text-white/80 text-sm mt-1">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="px-5 -mt-6 relative z-10">
            @include('templates.partials.bio')
            <div class="flex justify-center gap-3 flex-wrap">
                @if($card->phone)
                <button onclick="openModal('call')" class="action-btn w-14 h-14 bg-white shadow-xl rounded-lg flex items-center justify-center text-gray-700 border border-gray-200">
                    <i class="fas fa-phone text-emerald-500"></i>
                </button>
                @endif
                @if($card->whatsapp)
                <button onclick="openModal('whatsapp')" class="action-btn w-14 h-14 bg-gradient-to-br from-emerald-400 to-green-500 shadow-xl rounded-lg flex items-center justify-center text-white">
                    <i class="fab fa-whatsapp text-xl"></i>
                </button>
                @endif
                @if($card->email)
                <button onclick="openModal('email')" class="action-btn w-14 h-14 bg-white shadow-xl rounded-lg flex items-center justify-center text-gray-700 border border-gray-200">
                    <i class="fas fa-envelope text-blue-500"></i>
                </button>
                @endif
                @if($card->website)
                <button onclick="window.open('{{ $card->website }}','_blank')" class="action-btn w-14 h-14 bg-white shadow-xl rounded-lg flex items-center justify-center text-gray-700 border border-gray-200">
                    <i class="fas fa-globe text-violet-500"></i>
                </button>
                @endif
                @if($card->address)
                <button onclick="openModal('map')" class="action-btn w-14 h-14 bg-gradient-to-br from-red-500 to-orange-500 shadow-xl rounded-lg flex items-center justify-center text-white">
                    <i class="fas fa-map-location-dot text-lg"></i>
                </button>
                @endif
                @if($card->paymentLinks->where('is_active', true)->count() > 0)
                <button onclick="openModal('payment')" class="action-btn w-14 h-14 bg-gradient-to-br from-violet-600 to-fuchsia-600 shadow-xl rounded-lg flex items-center justify-center text-white">
                    <i class="fas fa-credit-card text-lg"></i>
                </button>
                @endif
            </div>
        </div>

        <!-- Contact Details -->
        <div class="px-5 py-6">
            <div class="border-t border-b border-gray-200 py-4 space-y-3">
                @if($card->phone)
                <div onclick="openModal('call')" class="group flex items-center justify-between cursor-pointer hover:bg-gray-50 -mx-3 px-3 py-2 rounded-lg transition-all">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone text-gray-400 w-5"></i>
                        <span class="text-gray-600">Phone</span>
                    </div>
                    <span class="font-medium text-gray-900">{{ $card->phone }}</span>
                </div>
                @endif
                @if($card->email)
                <div onclick="openModal('email')" class="group flex items-center justify-between cursor-pointer hover:bg-gray-50 -mx-3 px-3 py-2 rounded-lg transition-all">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-envelope text-gray-400 w-5"></i>
                        <span class="text-gray-600">Email</span>
                    </div>
                    <span class="font-medium text-gray-900 truncate max-w-[180px]">{{ $card->email }}</span>
                </div>
                @endif
                @if($card->website)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-globe text-gray-400 w-5"></i>
                        <span class="text-gray-600">Website</span>
                    </div>
                    <a href="{{ $card->website }}" target="_blank" class="font-medium text-primary truncate max-w-[180px]" style="color:var(--primary)">{{ parse_url($card->website, PHP_URL_HOST) }}</a>
                </div>
                @endif
                @if($card->address)
                <div class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt text-gray-400 w-5 mt-0.5"></i>
                    <span class="text-gray-900 text-sm">{{ $card->address }}</span>
                </div>
                @endif
            </div>

            <!-- Social Links -->
            @if($card->socialLinks->count() > 0)
            <div class="flex flex-wrap gap-2 justify-center py-4">
                @foreach($card->socialLinks as $link)
                <a href="{{ $link->url }}" target="_blank" class="btn-tap w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 transition-all">
                    <i class="{{ $link->platform_icon }} text-gray-600 text-sm"></i>
                </a>
                @endforeach
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-4">
                <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3.5 gradient-header text-white rounded-lg font-semibold">
                    <i class="fas fa-download"></i>
                    Save
                </a>
                <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3.5 bg-gray-100 text-gray-700 rounded-lg font-semibold">
                    <i class="fas fa-share-alt"></i>
                    Share
                </button>
            </div>
            
            <div class="flex gap-3 mt-3">
                <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium">
                    <i class="fas fa-qrcode"></i>
                    QR Code
                </button>
                <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 gradient-primary text-white rounded-lg font-medium">
                    <i class="fas fa-comment-dots"></i>
                    Get In Touch
                </button>
            </div>

            @include('templates.partials.services')
            @include('templates.partials.products')
            @include('templates.partials.portfolios')
            @include('templates.partials.footer')
        </div>
    </div>
</div>

@include('templates.partials.modals')
@include('templates.partials.scripts')
</body>
</html>
