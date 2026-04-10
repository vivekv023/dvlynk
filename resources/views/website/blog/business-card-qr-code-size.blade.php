@extends('layouts.website')

@section('meta_title', 'Business Card QR Code Size: Complete Guide | DigitalVCard')
@section('meta_description', 'Learn the correct QR code size for business cards. Get guidelines for print dimensions, scanning requirements, and best practices.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Business Card QR Code Size: Complete Guide</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>6 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=1200&h=600&fit=crop" alt="Business card QR code size" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Getting the QR code size right on your business card is crucial for scanning success. Learn the optimal sizes and best practices for scannable QR codes.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Minimum QR Code Size for Business Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Minimum: 2cm x 2cm</strong> - Smallest recommended size</li>
                <li><strong>Optimal: 2.5cm x 2.5cm</strong> - Best for reliable scanning</li>
                <li><strong>Preferred: 3cm x 3cm</strong> - Maximum scannability</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Factors Affecting QR Code Scannability</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Print Quality</strong> - High resolution printing</li>
                <li><strong>Color Contrast</strong> - Dark code on light background</li>
                <li><strong>Error Correction</strong> - Higher levels allow damage</li>
                <li><strong>Data Density</strong> - Less data = larger module needs</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Size Recommendations by Use Case</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Business Cards</strong> - 2-3cm</li>
                <li><strong>Flyers & Brochures</strong> - 3-4cm</li>
                <li><strong>Posters</strong> - 5-10cm</li>
                <li><strong>Billboards</strong> - 20cm+</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Best Practices</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Use sufficient white space around the code</li>
                <li>Avoid placing near edges or other elements</li>
                <li>Test with multiple devices before printing</li>
                <li>Ensure high contrast colors</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Can a QR code be too small?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Yes. QR codes smaller than 1.5cm often fail to scan reliably, especially on business cards where users hold the card at various angles.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Create Scannable QR Codes</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Get perfectly sized QR codes for your digital business cards!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
