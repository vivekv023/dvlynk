@extends('layouts.website')

@section('meta_title', 'Mobile Business Card: Network from Your Phone | DigitalVCard')
@section('meta_description', 'Discover mobile business cards that let you network directly from your phone. Learn how to create and share digital cards using your smartphone.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Guide</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Mobile Business Card: Network from Your Phone</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>7 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=1200&h=600&fit=crop" alt="Mobile business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Your smartphone is your most powerful networking tool. Learn how mobile business cards let you share your professional information instantly, anywhere, anytime.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Mobile Business Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A mobile business card is a digital card optimized for smartphone viewing and sharing. It lives on your phone and can be shared via QR code, direct link, WhatsApp, or NFC - all from your mobile device.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Benefits of Mobile Business Cards</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li><strong>Always with You</strong> - Your card is in your pocket</li>
                <li><strong>Instant Sharing</strong> - Share in seconds via any app</li>
                <li><strong>Real-Time Updates</strong> - Edit on the go</li>
                <li><strong>QR Code Ready</strong> - Display on your phone screen</li>
                <li><strong>WhatsApp Sharing</strong> - Send directly to contacts</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">How to Share Mobile Business Card</h2>
            <ol class="list-decimal pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-3">
                <li><strong>QR Code</strong> - Show on your phone screen to be scanned</li>
                <li><strong>WhatsApp</strong> - Send directly to contacts</li>
                <li><strong>SMS</strong> - Share via text message</li>
                <li><strong>Email</strong> - Include in your signature</li>
                <li><strong>Social Media</strong> - Share on LinkedIn, Instagram</li>
            </ol>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Best Practices</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Save your QR code as image on phone</li>
                <li>Add to phone's widget for quick access</li>
                <li>Include in email signature</li>
                <li>Share on all social media bios</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Can I create mobile business card on iPhone?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Yes! Most digital card platforms work on both iPhone and Android. You can create and manage your card from any smartphone.</p>

            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">How do I share my card from phone?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Simply open your digital card app, show your QR code, or tap share to send via WhatsApp, SMS, or email.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Start Networking from Your Phone</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your mobile business card and network smarter!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
