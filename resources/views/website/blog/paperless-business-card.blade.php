@extends('layouts.website')

@section('meta_title', 'Paperless Business Card: Eco-Friendly Networking | DigitalVCard')
@section('meta_description', 'Discover paperless business cards - the eco-friendly alternative to traditional paper cards. Learn how to network without contributing to paper waste.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Paperless Business Card: Eco-Friendly Networking</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1200&h=600&fit=crop" alt="Paperless business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Make a professional impression while saving trees. Paperless business cards offer all the benefits of traditional networking without the environmental impact.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Paperless Business Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A paperless business card is a digital alternative to traditional paper cards. It exists entirely online and can be shared via QR codes, NFC, or direct links - no paper required.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Environmental Benefits</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Zero Paper Waste</strong> - No cards end up in landfills</li>
                <li><strong>No Printing</strong> - Eliminate printing costs and emissions</li>
                <li><strong>Reduced Carbon Footprint</strong> - Digital sharing produces minimal emissions</li>
                <li><strong>Sustainable Production</strong> - No manufacturing waste</li>
                <li><strong>Conservation</strong> - Save trees and resources</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Statistics on Paper Waste</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Over 10 billion business cards printed annually</li>
                <li>Average business card is kept for only 5 minutes</li>
                <li>88% of paper business cards are thrown away within a week</li>
                <li>Switching to digital can save 6 million trees per year</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Benefits Beyond Environmental</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Always up-to-date information</li>
                <li>Trackable engagement</li>
                <li>Easy to update and customize</li>
                <li>Instant sharing capabilities</li>
                <li>Cost-effective long-term</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Make the Switch</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li><strong>Create Digital Card</strong> - Sign up for digital card platform</li>
                <li><strong>Add Details</strong> - Enter your professional information</li>
                <li><strong>Generate QR Code</strong> - Get your unique sharing code</li>
                <li><strong>Share Digitally</strong> - Use QR codes and links</li>
                <li><strong>Inform Contacts</strong> - Let people know you're going paperless</li>
            </ol>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Is going paperless professional?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Absolutely! Digital business cards are increasingly common and often viewed as tech-forward and professional.</p>

            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Do I still need a backup paper card?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Most professionals find digital sharing sufficient. However, having a QR code as backup for older contacts is a good practice.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Go Paperless Today</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Join the eco-friendly networking revolution with paperless business cards!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Digital Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
