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
    <title>{{ $card->full_name . ' - Digital VCard' }}</title>
    <meta name="description" content="{{ $card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name }}">
    <meta property="og:title" content="{{ $card->full_name }}">
    <meta property="og:description" content="{{ $card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name }}">
    @endif
    <meta name="theme-color" content="{{ $primaryColor }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <meta property="og:url" content="{{ route('card.show', $card->slug) }}">
    <link rel="manifest" href="{{ route('pwa.manifest.card', $card->slug) }}">
    @if($card->custom_font_family)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if(!$card->custom_font_family)
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = { 
            theme: { 
                extend: { 
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }, 
                    colors: { 
                        primary: { 
                            50: '{{ $primaryColor }}20', 500: '{{ $primaryColor }}', 600: '{{ $primaryColor }}', 700: '{{ $primaryColor }}' 
                        } 
                    } 
                } 
            } 
        }
    </script>
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
        }
        body { font-family: {{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Plus Jakarta Sans', sans-serif" }}; -webkit-tap-highlight-color: transparent; background-color: var(--background); color: var(--text); }
        .btn-tap { -webkit-tap-highlight-color: transparent; transition: all 0.3s ease; }
        .btn-tap:active { transform: scale(0.95); }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .float-animation { animation: float 4s ease-in-out infinite; @if(($card->animation_type ?? 'fadeIn') === 'bounce') animation: bounce 0.5s ease-in-out infinite; @elseif(($card->animation_type ?? 'fadeIn') === 'pulse') animation: pulse 2s ease-in-out infinite; @endif }
        @keyframes shine { 0% { transform: translateX(-100%) rotate(45deg); } 100% { transform: translateX(200%) rotate(45deg); } }
        .animate-shine { animation: shine 3s infinite; }
        @keyframes pulse-subtle { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .animate-pulse-subtle { animation: pulse-subtle 2s ease-in-out infinite; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.9) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .modal-animate { animation: modalIn 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .action-btn { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .action-btn:hover { transform: translateY(-3px); }
        .action-btn:active { transform: translateY(-1px) scale(0.98); }
        input:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent); }
        .gradient-header { background: linear-gradient(135deg, var(--primary), var(--secondary), color-mix(in srgb, var(--secondary) 70%, var(--primary))); }
        .gradient-overlay { background: linear-gradient(135deg, color-mix(in srgb, var(--primary) 60%, transparent), color-mix(in srgb, var(--secondary) 60%, transparent), color-mix(in srgb, var(--secondary) 60%, var(--primary))); }
        .gradient-photo { background: linear-gradient(135deg, color-mix(in srgb, var(--secondary) 70%, var(--primary)), var(--secondary), var(--primary)); }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
        .btn-primary:hover { box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--primary) 40%, transparent); }
        .text-primary { color: var(--primary); }
        .bg-primary { background-color: var(--primary); }
        .border-primary { border-color: var(--primary); }
    </style>
</head>
<body class="min-h-screen">
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-2xl">
        <!-- Header with Gradient -->
        <div class="gradient-header px-6 pt-10 pb-20 relative overflow-hidden">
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
                <div class="absolute inset-0 gradient-overlay"></div>
            @endif
            <div class="absolute top-0 left-0 w-40 h-40 bg-white/10 rounded-full -translate-x-20 -translate-y-20 @if($card->video_background_url) hidden @endif"></div>
            <div class="absolute bottom-0 right-0 w-32 h-32 bg-white/10 rounded-full translate-x-16 translate-y-16 @if($card->video_background_url) hidden @endif"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-white/5 rounded-full @if($card->video_background_url) hidden @endif"></div>
            
            <!-- Share Button -->
            <button onclick="openModal('share')" class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all z-10">
                <i class="fas fa-share-nodes"></i>
            </button>
            
            <div class="relative text-center">
                <div class="inline-block mb-4 {{ $card->animation_enabled ? 'float-animation' : '' }}">
                    <div class="p-1 gradient-photo rounded-full">
                        <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-2xl">
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-white mb-1">{{ $card->full_name }}</h1>
                @if($card->designation)<p class="text-white/80 text-sm font-medium">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-white/60 text-sm mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>

        <!-- Quick Action Buttons -->
        <div class="px-6 -mt-14 relative z-10">
            <div class="flex justify-center gap-3 flex-wrap">
                @if($card->phone)
                <button onclick="openModal('call')" class="action-btn w-12 h-12 bg-white rounded-xl shadow-xl flex items-center justify-center text-emerald-500 hover:shadow-2xl">
                    <i class="fas fa-phone text-lg"></i>
                </button>
                @endif
                @if($card->whatsapp)
                <button onclick="openModal('whatsapp')" class="action-btn w-12 h-12 bg-gradient-to-br from-emerald-400 to-green-500 rounded-xl shadow-xl flex items-center justify-center text-white hover:shadow-2xl">
                    <i class="fab fa-whatsapp text-lg"></i>
                </button>
                @endif
                @if($card->email)
                <button onclick="openModal('email')" class="action-btn w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-xl flex items-center justify-center text-white hover:shadow-2xl">
                    <i class="fas fa-envelope text-lg"></i>
                </button>
                @endif
                @if($card->website)
                <button onclick="window.open('{{ $card->website }}', '_blank')" class="action-btn w-12 h-12 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl shadow-xl flex items-center justify-center text-white hover:shadow-2xl">
                    <i class="fas fa-globe text-lg"></i>
                </button>
                @endif
                @if($card->address)
                <button onclick="openModal('map')" class="action-btn w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-xl flex items-center justify-center text-white hover:shadow-2xl">
                    <i class="fas fa-map-location-dot text-lg"></i>
                </button>
                @endif
                @if($card->paymentLinks->where('is_active', true)->count() > 0)
                <button onclick="openModal('payment')" class="action-btn w-12 h-12 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-xl shadow-xl flex items-center justify-center text-white hover:shadow-2xl">
                    <i class="fas fa-credit-card text-lg"></i>
                </button>
                @endif
            </div>
        </div>

        <div class="px-5 py-6 space-y-4">
            @include('templates.partials.bio')
            @include('templates.partials.contact-info')
            @include('templates.partials.social-links')
            @include('templates.partials.action-buttons')
            @include('templates.partials.book-call')
            @include('templates.partials.services')
            @include('templates.partials.products')
            @include('templates.partials.portfolios')
            @include('templates.partials.footer')
        </div>
    </div>
    
    @include('templates.partials.modals')
    @include('templates.partials.scripts')
    @include('templates.partials.analytics-scripts')
</body>
</html>
