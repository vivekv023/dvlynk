@extends('layouts.website')

@section('meta_title', 'Digital Card vs Digital Card App | DigitalVCard')
@section('meta_description', 'Compare digital cards vs digital card apps. Understand the differences and choose the right solution for your professional networking needs.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Comparison</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Card vs Digital Card App</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>6 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=1200&h=600&fit=crop" alt="Digital card vs app" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Should you use a digital card or a digital card app? This guide helps you understand the differences and choose the right solution.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Digital Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A digital card is a web-based profile accessed via QR code or link. No app required - opens in any browser.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Digital Card App?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A digital card app is a mobile application that lets you create, manage, and share digital business cards.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Key Differences</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Digital Card</strong> - Browser-based, no install</li>
                <li><strong>Digital App</strong> - Mobile app required</li>
                <li><strong>Digital Card</strong> - Easier to share</li>
                <li><strong>Digital App</strong> - More features</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Choose Your Solution</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital business card today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
