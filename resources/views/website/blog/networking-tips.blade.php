@extends('layouts.website')

@section('meta_title', '5 Networking Tips Using Digital Business Cards - DigitalVCard Blog')
@section('meta_description', 'Maximize your networking efforts with these 5 proven strategies for using digital business cards at events, meetings, and conferences.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 text-sm font-semibold rounded-full mb-4">Networking</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">5 Networking Tips Using Digital Business Cards</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>February 20, 2026</span>
                <span>•</span>
                <span>5 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=1200&h=600&fit=crop" alt="Professional networking at business conference" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Digital business cards revolutionize networking. Here are 5 tips to maximize your networking success.</p>

            <ol class="space-y-6 mb-8">
                <li>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">1. Share Before the Event</h2>
                    <p class="text-gray-600 dark:text-gray-300">Send your digital card link via email before conferences to schedule meetings in advance.</p>
                </li>
                <li>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">2. Use NFC for Instant Share</h2>
                    <p class="text-gray-600 dark:text-gray-300">NFC-enabled cards let you share your contact info with a simple tap - perfect for busy events.</p>
                </li>
                <li>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">3. Follow Up While Fresh</h2>
                    <p class="text-gray-600 dark:text-gray-300">Use your analytics to see who viewed your card and follow up within 24 hours.</p>
                </li>
                <li>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">4. Customize Cards for Events</h2>
                    <p class="text-gray-600 dark:text-gray-300">Create event-specific cards with unique landing pages for different conferences.</p>
                </li>
                <li>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">5. Track Your ROI</h2>
                    <p class="text-gray-600 dark:text-gray-300">Monitor which events generate the most engagement to optimize your networking strategy.</p>
                </li>
            </ol>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">
                ← Back to Blog
            </a>
        </div>
    </div>
</article>
@endsection
