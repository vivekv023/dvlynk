@extends('layouts.website')

@section('meta_title', 'Digital Business Card for Freelancers | DigitalVCard')
@section('meta_description', 'Learn how freelancers can use digital business cards. Showcase your portfolio, get hired, and network with clients using professional digital cards.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Industry Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card for Freelancers</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200&h=600&fit=crop" alt="Digital business card for freelancers" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Freelancers need to stand out in a competitive market. Discover how digital business cards can help you showcase your work and win more clients.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Freelancers Need Digital Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Showcase Portfolio</strong> - Link to your work</li>
                <li><strong>Instant Contact</strong> - Make it easy for clients</li>
                <li><strong>Professional Image</strong> - Build credibility</li>
                <li><strong>Network Effectively</strong> - Share anywhere</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What to Include</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Portfolio link</li>
                <li>Service list with pricing</li>
                <li>Testimonials</li>
                <li>Rates/packages</li>
                <li>Upwork/Fiverr profiles</li>
            </ul>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Create Your Freelancer Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Showcase your work and get hired!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
