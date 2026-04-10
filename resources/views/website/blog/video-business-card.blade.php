@extends('layouts.website')

@section('meta_title', 'Video Business Card: Complete Guide | DigitalVCard')
@section('meta_description', 'Discover video business cards and how they can help you make memorable first impressions. Learn to create engaging video introductions.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Video Business Card: Complete Guide</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1536240478700-b869070f9279?w=1200&h=600&fit=crop" alt="Video business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">A video business card adds a personal touch that static cards can't match. Learn how to create compelling video introductions that connect with your audience.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Video Business Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A video business card is a short video introduction embedded in your digital card. It allows recipients to see and hear you, creating a more personal connection.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Benefits of Video Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Personal Connection</strong> - See the real you</li>
                <li><strong>Memorable</strong> - Stand out from the crowd</li>
                <li><strong>Builds Trust</strong> - Face-to-face feeling</li>
                <li><strong>Show Personality</strong> - Demonstrate your style</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Tips for Great Video Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Keep it under 30 seconds</li>
                <li>Good lighting is essential</li>
                <li>Speak clearly and confidently</li>
                <li>Include a clear call-to-action</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Create Your Video Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Add a personal touch to your digital business card!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
