@extends('layouts.website')

@section('meta_title', 'Digital Business Card for Real Estate Agents | DigitalVCard')
@section('meta_description', 'Learn how real estate agents can benefit from digital business cards. Showcase properties, build trust, and generate more leads with digital cards.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Industry Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card for Real Estate Agents</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&h=600&fit=crop" alt="Digital business card for real estate" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Real estate agents need to make strong first impressions. Discover how digital business cards can help you showcase listings, build trust, and generate more leads.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Real Estate Agents Need Digital Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Showcase Listings</strong> - Link to property portfolios</li>
                <li><strong>Build Trust</strong> - Professional, modern image</li>
                <li><strong>Generate Leads</strong> - Easy contact options</li>
                <li><strong>Instant Sharing</strong> - Share at open houses</li>
                <li><strong>Track Referrals</strong> - Know where leads come from</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What to Include</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Professional photo</li>
                <li>License number and credentials</li>
                <li>Current listings</li>
                <li>Past sales and testimonials</li>
                <li>Link to website</li>
                <li>Social media profiles</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Pro Tips for Real Estate</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Link to your property listing website</li>
                <li>Add video property tours</li>
                <li>Include client testimonials</li>
                <li>Share market reports</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Can I link my listings to my digital card?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Yes! Most platforms let you add multiple links. Link to your website, property portals, or specific listings.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Create Your Real Estate Digital Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Stand out in the competitive real estate market!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
