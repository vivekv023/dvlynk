@extends('layouts.website')

@section('meta_title', 'How to Scan QR Code from Business Card | DigitalVCard')
@section('meta_description', 'Learn how to scan QR codes from business cards. Step-by-step guide for iPhone and Android users to access digital business cards.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Tutorial</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">How to Scan QR Code from Business Card</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>5 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=1200&h=600&fit=crop" alt="Scan QR code" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Received a business card with a QR code? Learn how to scan it quickly and save the contact information to your phone.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Scan on iPhone</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li>Open Camera app</li>
                <li>Point at the QR code</li>
                <li>Tap the notification banner</li>
                <li>Save contact or open link</li>
            </ol>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Scan on Android</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li>Open Camera or Google Lens</li>
                <li>Point at the QR code</li>
                <li>Tap the result</li>
                <li>Save contact or open link</li>
            </ol>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Ready to Create Your Card?</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create a digital business card with a scannable QR code!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
