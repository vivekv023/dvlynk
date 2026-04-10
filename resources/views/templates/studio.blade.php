@if($card && $card->is_active)
@php
    $themeColor = $card->theme['primary_color'] ?? '#d4af37';
    $secondaryColor = $card->theme['secondary_color'] ?? '#f4e4bc';
    $backgroundColor = $card->theme['background_color'] ?? '#0f0f1a';
    $textColor = '#ffffff';
    $profileImage = $card->profile_photo_url;
    $qrCodeUrl = route('card.qr-image', $card->slug);
    $isDarkBg = true;

    $activeSocial = $card->socialLinks ?? collect();

    $paymentLinks = $card->paymentLinks ?? collect();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $card->full_name }} - Digital Card</title>
    <meta name="theme-color" content="{{ $themeColor }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $card->full_name }}">
    <meta property="og:description" content="{{ $card->bio ?? ($card->designation ? $card->designation . ' at ' . $card->company_name : $card->company_name) }}">
    <meta property="og:image" content="{{ $card->og_image_url }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: {{ $themeColor }};
            --secondary: {{ $secondaryColor }};
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, {{ $backgroundColor }} 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            color: {{ $textColor }};
            overflow-x: hidden;
        }
        .container {
            max-width: 420px;
            margin: 0 auto;
            padding: 20px 15px 40px;
            position: relative;
        }
        .film-border {
            position: relative;
            padding: 20px 0;
        }
        .film-border::before,
        .film-border::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            height: 15px;
            background: repeating-linear-gradient(
                90deg,
                #1a1a2e 0px,
                #1a1a2e 10px,
                transparent 10px,
                transparent 15px
            );
            opacity: 0.5;
        }
        .film-border::before { top: -10px; }
        .film-border::after { bottom: -10px; }

        .header-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.02) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 30px 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .header-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212,175,55,0.1) 0%, transparent 50%);
            animation: shimmer 8s linear infinite;
        }
        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .profile-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }
        .profile-frame {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, #d4af37, #f4e4bc, #d4af37);
            position: relative;
        }
        .profile-frame::before {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 2px dashed rgba(212,175,55,0.3);
            animation: rotate-border 20s linear infinite;
        }
        @keyframes rotate-border {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1a1a2e;
        }
        .qr-mini {
            position: absolute;
            bottom: -5px;
            right: -5px;
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 10px;
            padding: 3px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .qr-mini img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .name-text {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }
        .job-title {
            font-size: 14px;
            color: rgba(212,175,55,0.9);
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        .company-text {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
            position: relative;
            z-index: 1;
        }

        .icons-grid {
            background: linear-gradient(145deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.02) 100%);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .icon-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 5px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            text-decoration: none;
            color: {{ $textColor }};
            transition: all 0.3s ease;
            min-height: 70px;
        }
        .icon-btn:hover {
            background: rgba(212,175,55,0.15);
            border-color: rgba(212,175,55,0.5);
            transform: translateY(-3px);
        }
        .icon-btn i {
            font-size: 22px;
            margin-bottom: 6px;
            color: #d4af37;
        }
        .icon-btn span {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.8;
        }

        .section-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.02) 100%);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 20px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i {
            color: #d4af37;
            font-size: 16px;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(212,175,55,0.5), transparent);
        }

        .services-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .service-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: rgba(255,255,255,0.04);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .service-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #d4af37, #b8941f);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #1a1a2e;
        }
        .service-info h4 {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 2px;
        }
        .service-info p {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .product-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-3px);
            border-color: rgba(212,175,55,0.3);
        }
        .product-img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            background: rgba(255,255,255,0.05);
        }
        .product-info {
            padding: 12px;
        }
        .product-info h4 {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .product-info .price {
            color: #d4af37;
            font-size: 14px;
            font-weight: 600;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .portfolio-item {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            aspect-ratio: 1;
        }
        .portfolio-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .portfolio-item:hover img {
            transform: scale(1.1);
        }
        .portfolio-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            display: flex;
            align-items: flex-end;
            padding: 12px;
        }
        .portfolio-overlay span {
            font-size: 12px;
            font-weight: 500;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-size: 20px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .social-btn:hover {
            transform: translateY(-4px) scale(1.1);
        }
        .social-btn.facebook:hover { background: #1877f2; }
        .social-btn.twitter:hover { background: #1da1f2; }
        .social-btn.instagram:hover { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
        .social-btn.linkedin:hover { background: #0a66c2; }
        .social-btn.youtube:hover { background: #ff0000; }
        .social-btn.whatsapp:hover { background: #25d366; }
        .social-btn.tiktok:hover { background: #000; }
        .social-btn.snapchat:hover { background: #fffc00; color: #000; }
        .social-btn.default:hover { background: rgba(212,175,55,0.3); }

        .payment-section {
            background: linear-gradient(145deg, rgba(212,175,55,0.1) 0%, rgba(255,255,255,0.02) 100%);
            border: 1px solid rgba(212,175,55,0.2);
        }
        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .payment-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 15px 10px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 14px;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
        }
        .payment-btn:hover {
            background: rgba(212,175,55,0.2);
            border-color: rgba(212,175,55,0.5);
            transform: translateY(-2px);
        }
        .payment-btn i {
            font-size: 24px;
            color: #d4af37;
        }
        .payment-btn span {
            font-size: 11px;
            text-align: center;
        }

        .gallery-section {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .gallery-item {
            border-radius: 14px;
            overflow: hidden;
            aspect-ratio: 1;
            position: relative;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bio-text {
            font-size: 14px;
            line-height: 1.7;
            color: rgba(255,255,255,0.8);
        }

        .video-embed {
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 16/9;
            background: rgba(0,0,0,0.3);
        }
        .video-embed iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-content {
            background: linear-gradient(145deg, #1a1a2e, #16213e);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 30px;
            max-width: 350px;
            width: 100%;
            text-align: center;
            position: relative;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .modal-qr {
            background: white;
            padding: 15px;
            border-radius: 16px;
            margin: 20px auto;
            max-width: 200px;
        }
        .modal-qr img {
            width: 100%;
            height: auto;
        }
        .modal-upi-id {
            font-size: 16px;
            font-weight: 600;
            color: #d4af37;
            margin: 15px 0;
            word-break: break-all;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .modal-btn {
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .modal-btn-primary {
            background: linear-gradient(135deg, #d4af37, #b8941f);
            color: #1a1a2e;
        }
        .modal-btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .modal-btn:hover {
            transform: translateY(-2px);
        }
        .modal-note {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            margin-top: 15px;
        }

        .footer-note {
            text-align: center;
            padding: 20px;
            font-size: 11px;
            color: rgba(255,255,255,0.3);
        }
        .footer-note a {
            color: rgba(212,175,55,0.5);
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="film-border">
            <div class="header-card">
                <div class="profile-container">
                    <div class="profile-frame">
                        <img src="{{ $profileImage }}" alt="{{ $card->full_name }}" class="profile-img">
                    </div>
                    <div class="qr-mini">
                        <img src="{{ $qrCodeUrl }}" alt="QR">
                    </div>
                </div>
                <h1 class="name-text">{{ $card->full_name }}</h1>
                @if($card->designation)
                <p class="job-title">{{ $card->designation }}</p>
                @endif
                @if($card->company_name)
                <p class="company-text">{{ $card->company_name }}</p>
                @endif
            </div>

            <div class="icons-grid">
                @if($card->phone)
                <a href="tel:{{ $card->phone }}" class="icon-btn">
                    <i class="fas fa-phone"></i>
                    <span>Call</span>
                </a>
                @endif
                @if($card->email)
                <a href="mailto:{{ $card->email }}" class="icon-btn">
                    <i class="fas fa-envelope"></i>
                    <span>Email</span>
                </a>
                @endif
                @if($card->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $card->whatsapp) }}" target="_blank" class="icon-btn">
                    <i class="fab fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
                @endif
                @if($card->address)
                <a href="https://maps.google.com/?q={{ urlencode($card->address) }}" target="_blank" class="icon-btn">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Location</span>
                </a>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <a href="{{ route('card.vcard', $card->slug) }}" class="modal-btn modal-btn-primary flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Save Contact</span>
                </a>
                <button onclick="shareCard()" class="modal-btn modal-btn-secondary flex items-center justify-center gap-2">
                    <i class="fas fa-share"></i>
                    <span>Share Card</span>
                </button>
            </div>

            @if($card->services && $card->services->count() > 0)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-briefcase"></i> Services</h2>
                <div class="services-list">
                    @foreach($card->services as $service)
                    <div class="service-item">
                        @if($service->icon)
                        <div class="service-icon"><i class="{{ $service->icon }}"></i></div>
                        @endif
                        <div class="service-info">
                            <h4>{{ $service->title }}</h4>
                            @if($service->description)
                            <p>{{ Str::limit($service->description, 60) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($card->products && $card->products->count() > 0)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-shopping-bag"></i> Products</h2>
                <div class="products-grid">
                    @foreach($card->products as $product)
                    <div class="product-card">
                        @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-img">
                        @else
                        <div class="product-img"></div>
                        @endif
                        <div class="product-info">
                            <h4>{{ $product->name }}</h4>
                            @if($product->price)
                            <span class="price">{{ $product->formatted_price }}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($card->portfolios && $card->portfolios->count() > 0)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-images"></i> Portfolio</h2>
                <div class="portfolio-grid">
                    @foreach($card->portfolios as $item)
                    <div class="portfolio-item">
                        @if($item->image_url)
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                        @endif
                        @if($item->title)
                        <div class="portfolio-overlay"><span>{{ $item->title }}</span></div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            

            @if($card->video_url)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-play-circle"></i> Video</h2>
                <div class="video-embed">
                    @php
                        $videoId = null;
                        if (str_contains($card->video_url, 'youtube.com/watch?v=')) {
                            parse_str(parse_url($card->video_url, PHP_URL_QUERY), $params);
                            $videoId = $params['v'] ?? null;
                        } elseif (str_contains($card->video_url, 'youtu.be/')) {
                            $videoId = basename(parse_url($card->video_url, PHP_URL_PATH));
                        }
                    @endphp
                    @if($videoId)
                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
                    @endif
                </div>
            </div>
            @endif

            @if($card->bio)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-user"></i> About</h2>
                <p class="bio-text">{{ $card->bio }}</p>
            </div>
            @endif

            @if($activeSocial && $activeSocial->count() > 0)
            <div class="section-card">
                <h2 class="section-title"><i class="fas fa-share-alt"></i> Connect</h2>
                <div class="social-links">
                    @foreach($activeSocial as $link)
                    <a href="{{ $link->url }}" target="_blank" class="social-btn {{ $link->platform }}"><i class="{{ $link->platform_icon }}"></i></a>
                    @endforeach
                </div>
            </div>
            @endif

            @if($paymentLinks && $paymentLinks->count() > 0)
            <div class="section-card payment-section">
                <h2 class="section-title"><i class="fas fa-credit-card"></i> Payment</h2>
                <div class="payment-grid">
                    @foreach($paymentLinks as $link)
                    @if($link->payment_type === 'upi' && $link->upi_id)
                    <a href="#" class="payment-btn" onclick="openPaymentModal('{{ $link->upi_id }}', '{{ $link->amount ?? '' }}', '{{ $link->currency ?? 'USD' }}', '{{ $card->full_name }}'); return false;">
                        <i class="fas fa-qrcode"></i>
                        <span>UPI QR</span>
                    </a>
                    @endif
                    @if($link->stripe_link)
                    <a href="{{ $link->stripe_link }}" target="_blank" class="payment-btn">
                        <i class="fab fa-stripe"></i>
                        <span>Stripe</span>
                    </a>
                    @endif
                    @if($link->razorpay_link)
                    <a href="{{ $link->razorpay_link }}" target="_blank" class="payment-btn">
                        <i class="fas fa-rupee-sign"></i>
                        <span>Razorpay</span>
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="footer-note">
            Powered by <a href="{{ route('home') }}">Digital vCard</a>
        </div>
    </div>

    <div class="modal-overlay" id="paymentModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closePaymentModal()"><i class="fas fa-times"></i></button>
            <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 5px;">Scan to Pay</h3>
            <p style="font-size: 13px; color: rgba(255,255,255,0.6);">Scan the QR code with any UPI app</p>
            <div class="modal-qr" id="modalQrCode">
                <img src="" alt="Payment QR">
            </div>
            <div class="modal-upi-id" id="modalUpiId"></div>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-primary" onclick="copyUpiId()">
                    <i class="fas fa-copy"></i> Copy UPI ID
                </button>
                <button class="modal-btn modal-btn-secondary" onclick="downloadQr()">
                    <i class="fas fa-download"></i> Download QR
                </button>
            </div>
            <p class="modal-note">Secure payment via UPI</p>
        </div>
    </div>

    <script>
        const cardUrl = '{{ route("card.show", $card->slug) }}';
        const cardTitle = '{{ $card->full_name }}';
        
        let currentUpiId = '';
        let currentAmount = '';
        let currentCurrency = 'USD';
        let currentName = '';

        function shareCard() {
            if (navigator.share) {
                navigator.share({
                    title: cardTitle,
                    text: 'Check out this digital business card',
                    url: cardUrl
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(cardUrl).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        }

        function openPaymentModal(upiId, amount, currency, name) {
            currentUpiId = upiId;
            currentAmount = amount;
            currentCurrency = currency || 'INR';
            currentName = name || '';

            document.getElementById('modalUpiId').textContent = upiId;
            document.getElementById('modalQrCode').querySelector('img').src = '/qr/upi?upi_id=' + encodeURIComponent(upiId) + '&amount=' + encodeURIComponent(amount) + '&currency=' + encodeURIComponent(currentCurrency) + '&name=' + encodeURIComponent(currentName);
            document.getElementById('paymentModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        function copyUpiId() {
            navigator.clipboard.writeText(currentUpiId).then(() => {
                alert('UPI ID copied to clipboard!');
            });
        }

        function downloadQr() {
            const img = document.getElementById('modalQrCode').querySelector('img');
            const link = document.createElement('a');
            link.href = img.src;
            link.download = 'payment-qr.png';
            link.click();
        }

        document.getElementById('paymentModal').addEventListener('click', function(e) {
            if (e.target === this) closePaymentModal();
        });
    </script>
</body>
</html>
@else
<div style="text-align:center;padding:50px;color:#666;">
    <h2>Card not found or inactive</h2>
</div>
@endif
