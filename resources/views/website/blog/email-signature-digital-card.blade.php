@extends('layouts.website')

@section('meta_title', 'Email Signature with Digital Business Card | DigitalVCard')
@section('meta_description', 'Learn how to add your digital business card to your email signature. Every email becomes a networking opportunity with digital card integration.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Email Signature with Digital Business Card</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>6 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1596526131083-e8c633c948d2?w=1200&h=600&fit=crop" alt="Email signature digital card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Every email you send is a networking opportunity. Learn how to add your digital business card to your email signature and convert every email into a connection.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Benefits of Email Signature Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Automatic sharing with every email</li>
                <li>Recipients can save contact instantly</li>
                <li>Track who views your card</li>
                <li>Professional, modern image</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Add Digital Card to Email</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li>Copy your digital card URL</li>
                <li>Add to email signature in settings</li>
                <li>Optionally add QR code image</li>
                <li>Test by sending email to yourself</li>
            </ol>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Add to Your Signature</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital card and start networking with every email!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
