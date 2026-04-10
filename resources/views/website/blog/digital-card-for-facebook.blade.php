@extends('layouts.website')

@section('meta_title', 'How to Use Digital Card on Facebook | DigitalVCard')
@section('meta_description', 'Learn how to use your digital business card on Facebook. Add your card to Facebook profile, page, and posts for better networking.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Tutorial</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">How to Use Digital Card on Facebook</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>6 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1611162618071-b39e2e9ebf65?w=1200&h=600&fit=crop" alt="Digital card on Facebook" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Facebook is a powerful platform for professional networking. Learn how to use your digital business card on Facebook to connect with more people.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Ways to Use on Facebook</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Add to Facebook profile</li>
                <li>Include in Facebook Page</li>
                <li>Share in posts</li>
                <li>Add to Facebook bio</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Profile Integration</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li>Copy your digital card URL</li>
                <li>Go to Facebook profile</li>
                <li>Edit profile details</li>
                <li>Paste URL in contact section</li>
            </ol>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Go Social</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital card and use it on Facebook today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
