<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $primaryColor = $card->theme['primary_color'] ?? '#1e4fad';
        $secondaryColor = $card->theme['secondary_color'] ?? '#007ab5';
        $backgroundColor = $card->theme['background_color'] ?? '#f8f9fa';
        $textColor = $card->theme['text_color'] ?? '#1a1a2e';
    @endphp
    @if($features['hasSeoOptimization'] && $card->seo_title)
    <title>{{ $card->seo_title }}</title>
    <meta name="description" content="{{ $card->seo_description ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    @else
    <title>{{ $card->full_name . ' - Digital VCard' }}</title>
    <meta name="description" content="{{ $card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name }}">
    @endif
    <meta name="theme-color" content="{{ $primaryColor }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <meta property="og:url" content="{{ route('card.show', $card->slug) }}">
    @if($card->custom_font_family)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($card->custom_font_family) }}:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @if($features['hasFacebookPixel'] && $card->facebook_pixel_id)
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init','{{ $card->facebook_pixel_id }}');
        fbq('track','PageView');
    </script>
    @endif
    
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --background: {{ $backgroundColor }};
            --text: {{ $textColor }};
            --text-light: #6c757d;
        }
        
        body {
            font-family: {{ $card->custom_font_family ? "'" . $card->custom_font_family . "'" : "'Montserrat', sans-serif" }};
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: var(--background);
        }
        
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23{{ str_replace('#', '', $primaryColor) }}' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            z-index: 0;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        .header-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .header-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .header-btn svg {
            width: 24px;
            height: 24px;
            color: var(--primary);
        }
        
        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        .logo-container {
            margin-bottom: 20px;
        }
        
        .logo {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid white;
            box-shadow: 0 10px 40px color-mix(in srgb, var(--primary) 30%, transparent);
            animation: heartbeat 2s infinite;
            background: #e2e8f0;
        }
        
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .business-name {
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
            text-align: center;
        }
        
        .designation {
            font-size: 16px;
            font-weight: 500;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .divider {
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            margin-bottom: 15px;
        }
        
        .company-desc {
            font-size: 14px;
            color: var(--text-light);
            text-align: center;
            max-width: 80%;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .contact-grid {
            width: 100%;
            max-width: 350px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .contact-item:hover {
            transform: translateX(10px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        
        .contact-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .contact-icon svg {
            width: 22px;
            height: 22px;
            color: white;
        }
        
        .contact-info {
            flex: 1;
        }
        
        .contact-label {
            font-size: 11px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .contact-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .social-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .social-icon:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .footer-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            width: 100%;
            max-width: 350px;
        }
        
        .action-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .call-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        
        .call-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
        }
        
        .whatsapp-btn {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
        }
        
        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.4);
        }
        
        .payment-btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .payment-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px color-mix(in srgb, var(--primary) 40%, transparent);
        }
        
        .action-btn svg {
            width: 20px;
            height: 20px;
        }
        
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 24px;
            max-width: 400px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalSlideUp 0.3s ease;
        }
        
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f3f4f6;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: #e5e7eb;
        }
        
        .payment-option {
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: var(--primary);
        }
        
        .payment-option-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .payment-title {
            font-weight: 600;
            color: var(--text);
        }
        
        .payment-amount {
            font-weight: 700;
            color: var(--primary);
        }
        
        .payment-desc {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 12px;
        }
        
        .payment-btn-small {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            color: white;
        }
        
        .btn-upi {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .btn-upi:hover {
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        
        .btn-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        
        .btn-card:hover {
            box-shadow: 0 6px 20px color-mix(in srgb, var(--primary) 40%, transparent);
        }
        
        .upi-details {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            display: none;
        }
        
        .upi-details.show {
            display: block;
        }
        
        .upi-id-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f9fafb;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        
        .upi-id-text {
            flex: 1;
            font-family: monospace;
            font-weight: 600;
            color: var(--text);
        }
        
        .copy-btn {
            padding: 8px 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .copy-btn:hover {
            opacity: 0.9;
        }
        
        .qr-container {
            text-align: center;
            padding: 16px;
            background: white;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        
        .qr-container img {
            width: 180px;
            height: 180px;
            border-radius: 8px;
        }
        
        .download-qr-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #f3f4f6;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .download-qr-btn:hover {
            background: #e5e7eb;
        }
        
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #1f2937;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: toastSlideUp 0.3s ease;
        }
        
        @keyframes toastSlideUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 480px) {
            .business-name {
                font-size: 24px;
            }
            
            .logo {
                width: 120px;
                height: 120px;
            }
            
            .footer-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern @if($card->video_background_url) hidden @endif"></div>
    
    @if($card->video_background_url)
        <div class="fixed inset-0 z-0">
            @if(str_contains($card->video_background_url, 'youtube.com') || str_contains($card->video_background_url, 'youtu.be'))
                @php
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $card->video_background_url, $matches);
                    $youtubeId = $matches[1] ?? null;
                @endphp
                @if($youtubeId)
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0&playsinline=1" class="w-full h-full object-cover" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                @endif
            @else
                <video class="w-full h-full object-cover" autoplay muted loop playsinline controls id="bgVideo">
                    <source src="{{ $card->video_background_url }}" type="video/mp4">
                </video>
            @endif
            <div class="absolute inset-0 bg-black/50"></div>
        </div>
    @endif
    
    <div class="header">
        <a href="{{ route('card.vcard', $card->slug) }}" class="header-btn" title="Download vCard">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
        </a>
    </div>
    
    <div class="main-content">
        <div class="logo-container">
            <div class="logo">
                @if($card->profile_photo)
                    <img src="{{ asset('storage/' . $card->profile_photo) }}" alt="{{ $card->first_name }}">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($card->first_name) }}&background={{ str_replace('#', '', $primaryColor) }}&color=fff&size=200" alt="{{ $card->first_name }}">
                @endif
            </div>
        </div>
        
        <h1 class="business-name">{{ $card->first_name }} {{ $card->last_name }}</h1>
        
        @if($card->designation || $card->company_name)
            <p class="designation">
                {{ $card->designation }}
                @if($card->designation && $card->company_name) - @endif
                {{ $card->company_name }}
            </p>
        @endif
        
        <div class="divider"></div>
        
        @if($card->bio)
            <p class="company-desc">{{ $card->bio }}</p>
        @elseif($card->description)
            <p class="company-desc">{{ $card->description }}</p>
        @endif
        
        <div class="contact-grid">
            @if($card->phone)
                <a href="tel:{{ $card->phone }}" class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div class="contact-info">
                        <div class="contact-label">Phone</div>
                        <div class="contact-value">{{ $card->phone }}</div>
                    </div>
                </a>
            @endif
            
            @if($card->email)
                <a href="mailto:{{ $card->email }}" class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="contact-info">
                        <div class="contact-label">Email</div>
                        <div class="contact-value">{{ $card->email }}</div>
                    </div>
                </a>
            @endif
            
            @if($card->website)
                <a href="{{ $card->website }}" target="_blank" class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                    </div>
                    <div class="contact-info">
                        <div class="contact-label">Website</div>
                        <div class="contact-value">{{ str_replace(['https://', 'http://'], '', $card->website) }}</div>
                    </div>
                </a>
            @endif
        </div>
        
        @if($card->socialLinks->count() > 0)
            <div class="social-icons">
                @foreach($card->socialLinks as $social)
                    <a href="{{ $social->url }}" target="_blank" class="social-icon">
                        <i class="{{ $social->platform_icon }}" style="font-size:20px;color:var(--primary)"></i>
                    </a>
                @endforeach
            </div>
        @endif
        
        <div class="footer-actions">
            @if($card->phone)
                <a href="tel:{{ $card->phone }}" class="action-btn call-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Call Now
                </a>
            @endif
            
            @if($card->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}?text=Hello" target="_blank" class="action-btn whatsapp-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    WhatsApp
                </a>
            @endif
            
            @if($card->paymentLinks->where('is_active', true)->count() > 0)
                <button onclick="openPaymentModal()" class="action-btn payment-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    Pay
                </button>
            @endif
        </div>
    </div>
    
    @if($card->paymentLinks->where('is_active', true)->count() > 0)
    <!-- Payment Modal -->
    <div id="paymentModal" class="modal-overlay">
        <div class="modal-content" style="position: relative;">
            <button onclick="closePaymentModal()" class="modal-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h3 style="font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 4px;">Payment Options</h3>
                <p style="font-size: 14px; color: var(--text-light);">Select your preferred payment method</p>
            </div>
            
            @foreach($card->paymentLinks->where('is_active', true) as $index => $paymentLink)
            <div class="payment-option">
                <div class="payment-option-header">
                    <div>
                        <span class="payment-title">{{ $paymentLink->title }}</span>
                        <span class="payment-amount">{{ $paymentLink->currency }} {{ number_format($paymentLink->amount, 2) }}</span>
                    </div>
                </div>
                @if($paymentLink->description)
                <p class="payment-desc">{{ $paymentLink->description }}</p>
                @endif
                
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                    <button onclick="toggleUpiDetails({{ $index }})" class="payment-btn-small btn-upi">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        UPI QR Code
                    </button>
                    @endif
                    
                    @if($paymentLink->stripe_link || $paymentLink->razorpay_link)
                    <a href="{{ $paymentLink->stripe_link ?: $paymentLink->razorpay_link }}" target="_blank" class="payment-btn-small btn-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Pay Now
                    </a>
                    @endif
                </div>
                
                @if($paymentLink->payment_type === 'upi' && $paymentLink->upi_id)
                <div id="upiDetails{{ $index }}" class="upi-details">
                    <div class="qr-container" style="position: relative;">
                        <div id="qrLoader{{ $index }}" class="absolute inset-0 flex items-center justify-center z-10" style="background: white; border-radius: 12px;">
                            <div class="relative w-12 h-12">
                                <div style="position: absolute; inset: 0; border: 4px solid #e5e7eb; border-radius: 50%;"></div>
                                <div style="position: absolute; inset: 0; border: 4px solid var(--primary); border-radius: 50%; border-top-color: transparent; animation: spin 1s linear infinite;"></div>
                            </div>
                        </div>
                        <img id="qrCode{{ $index }}" src="" alt="Payment QR Code" style="display: none;">
                        <p id="qrHint{{ $index }}" style="font-size: 14px; color: var(--text-light); margin: 0;">Tap "Show QR" to load</p>
                    </div>
                    <button onclick="showQrCode({{ $index }}, '{{ $paymentLink->upi_id }}', {{ $paymentLink->amount }}, '{{ $paymentLink->currency }}', '{{ $paymentLink->title }}')" class="download-qr-btn" style="margin-bottom: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Show QR Code
                    </button>
                    <div class="upi-id-box">
                        <span class="upi-id-text">{{ $paymentLink->upi_id }}</span>
                        <button onclick="copyUpiId('{{ $paymentLink->upi_id }}')" class="copy-btn">Copy</button>
                    </div>
                    <button onclick="downloadQr({{ $index }}, '{{ $paymentLink->title }}')" class="download-qr-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download QR Code
                    </button>
                </div>
                @endif
            </div>
            @endforeach
            
            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #e5e7eb; text-align: center;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 12px; color: var(--text-light);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Secure payment via trusted gateways
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closePaymentModal() {
            document.getElementById('paymentModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        
        function toggleUpiDetails(index) {
            var details = document.getElementById('upiDetails' + index);
            details.classList.toggle('show');
        }
        
        function showQrCode(index, upiId, amount, currency, title) {
            var qrImg = document.getElementById('qrCode' + index);
            var qrHint = document.getElementById('qrHint' + index);
            var loader = document.getElementById('qrLoader' + index);
            
            qrImg.onload = function() {
                qrImg.style.display = 'block';
                qrHint.style.display = 'none';
                if (loader) loader.style.display = 'none';
            };
            
            qrImg.onerror = function() {
                qrHint.textContent = 'Failed to load';
                if (loader) loader.style.display = 'none';
            };
            
            qrImg.src = '/qr/upi?upi_id=' + encodeURIComponent(upiId) + '&amount=' + amount + '&currency=' + encodeURIComponent(currency) + '&name=' + encodeURIComponent(title) + '&t=' + Date.now();
        }
        
        function copyUpiId(upiId) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(upiId).then(function() {
                    showToast('UPI ID copied!');
                }).catch(function() {
                    fallbackCopy(upiId);
                });
            } else {
                fallbackCopy(upiId);
            }
        }
        
        function fallbackCopy(text) {
            var textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-9999px';
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                showToast('UPI ID copied!');
            } catch (err) {
                showToast('Failed to copy');
            }
            document.body.removeChild(textArea);
        }
        
        function downloadQr(index, title) {
            var qrImg = document.getElementById('qrCode' + index);
            
            if (!qrImg.src || qrImg.src === '') {
                qrImg.src = '/qr/upi?upi_id=' + encodeURIComponent(upiId) + '&amount=' + amount + '&currency=' + encodeURIComponent(currency) + '&name=' + encodeURIComponent(title) + '&t=' + Date.now();
                showToast('Generating QR...');
                setTimeout(function() {
                    downloadQr(index, title);
                }, 2000);
                return;
            }
            
            var canvas = document.createElement('canvas');
            canvas.width = qrImg.naturalWidth || 250;
            canvas.height = qrImg.naturalHeight || 250;
            var ctx = canvas.getContext('2d');
            ctx.drawImage(qrImg, 0, 0);
            
            try {
                canvas.toBlob(function(blob) {
                    if (blob && blob.size > 500) {
                        var url = URL.createObjectURL(blob);
                        var link = document.createElement('a');
                        link.href = url;
                        link.download = 'payment-qr.png';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        URL.revokeObjectURL(url);
                        showToast('QR Code downloaded!');
                    } else {
                        showToast('Please wait...');
                    }
                }, 'image/png');
            } catch(e) {
                showToast('Download not supported');
            }
        }
        
        function showToast(message) {
            var existing = document.querySelector('.toast');
            if (existing) existing.remove();
            
            var toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>' + message;
            document.body.appendChild(toast);
            setTimeout(function() {
                toast.style.opacity = '0';
                setTimeout(function() { toast.remove(); }, 300);
            }, 2500);
        }
        
        if (document.getElementById('paymentModal')) {
            document.getElementById('paymentModal').addEventListener('click', function(e) {
                if (e.target === this) closePaymentModal();
            });
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePaymentModal();
        });
    </script>
    @endif
</body>
</html>
