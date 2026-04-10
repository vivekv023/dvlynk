@extends('layouts.website')

@section('meta_title', 'How Digital Cards Enhance Professional Branding - DigitalVCard Blog')
@section('meta_description', 'Discover how digital business cards can enhance your professional branding. Learn strategies for creating a memorable digital presence.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-sm font-semibold rounded-full mb-4">Branding</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">How Digital Cards Enhance Professional Branding</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>February 28, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=1200&h=600&fit=crop" alt="Professional branding and identity concept" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Your business card is often the first impression you make. A digital business card can significantly enhance your professional brand.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why First Impressions Matter</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Studies show it takes less than 7 seconds to make a first impression. Your digital business card is often the gateway to new business relationships.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Key Branding Elements</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Consistent Visual Identity</strong> - Use your brand colors and fonts</li>
                <li><strong>Professional Imagery</strong> - High-quality photo and logo</li>
                <li><strong>Clear Value Proposition</strong> - Communicate what you do instantly</li>
                <li><strong>Social Proof</strong> - Include testimonials and achievements</li>
            </ul>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">
                ← Back to Blog
            </a>
        </div>
    </div>
</article>
@endsection
