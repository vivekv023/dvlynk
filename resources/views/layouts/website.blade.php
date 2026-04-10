<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="author" content="DigitalVCard">
    
    <!-- Primary Meta Tags -->
    <title>@yield('meta_title', 'DigitalVCard - Create Professional Digital Business Cards')</title>
    <meta name="title" content="@yield('meta_title', 'DigitalVCard - Create Professional Digital Business Cards')">
    <meta name="description" content="@yield('meta_description', 'Create stunning digital visiting cards with QR codes. Share your contact info professionally, track engagement, and never run out of cards again.')">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'DigitalVCard - Create Professional Digital Business Cards')">
    <meta property="og:description" content="@yield('meta_description', 'Create stunning digital visiting cards with QR codes. Share your contact info professionally.')">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:site_name" content="DigitalVCard">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('meta_title', 'DigitalVCard - Create Professional Digital Business Cards')">
    <meta name="twitter:description" content="@yield('meta_description', 'Create stunning digital visiting cards with QR codes. Share your contact info professionally.')">
    <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Schema.org Markup for Legal Pages -->
    @stack('schema')
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --accent: #8b5cf6;
            --accent-dark: #7c3aed;
        }
        @media (min-width: 1024px) {
            .desktop-nav-show { display: flex !important; }
            .mobile-nav-hide { display: none !important; }
        }
        @media (max-width: 1023px) {
            .mobile-nav-show { display: flex !important; }
            .desktop-nav-hide { display: none !important; }
        }
        .gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        }
        .gradient-hover:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent-dark) 100%);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #eef2ff 0%, #faf5ff 50%, #f0fdfa 100%);
        }
        .dark .hero-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #2e1065 50%, #134e4a 100%);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-preview {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
        }
        .animate-pulse-slow {
            animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            z-index: 1000;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
        }
        
        /* Legal page styles */
        .legal-page {
            scroll-behavior: smooth;
        }
        .toc-item {
            transition: all 0.2s ease;
        }
        .toc-item:hover {
            color: var(--primary);
        }
        .toc-item.active {
            color: var(--primary);
            font-weight: 600;
        }
        .section-card {
            transition: all 0.3s ease;
        }
        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
            z-index: 9999;
            transition: width 0.1s ease;
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-900">
    <!-- Progress Bar -->
    <div class="progress-bar" id="progressBar"></div>
    
    <div class="min-h-screen hero-gradient">
        @if(isset($activeTopOffer) && $activeTopOffer)
            <x-referral-banner :offer="$activeTopOffer" />
        @endif

        <nav class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200/50 dark:border-gray-800/50 fixed w-full z-50 transition-all duration-300 {{ isset($activeTopOffer) && $activeTopOffer ? 'top-[52px] lg:top-[52px]' : 'top-0' }}" id="navbar" x-data="{ mobileMenu: false }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 lg:h-20">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            <div class="w-11 h-11 gradient-primary rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:shadow-xl group-hover:shadow-indigo-500/30 transition-all duration-300">
                                <i class="fas fa-id-card text-white text-lg"></i>
                            </div>
                            <span class="text-xl lg:text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">DigitalVCard</span>
                        </a>
                    </div>
                    
                    <div class="hidden lg:flex items-center gap-6 desktop-nav-show">
                        <a href="{{ route('home') }}#features" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-indigo-600 after:transition-all hover:after:w-full">Features</a>
                        <a href="{{ route('home') }}#pricing" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-indigo-600 after:transition-all hover:after:w-full">Pricing</a>
                        <a href="{{ route('home') }}#testimonials" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-indigo-600 after:transition-all hover:after:w-full">Testimonials</a>
                    </div>
                    
                    <div class="hidden lg:flex items-center gap-4 desktop-nav-show">
                        @auth
                            <a href="{{ route('dashboard') }}" class="gradient-primary text-white font-semibold px-6 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-chart-line text-sm"></i>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium px-4 py-2 transition-colors">Sign In</a>
                            <a href="{{ route('register') }}" class="gradient-primary text-white font-semibold px-6 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-rocket text-sm"></i>
                                <span>Get Started</span>
                            </a>
                        @endauth
                    </div>
                    
                    <div class="flex lg:hidden items-center gap-2 mobile-nav-show">
                        @auth
                            <a href="{{ route('dashboard') }}" class="gradient-primary text-white font-semibold px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                                <i class="fas fa-chart-line"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="gradient-primary text-white font-semibold px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                                <i class="fas fa-rocket"></i>
                            </a>
                        @endauth
                        <button @click="mobileMenu = !mobileMenu" class="ml-2 p-2 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors" :class="{ 'bg-gray-200 dark:bg-gray-700': mobileMenu }">
                            <svg x-show="!mobileMenu" class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <svg x-show="mobileMenu" x-cloak class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <div x-show="mobileMenu" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-4"
                 x-cloak
                 class="lg:hidden absolute w-full left-0 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 shadow-xl"
                 style="top: 100%;">
                <div class="max-w-7xl mx-auto px-4 py-4 space-y-2">
                    <a href="{{ route('home') }}#features" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <i class="fas fa-magic w-5"></i>
                        <span class="font-medium">Features</span>
                    </a>
                    <a href="{{ route('home') }}#pricing" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <i class="fas fa-tag w-5"></i>
                        <span class="font-medium">Pricing</span>
                    </a>
                    <a href="{{ route('home') }}#testimonials" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <i class="fas fa-star w-5"></i>
                        <span class="font-medium">Testimonials</span>
                    </a>
                    @guest
                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700 space-y-2">
                        <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <i class="fas fa-sign-in-alt w-5"></i>
                            <span class="font-medium">Sign In</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl gradient-primary text-white hover:shadow-lg hover:shadow-indigo-500/30 transition-all">
                            <i class="fas fa-rocket w-5"></i>
                            <span class="font-semibold">Get Started Free</span>
                        </a>
                    </div>
                    @endguest
                </div>
            </div>
        </nav>

        <main class="{{ isset($activeTopOffer) && $activeTopOffer ? 'pt-[calc(3.25rem+52px)] lg:pt-[calc(3.25rem+52px)]' : 'pt-20 lg:pt-24' }}">
            @yield('content')
        </main>

        <footer class="bg-gray-900 text-gray-400 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8 mb-12">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 gradient-primary rounded-xl flex items-center justify-center">
                                <i class="fas fa-id-card text-white"></i>
                            </div>
                            <span class="text-xl font-bold text-white">DigitalVCard</span>
                        </a>
                        <p class="text-sm">Create stunning digital business cards and grow your professional network.</p>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Product</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('home') }}#features" class="hover:text-white transition-colors">Features</a></li>
                            <li><a href="{{ route('home') }}#pricing" class="hover:text-white transition-colors">Pricing</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Templates</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Integrations</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Company</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                            <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                            <li><a href="{{ route('careers') }}" class="hover:text-white transition-colors">Careers</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('legal.privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                            <li><a href="{{ route('legal.terms') }}" class="hover:text-white transition-colors">Terms of Service</a></li>
                            <li><a href="{{ route('legal.cookie') }}" class="hover:text-white transition-colors">Cookie Policy</a></li>
                            <li><a href="{{ route('legal.gdpr') }}" class="hover:text-white transition-colors">GDPR</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    <p class="text-sm">&copy; {{ date('Y') }} DigitalVCard. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    @stack('scripts')
    
    <script>
        // Progress bar
        window.addEventListener('scroll', function() {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            const progressBar = document.getElementById('progressBar');
            if (progressBar) {
                progressBar.style.width = scrolled + '%';
            }
        });
        
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });
            backToTop.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    </script>
</body>
</html>
