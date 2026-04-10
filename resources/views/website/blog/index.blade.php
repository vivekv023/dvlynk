@extends('layouts.website')

@section('meta_title', 'DigitalVCard Blog - Digital Business Card Tips & Industry Insights 2026')
@section('meta_description', 'Read expert tips on digital business cards, networking strategies, professional branding, QR codes, and the latest trends in digital visiting cards for 2026.')

@section('schema')
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Blog",
    "name": "DigitalVCard Blog",
    "url": "{{ url('/') }}/blog",
    "description": "Expert tips on digital business cards, networking, and professional branding.",
    "publisher": {
        "@type": "Organization",
        "name": "DigitalVCard"
    }
}
</script>
@endverbatim
@endsection

@section('content')
<section class="py-20 lg:py-28 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Digital Business Card Blog</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">Expert tips, industry insights, and best practices for digital networking and professional branding. 50+ articles to help you master digital visiting cards.</p>
    </div>
</section>

<!-- Featured Posts -->
<section class="py-16 lg:py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Featured Articles</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-visiting-card-guide') }}">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&h=400&fit=crop" alt="Digital visiting card guide" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full">Guide</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 20, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-visiting-card-guide') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">The Complete Guide to Digital Visiting Cards in 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Everything you need to know about digital visiting cards, from creation to sharing strategies.</p>
                    <a href="{{ route('blog.digital-visiting-card-guide') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.create-digital-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=600&h=400&fit=crop" alt="How to create digital business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Tutorial</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 20, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.create-digital-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">How to Create Digital Business Card: Complete Guide</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Step-by-step guide to creating professional digital business cards in 2026.</p>
                    <a href="{{ route('blog.create-digital-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.best-digital-business-card-app') }}">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&h=400&fit=crop" alt="Best digital business card app" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-full">Reviews</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 16, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.best-digital-business-card-app') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Best Digital Business Card App 2026: Top 10 Picks</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Comprehensive review of the top 10 digital card apps with features, pricing, and pros.</p>
                    <a href="{{ route('blog.best-digital-business-card-app') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- QR Code Articles -->
<section class="py-16 lg:py-20 bg-gray-50 dark:bg-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">QR Code Business Cards</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.qr-code-business-cards') }}">
                    <img src="https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=600&h=400&fit=crop" alt="QR code business cards" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full">QR Codes</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 18, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.qr-code-business-cards') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">QR Code Business Cards: Complete Guide 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Learn how QR code business cards work, best practices, and design tips.</p>
                    <a href="{{ route('blog.qr-code-business-cards') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.qr-code-tips') }}">
                    <img src="https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=600&h=400&fit=crop" alt="QR code tips" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Tips</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 5, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.qr-code-tips') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">10 QR Code Best Practices for Business Cards</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Learn how to optimize your QR code for maximum scanning reliability.</p>
                    <a href="{{ route('blog.qr-code-tips') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.vcard-qr-code') }}">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600&h=400&fit=crop" alt="vCard QR code" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-full">Technology</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 10, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.vcard-qr-code') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">vCard QR Code: Complete Guide</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Create and use vCard QR codes for instant contact sharing.</p>
                    <a href="{{ route('blog.vcard-qr-code') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Free & Pricing -->
<section class="py-16 lg:py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Free & Affordable Options</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.free-digital-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Free digital business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Free</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 17, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.free-digital-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Free Digital Business Card: Complete Guide 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Create professional digital cards without spending a rupee.</p>
                    <a href="{{ route('blog.free-digital-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-visiting-card-vs-paper-cards') }}">
                    <img src="https://images.unsplash.com/photo-1572981779307-38b8cabb2407?w=600&h=400&fit=crop" alt="Digital vs paper cards" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-full">Comparison</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 19, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-visiting-card-vs-paper-cards') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital vs Paper Business Cards: Which is Better?</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Comprehensive comparison to help you choose the right option.</p>
                    <a href="{{ route('blog.digital-visiting-card-vs-paper-cards') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-visiting-card-india') }}">
                    <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=400&fit=crop" alt="Digital visiting card India" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 text-xs font-medium rounded-full">India</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 15, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-visiting-card-india') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital Visiting Card India: Complete Guide 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Everything Indian professionals need to know about digital cards.</p>
                    <a href="{{ route('blog.digital-visiting-card-india') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Technology Section -->
