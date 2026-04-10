<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#7c3aed';
        $secondaryColor = $card->theme['secondary_color'] ?? '#db2777';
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
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Space Grotesk','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Space Grotesk', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
        .gradient-header{background:linear-gradient(135deg,var(--primary),var(--secondary))}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
<div class="max-w-md mx-auto min-h-screen bg-white">
    <div class="gradient-header px-6 pt-10 pb-16 relative overflow-hidden">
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
            <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/20 to-black/50"></div>
        @else
            <div class="absolute top-0 left-0 w-full h-full"><div class="absolute top-4 left-4 w-20 h-20 bg-white/10 rounded-full blur-xl"></div><div class="absolute bottom-4 right-4 w-32 h-32 bg-white/10 rounded-full blur-xl"></div></div>
        @endif
        <div class="relative text-center">
            <div class="inline-block p-1 bg-white/20 rounded-2xl mb-4">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-2xl object-cover">
            </div>
            <h1 class="text-2xl font-bold text-white">{{ $card->full_name }}</h1>
            @if($card->designation)<p class="text-white/80 text-sm">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
    </div>
    <div class="px-5 -mt-10 relative z-10">
        <div class="flex gap-3 justify-center flex-wrap">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fas fa-phone text-green-500 text-lg"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fab fa-whatsapp text-green-500 text-lg"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fas fa-envelope text-primary text-lg" style="color:var(--primary)"></i></button>@endif
            @if($card->website)<a href="{{ $card->website }}" target="_blank" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fas fa-globe text-purple-500 text-lg"></i></a>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fas fa-map-location-dot text-red-500 text-lg"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex items-center justify-center w-14 h-14 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1"><i class="fas fa-credit-card text-violet-600 text-lg"></i></button>@endif
        </div>
    </div>
    <div class="px-5 py-6 space-y-4">
        @include('templates.partials.bio')
        @if($card->phone || $card->email)<div class="rounded-2xl p-4 space-y-2" style="background-color:color-mix(in srgb, var(--primary) 5%, white)">
            @if($card->phone)<button onclick="openModal('call')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><i class="fas fa-phone text-green-500 w-5"></i><span class="font-medium">{{ $card->phone }}</span></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="w-full flex items-center gap-3 p-2 bg-white rounded-xl"><i class="fas fa-envelope text-primary w-5" style="color:var(--primary)"></i><span class="font-medium">{{ $card->email }}</span></button>@endif
        </div>@endif
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-11 h-11 rounded-xl flex items-center justify-center hover:opacity-90" style="background-color:color-mix(in srgb, var(--primary) 10%, white)"><i class="{{ $link->platform_icon }}" style="color:var(--primary)"></i></a>@endforeach</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-semibold hover:opacity-90" style="background-color:var(--primary);color:white"><i class="fas fa-user-plus"></i>Save</a>
            <button onclick="openModal('share')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-semibold" style="background-color:#111827;color:white"><i class="fas fa-share-nodes"></i>Share</button>
        </div>
        <div class="flex gap-3">
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-semibold" style="background-color:color-mix(in srgb, var(--primary) 10%, white)"><i class="fas fa-qrcode" style="color:var(--primary)"></i>QR Code</button>
            <button onclick="openModal('contact')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 rounded-xl font-semibold hover:opacity-90" style="background:linear-gradient(135deg,var(--secondary),var(--primary));color:white"><i class="fas fa-envelope"></i>Get In Touch</button>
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
