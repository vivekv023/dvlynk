@extends('layouts.website')

@section('meta_title', 'How to Share Digital Business Card | DigitalVCard')
@section('meta_description', 'Learn the best ways to share your digital business card. Discover QR codes, links, social media, and other sharing methods for effective networking.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">How to Share Digital Business Card</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1616469829581-73993eb86b02?w=1200&h=600&fit=crop" alt="Share digital business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Sharing your digital business card correctly can make or break your networking efforts. Learn the best methods to ensure your card reaches your intended audience.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Popular Ways to Share Digital Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>QR Code</strong> - Display on phone or print</li>
                <li><strong>Direct Link</strong> - Share via any messaging app</li>
                <li><strong>WhatsApp</strong> - Send directly to contacts</li>
                <li><strong>Email Signature</strong> - Include in every email</li>
                <li><strong>Social Media</strong> - Add to bio links</li>
                <li><strong>NFC</strong> - Tap to share</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Best Practices for Each Method</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">QR Code Sharing</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Display your QR code on your phone screen during meetings. Print it on business cards, flyers, and marketing materials.</p>

            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">WhatsApp Sharing</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Send your digital card directly to contacts. It's quick, personal, and widely used for business communication.</p>

            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Email Signature</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Include your digital card link and QR code in every email you send. Every email becomes a networking opportunity.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Pro Tips for Maximum Reach</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Use a short, memorable URL</li>
                <li>Add QR code to all marketing materials</li>
                <li>Include in email signature permanently</li>
                <li>Share on all social media profiles</li>
                <li>Print on physical business cards as backup</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">What is the easiest way to share my digital card?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">WhatsApp sharing is the easiest - just send your card link directly to contacts. QR codes work best for in-person meetings.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Start Sharing Your Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital business card and start networking effectively!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