<section class="py-16 lg:py-20 bg-gray-50 dark:bg-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Technology & Innovation</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.nfc-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600&h=400&fit=crop" alt="NFC business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full">NFC</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 14, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.nfc-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">NFC Business Card: Complete Guide 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Tap and share - the future of contactless professional networking.</p>
                    <a href="{{ route('blog.nfc-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.virtual-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop" alt="Virtual business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full">Virtual</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 13, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.virtual-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Virtual Business Card: The Future of Professional Networking</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Discover how virtual cards are transforming professional networking.</p>
                    <a href="{{ route('blog.virtual-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.contactless-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=600&h=400&fit=crop" alt="Contactless business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Contactless</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 12, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.contactless-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Contactless Business Card Guide</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Safe, hygienic, and modern professional card sharing solution.</p>
                    <a href="{{ route('blog.contactless-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Industry-Specific -->
<section class="py-16 lg:py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Industry-Specific Solutions</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-card-for-real-estate') }}">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&h=400&fit=crop" alt="Digital card for real estate" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full">Real Estate</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 11, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-card-for-real-estate') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital Business Card for Real Estate Agents</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Perfect digital cards for property agents and brokers.</p>
                    <a href="{{ route('blog.digital-card-for-real-estate') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-card-for-doctors') }}">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600&h=400&fit=crop" alt="Digital card for doctors" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 text-xs font-medium rounded-full">Healthcare</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 10, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-card-for-doctors') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital Business Card for Healthcare Professionals</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Modern networking solution for doctors and medical professionals.</p>
                    <a href="{{ route('blog.digital-card-for-doctors') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-card-for-sales') }}">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&h=400&fit=crop" alt="Digital card for sales" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Sales</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">March 9, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-card-for-sales') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital Business Card for Sales Professionals</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Close more deals with smart digital networking for sales teams.</p>
                    <a href="{{ route('blog.digital-card-for-sales') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- More Articles -->
<section class="py-16 lg:py-20 bg-gray-50 dark:bg-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">More Helpful Articles</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.professional-branding') }}">
                    <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=400&fit=crop" alt="Professional branding" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full">Branding</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 28, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.professional-branding') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">How Digital Cards Enhance Professional Branding</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Elevate your professional image with digital business cards.</p>
                    <a href="{{ route('blog.professional-branding') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.networking-tips') }}">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&h=400&fit=crop" alt="Networking tips" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 text-xs font-medium rounded-full">Networking</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 20, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.networking-tips') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">5 Networking Tips Using Digital Business Cards</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Proven strategies for networking events and conferences.</p>
                    <a href="{{ route('blog.networking-tips') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.save-environment') }}">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600&h=400&fit=crop" alt="Eco-friendly business" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 text-xs font-medium rounded-full">Sustainability</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 15, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.save-environment') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Why Switching to Digital Cards Saves the Environment</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Go green with paperless digital business cards.</p>
                    <a href="{{ route('blog.save-environment') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.online-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Online business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full">Online</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 14, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.online-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Online Business Card: Create Yours in 2026</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Create professional online business cards instantly.</p>
                    <a href="{{ route('blog.online-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.mobile-business-card') }}">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&h=400&fit=crop" alt="Mobile business card" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-full">Mobile</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 13, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.mobile-business-card') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Mobile Business Card: Network from Your Phone</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Everything you need to know about mobile business cards.</p>
                    <a href="{{ route('blog.mobile-business-card') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>

            <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                <a href="{{ route('blog.digital-card-for-freelancers') }}">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&h=400&fit=crop" alt="Digital card for freelancers" class="w-full h-48 object-cover" loading="lazy">
                </a>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 text-xs font-medium rounded-full">Freelancers</span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm">Feb 12, 2026</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route('blog.digital-card-for-freelancers') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Digital Business Card for Freelancers</a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Perfect networking solution for independent professionals.</p>
                    <a href="{{ route('blog.digital-card-for-freelancers') }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Read More →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- View All Link -->
<section class="py-12 bg-gray-50 dark:bg-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-gray-600 dark:text-gray-300 mb-4">Showing 24 of 50+ articles</p>
        <p class="text-gray-500 dark:text-gray-400">More articles coming soon on: LinkedIn integration, Email signatures, Conference tips, Video cards, Portfolio cards, and more!</p>
    </div>
</section>

<section class="py-16 gradient-primary">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Create Your Digital Business Card?</h2>
        <p class="text-indigo-100 mb-8">Join 15,000+ professionals who have upgraded their networking.</p>
        <a href="{{ route('register') }}" class="inline-flex items-center gap-3 bg-white text-indigo-600 font-bold text-lg px-10 py-4 rounded-2xl hover:shadow-2xl hover:shadow-white/25 transition-all">
            Get Started Free
        </a>
    </div>
</section>
@endsection
