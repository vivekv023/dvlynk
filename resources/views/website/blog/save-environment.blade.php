@extends('layouts.website')

@section('meta_title', 'Why Switching to Digital Cards Saves the Environment - DigitalVCard Blog')
@section('meta_description', 'Learn how switching to digital business cards helps the environment by reducing paper waste. Make your networking eco-friendly.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 text-sm font-semibold rounded-full mb-4">Sustainability</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Why Switching to Digital Cards Saves the Environment</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>February 15, 2026</span>
                <span>•</span>
                <span>4 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1200&h=600&fit=crop" alt="Green environment with sustainable business concept" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Every year, 8 million tons of paper business cards end up in landfills. Digital cards offer an eco-friendly alternative.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">The Paper Problem</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">The average professional uses 20-30 business cards per year, and most are thrown away within a week. That's billions of cards wasted annually.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How Digital Helps</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Zero paper consumption</li>
                <li>No printing emissions</li>
                <li>No transportation footprint</li>
                <li>Reduces landfill waste</li>
                <li>Saves trees and water</li>
            </ul>

            <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-6 my-8">
                <p class="text-gray-600 dark:text-gray-300"><strong>Fun Fact:</strong> If every US professional switched to digital cards, we could save over 1 million trees per year!</p>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">
                ← Back to Blog
            </a>
        </div>
    </div>
</article>
@endsection
