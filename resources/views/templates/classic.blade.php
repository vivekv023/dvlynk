<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#4b5563';
        $secondaryColor = $card->theme['secondary_color'] ?? '#374151';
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Montserrat','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Montserrat', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
<div class="max-w-md mx-auto min-h-screen bg-white relative">
    @if($card->video_background_url)
        @if(str_contains($card->video_background_url, 'youtube.com') || str_contains($card->video_background_url, 'youtu.be'))
            @php
                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $card->video_background_url, $matches);
                $youtubeId = $matches[1] ?? null;
            @endphp
            @if($youtubeId)
            <div class="absolute inset-0 z-0">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0&playsinline=1" class="w-full h-full object-cover" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            @endif
        @else
            <video class="absolute inset-0 w-full h-full object-cover z-0" autoplay muted loop playsinline controls id="bgVideo">
                <source src="{{ $card->video_background_url }}" type="video/mp4">
            </video>
        @endif
        <div class="absolute inset-0 bg-black/50 z-0"></div>
    @endif
    <div class="px-6 pt-8 pb-6 relative z-10" style="background-color:var(--primary)">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 border-2 border-white rounded-full flex items-center justify-center">
                <i class="fas fa-id-card text-white"></i>
            </div>
            <div class="text-white/60 text-xs">Digital Card</div>
        </div>
    </div>
    <div class="px-6 -mt-10 relative z-10">
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-gray-100 shadow object-cover">
            <h1 class="text-xl font-bold text-gray-900">{{ $card->full_name }}</h1>
            @if($card->designation)<p class="text-gray-500 text-sm mt-1">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-gray-400 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
    </div>
    <div class="px-6 py-6 space-y-4">
        <div class="flex gap-2">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 text-white rounded-lg" style="background-color:var(--primary)"><i class="fas fa-phone"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-green-500 text-white rounded-lg"><i class="fab fa-whatsapp"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-blue-500 text-white rounded-lg"><i class="fas fa-envelope"></i></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-blue-500 text-white rounded-lg"><i class="fas fa-globe"></i></button>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-red-500 text-white rounded-lg"><i class="fas fa-map-location-dot"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-violet-600 text-white rounded-lg"><i class="fas fa-credit-card"></i></button>@endif
        </div>
        <div class="border border-gray-200 rounded-xl p-4 space-y-3">
            @if($card->phone)<button onclick="openModal('call')" class="w-full flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-phone text-gray-500 text-xs"></i></div><div class="flex-1"><p class="text-xs text-gray-400">Phone</p><p class="text-sm font-medium">{{ $card->phone }}</p></div></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="w-full flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope text-gray-500 text-xs"></i></div><div class="flex-1"><p class="text-xs text-gray-400">Email</p><p class="text-sm font-medium">{{ $card->email }}</p></div></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="w-full flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-globe text-gray-500 text-xs"></i></div><div class="flex-1"><p class="text-xs text-gray-400">Website</p><p class="text-sm font-medium">{{ parse_url($card->website, PHP_URL_HOST) }}</p></div></button>@endif
        </div>
        @include('templates.partials.bio')
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200"><i class="{{ $link->platform_icon }} text-gray-600 text-sm"></i></a>@endforeach</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 text-white rounded-lg font-medium" style="background-color:var(--primary)"><i class="fas fa-download"></i>Save</a>
            <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium"><i class="fas fa-share-alt"></i>Share</button>
        </div>
        <div class="flex gap-3">
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium"><i class="fas fa-qrcode"></i>QR Code</button>
            <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 text-white rounded-lg font-medium" style="background-color:var(--primary)"><i class="fas fa-envelope"></i>Get In Touch</button>
        </div>
        @include('templates.partials.services')
        @include('templates.partials.products')
        @include('templates.partials.portfolios')
        @include('templates.partials.modals')
    </div>
</div>
@include('templates.partials.scripts')
</body>
</html>
