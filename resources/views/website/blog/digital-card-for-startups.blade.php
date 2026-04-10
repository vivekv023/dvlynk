@extends('layouts.website')

@section('meta_title', 'Digital Business Card for Startups | DigitalVCard')
@section('meta_description', 'Discover how startups can use digital business cards for networking, investor relations, and team building. Make your startup memorable.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Industry Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card for Startups</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=1200&h=600&fit=crop" alt="Digital business card for startups" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Startups need to make lasting impressions on investors and partners. Learn how digital business cards can elevate your startup's networking strategy.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Startups Need Digital Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Pitch Deck Links</strong> - Share your pitch instantly</li>
                <li><strong>Investor Ready</strong> - Professional first impression</li>
                <li><strong>Team Cards</strong> - Unified startup branding</li>
                <li><strong>Tech Forward</strong> - Show innovation</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What to Include</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Pitch deck link</li>
                <li>Product demo video</li>
                <li>Funding stage</li>
                <li>Team page</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Elevate Your Startup</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create digital cards that impress investors!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
