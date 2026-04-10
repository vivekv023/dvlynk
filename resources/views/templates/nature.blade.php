<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#166534';
        $secondaryColor = $card->theme['secondary_color'] ?? '#059669';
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
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    @if($card->custom_font_family)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Nunito','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Nunito', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
        .gradient-header{background:linear-gradient(135deg,var(--primary),var(--secondary))}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
<div class="max-w-md mx-auto min-h-screen bg-white shadow-2xl">
    <div class="gradient-header px-6 pt-10 pb-14 relative overflow-hidden">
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
            <div class="absolute inset-0" style="background:linear-gradient(135deg,color-mix(in srgb, var(--primary) 60%, transparent),color-mix(in srgb, var(--secondary) 60%, transparent))"></div>
        @endif
        <div class="absolute top-0 left-0 w-full h-full @if($card->video_background_url) hidden @endif"><div class="absolute top-4 left-4 text-white/10 text-6xl">🌿</div><div class="absolute bottom-4 right-4 text-white/10 text-4xl">🍃</div><div class="absolute top-1/2 right-8 text-white/10 text-5xl">🌱</div></div>
        <div class="relative text-center">
            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-26 h-26 rounded-full mx-auto mb-4 border-4 border-white/30 shadow-xl object-cover">
            <h1 class="text-2xl font-bold text-white">{{ $card->full_name }}</h1>
            @if($card->designation)<p class="text-white/80 text-sm mt-1">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
    </div>
    <div class="px-5 py-6 space-y-4 -mt-8">
        @include('templates.partials.bio')
        <div class="flex gap-3 justify-center flex-wrap">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fas fa-phone text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fab fa-whatsapp text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fas fa-envelope text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fas fa-globe text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fas fa-map-location-dot text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all"><i class="fas fa-credit-card text-primary text-lg" style="color:var(--primary)"></i></button>@endif
        </div>
        <div class="rounded-2xl p-4 space-y-3" style="background-color:color-mix(in srgb, var(--primary) 5%, white)">
            @if($card->phone)<button onclick="openModal('call')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color:color-mix(in srgb, var(--primary) 15%, white)"><i class="fas fa-phone text-primary" style="color:var(--primary)"></i></div><span class="font-semibold text-gray-800">{{ $card->phone }}</span></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color:color-mix(in srgb, var(--primary) 15%, white)"><i class="fab fa-whatsapp text-primary" style="color:var(--primary)"></i></div><span class="font-semibold text-gray-800">{{ $card->whatsapp }}</span></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color:color-mix(in srgb, var(--primary) 15%, white)"><i class="fas fa-envelope text-primary" style="color:var(--primary)"></i></div><span class="font-semibold text-gray-800">{{ $card->email }}</span></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color:color-mix(in srgb, var(--primary) 15%, white)"><i class="fas fa-globe text-primary" style="color:var(--primary)"></i></div><span class="font-semibold text-gray-800">{{ parse_url($card->website, PHP_URL_HOST) }}</span></button>@endif
        </div>
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-10 h-10 rounded-full flex items-center justify-center hover:opacity-90" style="background-color:color-mix(in srgb, var(--primary) 15%, white)"><i class="{{ $link->platform_icon }}" style="color:var(--primary)"></i></a>@endforeach</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold" style="background-color:var(--primary);color:white"><i class="fas fa-user-plus"></i>Save</a>
            <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold" style="background-color:color-mix(in srgb, var(--primary) 10%, white)"><i class="fas fa-share-nodes" style="color:var(--primary)"></i>Share</button>
        </div>
        <div class="flex gap-3">
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold" style="background-color:color-mix(in srgb, var(--primary) 10%, white)"><i class="fas fa-qrcode" style="color:var(--primary)"></i>QR Code</button>
            <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white"><i class="fas fa-envelope"></i>Get In Touch</button>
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
