@extends('layouts.website')

@section('meta_title', 'Future of Business Cards: 2026 Trends | DigitalVCard')
@section('meta_description', 'Discover the future of business cards. Learn the top trends shaping professional networking in 2026 and beyond.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Trends</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Future of Business Cards: 2026 Trends</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1200&h=600&fit=crop" alt="Future of business cards" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">The business card is evolving rapidly. Here are the key trends defining the future of professional networking in 2026.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">AI Integration</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">AI is making digital cards smarter with automatic contact management and personalized follow-up suggestions.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">AR Business Cards</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Augmented reality is enabling immersive experiences where scanning a card reveals 3D content and videos.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Blockchain Verification</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Credentials and certifications can now be verified instantly through blockchain-backed digital cards.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Stay Ahead of the Curve</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital business card and embrace the future!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
