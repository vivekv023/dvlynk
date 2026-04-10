@extends('layouts.website')

@section('meta_title', 'Team Digital Business Cards: Enterprise Solution | DigitalVCard')
@section('meta_description', 'Learn how team digital business cards work for enterprises. Manage multiple employees, track team performance, and maintain brand consistency.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Enterprise</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Team Digital Business Cards: Enterprise Solution</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>8 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&h=600&fit=crop" alt="Team digital business cards" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Managing business cards for an entire team? Discover how team digital business cards simplify enterprise networking while maintaining brand consistency.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What are Team Digital Business Cards?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Team digital business cards allow organizations to create and manage digital cards for multiple employees from a single admin dashboard. Each team member gets their own personalized card while maintaining company branding.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Benefits for Enterprises</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Centralized Management</strong> - Admin controls all cards</li>
                <li><strong>Brand Consistency</strong> - Unified company branding</li>
                <li><strong>Easy Updates</strong> - Update all cards instantly</li>
                <li><strong>Team Analytics</strong> - Track team-wide performance</li>
                <li><strong>Cost Savings</strong> - No printing costs</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Key Features</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Admin dashboard for card management</li>
                <li>Bulk card creation and updates</li>
                <li>Team performance analytics</li>
                <li>Custom branding templates</li>
                <li>Role-based access controls</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Use Cases</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Sales teams attending conferences</li>
                <li>HR recruiting events</li>
                <li>Company-wide marketing materials</li>
                <li>New employee onboarding</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">How many team members can I add?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Most platforms support unlimited team members. Pricing typically depends on the number of admin accounts and advanced features.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Scale Your Team's Networking</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Get enterprise digital business cards for your entire team!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Get Enterprise Quote</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
