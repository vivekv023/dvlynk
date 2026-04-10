@extends('layouts.website')

@section('meta_title', 'Digital Business Card Analytics: Track Your Network | DigitalVCard')
@section('meta_description', 'Discover how digital business card analytics help you track views, monitor engagement, and measure networking success. Learn about key metrics and insights.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card Analytics: Track Your Network</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&h=600&fit=crop" alt="Digital card analytics" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">One of the biggest advantages of digital business cards over paper cards is analytics. Learn how to track and measure your networking success with digital card analytics.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Analytics Matter</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Measure ROI</strong> - Know if networking efforts pay off</li>
                <li><strong>Identify Trends</strong> - See which platforms drive most views</li>
                <li><strong>Improve Strategy</strong> - Data-driven networking decisions</li>
                <li><strong>Track Contacts</strong> - Know who viewed your card</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Key Metrics to Track</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Total Views</strong> - How many people viewed your card</li>
                <li><strong>Unique Visitors</strong> - Individual viewers</li>
                <li><strong>QR Scans</strong> - How often your QR code was scanned</li>
                <li><strong>Contact Saves</strong> - vCard downloads/saves</li>
                <li><strong>Traffic Sources</strong> - Where viewers came from</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Use Analytics</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li><strong>Review Dashboard</strong> - Check analytics regularly</li>
                <li><strong>Identify Top Channels</strong> - See which sharing methods work</li>
                <li><strong>A/B Test</strong> - Try different card versions</li>
                <li><strong>Optimize</strong> - Improve based on insights</li>
            </ol>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Can I see who specifically viewed my card?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Most platforms provide aggregate analytics. Some premium plans offer lead capture features that show viewer information.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Start Tracking Your Networking</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create a digital business card with full analytics capabilities!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
