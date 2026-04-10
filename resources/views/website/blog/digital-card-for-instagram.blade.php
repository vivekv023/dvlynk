@extends('layouts.website')

@section('meta_title', 'Add Digital Card to Instagram Bio | DigitalVCard')
@section('meta_description', 'Learn how to add your digital business card to Instagram bio. Drive more followers and make it easy to connect with you.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Tutorial</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Add Digital Card to Instagram Bio</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>5 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=1200&h=600&fit=crop" alt="Instagram bio digital card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Instagram is a powerful networking platform. Learn how to add your digital business card to your Instagram bio for maximum impact.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Add Digital Card to Instagram</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Easy contact for followers</li>
                <li>Professional image</li>
                <li>Track profile visitors</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Add</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li>Copy your digital card URL</li>
                <li>Go to Instagram profile</li>
                <li>Tap Edit Profile</li>
                <li>Paste link in Website field</li>
            </ol>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Optimize Your Instagram</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital card and add it to Instagram today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
