<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#1e3a8a';
        $secondaryColor = $card->theme['secondary_color'] ?? '#1e40af';
        $backgroundColor = $card->theme['background_color'] ?? '#ffffff';
        $textColor = $card->theme['text_color'] ?? '#1f2937';
    @endphp
    @if($features['hasSeoOptimization'] && $card->seo_title)
    <title>{{ $card->seo_title }}</title>
    <meta name="description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    <meta name="keywords" content="{{ $card->seo_keywords ?? 'digital card, visiting card, professional' }}">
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
    <meta name="author" content="{{ $card->full_name }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    @if($card->custom_font_family)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Source+Sans+3:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{fontFamily:{serif:['Playfair Display','serif'],sans:['Source Sans 3','sans-serif']}}}}</script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body{font-family:{{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Source Sans 3', sans-serif" }};-webkit-tap-highlight-color:transparent;background-color:var(--background);color:var(--text)}.btn-tap{-webkit-tap-highlight-color:transparent}
        .video-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0}
        .video-overlay{position:absolute;inset:0;background:linear-gradient(to bottom,color-mix(in srgb, var(--primary) 70%, black),color-mix(in srgb, var(--secondary) 85%, black));z-index:1}
        .gradient-header{background:linear-gradient(to bottom,var(--primary),var(--secondary))}
        .text-primary{color:var(--primary)}
        .bg-primary{background-color:var(--primary)}
        .border-primary{border-color:var(--primary)}
    </style>
</head>
<body class="min-h-screen">
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-2xl">
    <div class="gradient-header px-6 pt-10 pb-12 relative overflow-hidden">
        @if($card->video_background_url)
            @if(str_contains($card->video_background_url, 'youtube.com') || str_contains($card->video_background_url, 'youtu.be'))
                @php
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $card->video_background_url, $matches);
                    $youtubeId = $matches[1] ?? null;
                @endphp
                @if($youtubeId)
                <div class="absolute inset-0">
                    <iframe 
                        src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0&playsinline=1" 
                        class="w-full h-full object-cover"
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                @endif
            @else
                <video 
                    class="absolute inset-0 w-full h-full object-cover"
                    autoplay 
                    muted 
                    loop 
                    playsinline>
                    <source src="{{ $card->video_background_url }}" type="video/mp4">
                </video>
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-transparent to-black/50"></div>
        @else
            <div class="absolute inset-0 opacity-10"><div class="absolute top-4 left-4 w-20 h-20 border border-white/30 rounded-full"></div><div class="absolute top-16 right-8 w-12 h-12 border border-white/20 rounded-full"></div><div class="absolute bottom-8 left-12 w-16 h-16 border border-white/20 rounded-full"></div></div>
        @endif
        <div class="relative text-center z-10">
            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white/30 shadow-xl object-cover">
            <h1 class="text-2xl font-bold text-white font-serif">{{ $card->full_name }}</h1>
            @if($card->designation)<p class="text-white/80 text-sm mt-1">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
    </div>
    <div class="px-5 py-6 space-y-4">
        @include('templates.partials.bio')
        <div class="grid grid-cols-3 gap-3">
            @if($card->phone)<button onclick="openModal('call')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-xl"><i class="fas fa-phone"></i></button>@endif
            @if($card->whatsapp)<button onclick="openModal('whatsapp')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-green-500 text-white rounded-xl"><i class="fab fa-whatsapp"></i></button>@endif
            @if($card->email)<button onclick="openModal('email')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-blue-100 text-blue-800 rounded-xl"><i class="fas fa-envelope"></i></button>@endif
            @if($card->website)<a href="{{ $card->website }}" target="_blank" class="btn-tap flex items-center justify-center gap-2 py-3 bg-blue-100 text-blue-800 rounded-xl"><i class="fas fa-globe"></i></a>@endif
            @if($card->address)<button onclick="openModal('map')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-red-100 text-red-600 rounded-xl"><i class="fas fa-map-location-dot"></i></button>@endif
            @if($card->paymentLinks->where('is_active', true)->count() > 0)<button onclick="openModal('payment')" class="btn-tap flex items-center justify-center gap-2 py-3 bg-violet-100 text-violet-700 rounded-xl"><i class="fas fa-credit-card"></i></button>@endif
        </div>
        @if($card->socialLinks->count() > 0)<div class="flex flex-wrap gap-2 justify-center py-2">@foreach($card->socialLinks as $link)<a href="{{ $link->url }}" target="_blank" class="btn-tap w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center hover:bg-blue-100"><i class="{{ $link->platform_icon }} text-gray-600"></i></a>@endforeach</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('card.vcard', $card->slug) }}" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-xl font-medium"><i class="fas fa-save"></i>Save Contact</a>
            <button onclick="openModal('qr')" class="btn-tap flex-1 flex items-center justify-center gap-2 py-3 bg-blue-100 text-blue-800 rounded-xl font-medium"><i class="fas fa-qrcode"></i>QR Code</button>
        </div>
        <button onclick="openModal('contact')" class="w-full flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-primary to-secondary text-white rounded-xl font-medium"><i class="fas fa-envelope"></i>Get In Touch</button>
        @if($card->calendly_url)<a href="{{ $card->calendly_url }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-3 bg-teal-500 text-white rounded-xl font-medium"><i class="fas fa-calendar-check"></i>Book Appointment</a>@endif
        @include('templates.partials.services')
        @include('templates.partials.products')
        @include('templates.partials.portfolios')
        @include('templates.partials.modals')
    </div>
</div>
@include('templates.partials.scripts')
@include('templates.partials.analytics-scripts')
</body>
</html>
