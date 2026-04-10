@extends('layouts.website')

@section('meta_title', 'Online Business Card: Create Yours in 2026 | DigitalVCard')
@section('meta_description', 'Learn how to create an online business card in 2026. Step-by-step guide to building professional digital cards with QR codes and sharing options.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Online Business Card: Create Yours in 2026</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1432888622747-4eb9a8f5a70d?w=1200&h=600&fit=crop" alt="Online business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">An online business card is your digital identity in the professional world. Learn how to create one that makes a lasting impression and helps you network more effectively.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is an Online Business Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">An online business card is a web-based profile that contains all your professional information. Accessible via a unique URL or QR code, it serves as your digital business card that can be shared instantly.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Why Create an Online Business Card</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>24/7 Availability</strong> - Your card is always accessible online</li>
                <li><strong>Instant Sharing</strong> - Share via link, QR code, or social media</li>
                <li><strong>Easy Updates</strong> - Change information anytime</li>
                <li><strong>Cost-Effective</strong> - No printing or design costs</li>
                <li><strong>Trackable</strong> - Know who viewed your card</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Create Online Business Card</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li><strong>Choose Platform</strong> - Select DigitalVCard or similar service</li>
                <li><strong>Sign Up</strong> - Create your account</li>
                <li><strong>Add Details</strong> - Enter name, title, contact info</li>
                <li><strong>Customize</strong> - Choose template and branding</li>
                <li><strong>Get Link</strong> - Receive your unique URL</li>
                <li><strong>Share</strong> - Start networking digitally</li>
            </ol>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Essential Elements to Include</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Full name and professional title</li>
                <li>Company name and logo</li>
                <li>Email and phone number</li>
                <li>LinkedIn and social profiles</li>
                <li>Website or portfolio link</li>
                <li>Professional photo</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Best Practices</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Use a professional, high-quality photo</li>
                <li>Keep information concise but complete</li>
                <li>Choose colors that match your brand</li>
                <li>Include a clear call-to-action</li>
                <li>Update regularly with fresh content</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">How much does an online business card cost?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Many platforms offer free basic plans. Premium features typically cost between Rs. 99-999/month.</p>

            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Do I need a website to have an online business card?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">No! Online business card platforms host your profile for you. You don't need your own website.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Create Your Online Business Card</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Start networking more effectively with your own online business card!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Get Started Free</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
                <a href="{{ route('blog.digital-visiting-card-guide') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">Next: Complete Guide →</a>
            </div>
        </div>
    </div>
</article>
@endsection
