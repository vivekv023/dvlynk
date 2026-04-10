<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#0ea5e9';
        $secondaryColor = $card->theme['secondary_color'] ?? '#10b981';
        $backgroundColor = $card->theme['background_color'] ?? '#020617';
        $textColor = $card->theme['text_color'] ?? '#ffffff';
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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    <script>tailwind.config={theme:{extend:{fontFamily:{mono:['JetBrains Mono','monospace'],sans:['Inter','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Inter', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
        .gradient-primary{background:linear-gradient(135deg,var(--primary),var(--secondary))}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
<div class="max-w-md mx-auto min-h-screen">
    <div class="relative overflow-hidden">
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
            <div class="absolute inset-0 bg-slate-900/70"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 via-transparent to-secondary-500/10 @if($card->video_background_url) hidden @endif" style="--primary-500: {{ $primaryColor }}; --secondary-500: {{ $secondaryColor }}"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-32 bg-gradient-to-b from-primary-500/20 to-transparent @if($card->video_background_url) hidden @endif" style="--primary-500: {{ $primaryColor }}"></div>
        <div class="relative px-6 pt-10 pb-8 text-center">
            <div class="inline-block p-1 gradient-primary rounded-2xl mb-4">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-2xl object-cover">
            </div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-800 rounded-full mb-3">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-xs text-slate-400 font-mono">Available for work</span>
            </div>
            <h1 class="text-2xl font-bold text-white">{{ $card->full_name }}</h1>
            @if($card->designation)<p class="text-primary text-sm mt-1 font-mono" style="color:var(--primary)">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-slate-500 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
    </div>
    <div class="px-5 py-6 space-y-4">
        @include('templates.partials.bio')
        <div class="grid grid-cols-3 gap-3">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-xl font-medium hover:opacity-90"><i class="fas fa-phone"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-emerald-500 text-white rounded-xl font-medium hover:bg-emerald-600"><i class="fab fa-whatsapp"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-slate-800 text-primary rounded-xl font-medium border" style="border-color:color-mix(in srgb, var(--primary) 30%, transparent)"><i class="fas fa-envelope"></i></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-slate-800 text-purple-400 rounded-xl font-medium border border-purple-500/30"><i class="fas fa-globe"></i></button>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-slate-800 text-orange-400 rounded-xl font-medium border border-orange-500/30"><i class="fas fa-map-location-dot"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-slate-800 text-violet-400 rounded-xl font-medium border border-violet-500/30"><i class="fas fa-credit-card"></i></button>@endif
        </div>
        <div class="bg-slate-800/50 rounded-xl p-4 space-y-2 border border-slate-700">
            @if($card->email)<button onclick="openModal('email')" class="w-full flex items-center gap-3 p-2 hover:bg-slate-800 rounded-lg"><div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color:color-mix(in srgb, var(--primary) 20%, transparent)"><i class="fas fa-envelope text-primary text-sm" style="color:var(--primary)"></i></div><div><p class="text-xs text-slate-400">Email</p><p class="font-medium text-white text-sm">{{ $card->email }}</p></div></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="w-full flex items-center gap-3 p-2 hover:bg-slate-800 rounded-lg"><div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center"><i class="fas fa-globe text-purple-400 text-sm"></i></div><div><p class="text-xs text-slate-400">Website</p><p class="font-medium text-white text-sm">{{ parse_url($card->website, PHP_URL_HOST) }}</p></div></button>@endif
        </div>
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-slate-700 border border-slate-700"><i class="{{ $link->platform_icon }} text-slate-300"></i></a>@endforeach</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-xl font-semibold hover:opacity-90"><i class="fas fa-download"></i>Save vCard</a>
            <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-slate-800 text-white rounded-xl font-semibold border border-slate-700 hover:bg-slate-700"><i class="fas fa-share-nodes"></i>Share</button>
        </div>
        <div class="flex gap-3">
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-medium border" style="background-color:color-mix(in srgb, var(--primary) 20%, transparent);color:var(--primary);border-color:color-mix(in srgb, var(--primary) 30%, transparent)"><i class="fas fa-qrcode"></i>QR Code</button>
            <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-emerald-500 text-white rounded-xl font-medium"><i class="fas fa-envelope"></i>Get In Touch</button>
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
