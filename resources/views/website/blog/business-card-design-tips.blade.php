@extends('layouts.website')

@section('meta_title', 'Digital Business Card Design Tips 2026 | DigitalVCard')
@section('meta_description', 'Master digital business card design with these professional tips. Learn color choices, layouts, and best practices for eye-catching cards.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Design</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card Design Tips 2026</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>8 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?w=1200&h=600&fit=crop" alt="Digital business card design" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Your digital business card design speaks volumes about your professionalism. Learn the best design practices to create cards that capture attention.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Essential Design Principles</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Simplicity</strong> - Clean, uncluttered design</li>
                <li><strong>Consistency</strong> - Match your brand colors</li>
                <li><strong>Hierarchy</strong> - Most important info prominent</li>
                <li><strong>Contrast</strong> - Ensure readability</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Color Psychology</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Blue - Trust and professionalism</li>
                <li>Black - Luxury and sophistication</li>
                <li>Green - Growth and health</li>
                <li>Orange - Energy and creativity</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Typography Tips</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Use 2 maximum fonts</li>
                <li>Ensure mobile readability</li>
                <li>Size body text 16px+</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Design Your Perfect Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create a stunning digital business card today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
