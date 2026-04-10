@extends('layouts.website')

@section('meta_title', 'Digital Card: The Ultimate Business Card Replacement | DigitalVCard')
@section('meta_description', 'Discover why digital cards are the ultimate business card replacement. Learn about features and benefits that make paper cards obsolete.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Card: The Ultimate Business Card Replacement</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&h=600&fit=crop" alt="Business card replacement" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Paper business cards are becoming obsolete. Discover why digital cards are the ultimate replacement for traditional networking.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Digital Replaces Paper</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Infinite updates - never reprint</li>
                <li>Unlimited sharing - no running out</li>
                <li>Rich media - show more than text</li>
                <li>Trackable - know your impact</li>
                <li>Eco-friendly - zero waste</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Additional Features</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Analytics dashboard</li>
                <li>Multi-platform sharing</li>
                <li>Custom branding</li>
                <li>Video integration</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Make the Switch</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Replace your paper cards with digital today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
