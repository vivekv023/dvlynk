<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="DigitalVCard - Create stunning digital business cards with QR codes">

        <title>{{ config('app.name', 'DigitalVCard') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
            .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
            .scrollbar-thin::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
            .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
            .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
            .dark .scrollbar-thin::-webkit-scrollbar-track { background: #1e293b; }
            .dark .scrollbar-thin::-webkit-scrollbar-thumb { background: #475569; }
            
            .gradient-text { 
                background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); 
                -webkit-background-clip: text; 
                -webkit-text-fill-color: transparent; 
                background-clip: text; 
            }
            
            .bg-grid { 
                background-image: linear-gradient(to right, #e2e8f0 1px, transparent 1px), linear-gradient(to bottom, #e2e8f0 1px, transparent 1px); 
                background-size: 40px 40px; 
            }
            
            .dark .bg-grid { 
                background-image: linear-gradient(to right, #334155 1px, transparent 1px), linear-gradient(to bottom, #334155 1px, transparent 1px); 
            }
            
            .glass { 
                background: rgba(255, 255, 255, 0.7); 
                backdrop-filter: blur(10px); 
            }
            
            .dark .glass { 
                background: rgba(15, 23, 42, 0.7); 
            }
        </style>
    </head>
    <body class="font-sans antialiased h-full bg-surface-50 dark:bg-surface-900">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white/80 dark:bg-surface-800/80 backdrop-blur-md border-b border-surface-200 dark:border-surface-700 sticky top-16 z-40">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="py-6">
                @yield('content')
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
