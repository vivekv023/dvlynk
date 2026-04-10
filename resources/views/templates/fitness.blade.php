<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#dc2626';
        $secondaryColor = $card->theme['secondary_color'] ?? '#b91c1c';
        $backgroundColor = $card->theme['background_color'] ?? '#111827';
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
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@300;400;500;700&display=swap" rel="stylesheet">
    @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Roboto','sans-serif'],display:['Bebas Neue','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Roboto', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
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
            <div class="absolute inset-0 bg-gray-900/70"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-primary-500/20 via-transparent to-primary-500/20 @if($card->video_background_url) hidden @endif" style="--primary-500: {{ $primaryColor }}"></div>
        <div class="absolute top-0 right-0 w-40 h-40 rounded-full blur-3xl @if($card->video_background_url) hidden @endif" style="background-color:color-mix(in srgb, var(--primary) 20%, transparent)"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 rounded-full blur-3xl @if($card->video_background_url) hidden @endif" style="background-color:color-mix(in srgb, var(--primary) 20%, transparent)"></div>
        <div class="relative px-6 pt-12 pb-10">
            <div class="flex items-center justify-between mb-4">
                <div class="text-primary font-display text-4xl tracking-wider" style="color:var(--primary)">FIT</div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color:var(--primary)"><i class="fas fa-dumbbell text-white text-xl"></i></div>
            </div>
            <div class="text-center">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-28 h-28 rounded-2xl mx-auto mb-4 border-2 shadow-lg object-cover" style="border-color:var(--primary);box-shadow:0 0 30px -5px color-mix(in srgb, var(--primary) 50%, transparent)">
                <h1 class="text-2xl font-bold text-white font-display text-3xl tracking-wider">{{ $card->full_name }}</h1>
                @if($card->designation)<p class="text-primary text-sm mt-1" style="color:var(--primary)">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-gray-400 text-xs mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>
    </div>
    <div class="px-5 py-6 space-y-4">
        @include('templates.partials.bio')
        <div class="grid grid-cols-3 gap-3">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background-color:var(--primary);color:white"><i class="fas fa-phone"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-green-500 text-white rounded-xl font-bold uppercase tracking-wider hover:bg-green-600"><i class="fab fa-whatsapp"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background-color:#374151;color:var(--primary)"><i class="fas fa-envelope"></i></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background-color:#374151;color:var(--primary)"><i class="fas fa-globe"></i></button>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background-color:#374151;color:var(--primary)"><i class="fas fa-map-location-dot"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white"><i class="fas fa-credit-card"></i></button>@endif
        </div>
        <div class="rounded-xl p-4 space-y-3 border" style="background-color:#1f2937;border-color:#374151">
            @if($card->email)<button onclick="openModal('email')" class="w-full flex items-center gap-3 p-2 hover:bg-gray-700 rounded-lg"><i class="fas fa-envelope text-primary w-5" style="color:var(--primary)"></i><span class="text-gray-300">{{ $card->email }}</span></button>@endif
            @if($card->website)<button onclick="window.open('{{ $card->website }}', '_blank')" class="w-full flex items-center gap-3 p-2 hover:bg-gray-700 rounded-lg"><i class="fas fa-globe text-primary w-5" style="color:var(--primary)"></i><span class="text-gray-300">{{ parse_url($card->website, PHP_URL_HOST) }}</span></button>@endif
        </div>
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-10 h-10 rounded-lg flex items-center justify-center border transition-all hover:opacity-90" style="background-color:#1f2937;border-color:#374151"><i class="{{ $link->platform_icon }} text-gray-300"></i></a>@endforeach</div>@endif
        @if($card->calendly_url)<a href="{{ $card->calendly_url }}" target="_blank" class="btn-tap flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider" style="background-color:var(--primary);color:white"><i class="fas fa-calendar"></i>Book Session</a>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider hover:opacity-90" style="background-color:var(--primary);color:white"><i class="fas fa-save"></i>Save</a>
            <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider" style="background-color:#374151;color:white"><i class="fas fa-share"></i>Share</button>
        </div>
        <div class="flex gap-3">
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-bold uppercase tracking-wider" style="background-color:color-mix(in srgb, var(--primary) 20%, transparent);color:var(--primary)"><i class="fas fa-qrcode"></i>QR</button>
            <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-green-500 text-white rounded-xl font-bold uppercase tracking-wider"><i class="fas fa-envelope"></i>Contact</button>
        </div>
        @include('templates.partials.services')
        @include('templates.partials.products')
        @include('templates.partials.modals')
    </div>
</div>
@include('templates.partials.scripts')
</body>
</html>
