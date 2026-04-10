@extends('layouts.website')

@section('meta_title', 'Mini Website vs Business Card: What\'s Better? | DigitalVCard')
@section('meta_description', 'Compare mini websites and business cards. Learn which option is better for your professional networking needs in 2026.')

@section('content')
<article class="py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-sm font-semibold rounded-full mb-4">Comparison</span>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Mini Website vs Business Card: What's Better?</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                <span>April 1, 2026</span>
                <span>•</span>
                <span>8 min read</span>
            </div>
        </header>

        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&h=600&fit=crop" alt="Mini website vs business card" class="w-full h-80 object-cover rounded-2xl mb-12" loading="lazy">

        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Should you invest in a mini website or stick with digital business cards? This comprehensive comparison will help you make the right choice for your professional needs.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Mini Website?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A mini website is a compact, single-page website that showcases your business, portfolio, or professional profile. It's more detailed than a business card but simpler than a full website.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">What is a Digital Business Card?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">A digital business card is a digital version of your traditional business card. It contains essential contact information and can be shared via QR code or link.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Key Differences</h2>
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full border border-gray-300 dark:border-gray-700 rounded-lg">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th class="px-4 py-2 text-left">Feature</th>
                            <th class="px-4 py-2 text-left">Mini Website</th>
                            <th class="px-4 py-2 text-left">Digital Card</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td class="border px-4 py-2">Setup Time</td><td class="border px-4 py-2">Hours</td><td class="border px-4 py-2">Minutes</td></tr>
                        <tr><td class="border px-4 py-2">Cost</td><td class="border px-4 py-2">Higher</td><td class="border px-4 py-2">Lower/Free</td></tr>
                        <tr><td class="border px-4 py-2">Content</td><td class="border px-4 py-2">Extensive</td><td class="border px-4 py-2">Concise</td></tr>
                        <tr><td class="border px-4 py-2">Updates</td><td class="border px-4 py-2">Moderate</td><td class="border px-4 py-2">Easy</td></tr>
                        <tr><td class="border px-4 py-2">Best For</td><td class="border px-4 py-2">Showcasing Work</td><td class="border px-4 py-2">Quick Sharing</td></tr>
                    </tbody>
                </table>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">When to Choose Mini Website</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>You need to showcase extensive portfolio</li>
                <li>Detailed service information required</li>
                <li>Blog or content marketing needed</li>
                <li>Full control over design needed</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">When to Choose Digital Business Card</h2>
            <ul class="list-disc pl-6 mb-6 text-gray-600 dark:text-gray-300 space-y-2">
                <li>Quick, easy networking</li>
                <li>Simple contact sharing</li>
                <li>Limited budget</li>
                <li>Fast setup needed</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Can You Use Both?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Absolutely! Many professionals use both - digital business cards for quick networking and mini websites for detailed showcases. You can link your digital card to your mini website for maximum impact.</p>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Frequently Asked Questions</h2>
            
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Which is more professional?</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Both can be professional when well-designed. Digital cards are modern and efficient; mini websites show more depth and expertise.</p>

            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 my-8">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Ready to Get Started?</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Create your digital business card or explore mini website options today!</p>
                <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">Create Free Card</a>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('blog') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300">← Back to Blog</a>
        </div>
    </div>
</article>
@endsection
