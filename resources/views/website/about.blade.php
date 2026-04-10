@extends('layouts.website')

@section('meta_title', 'About DigitalVCard - Digital Business Card Platform')
@section('meta_description', 'Learn about DigitalVCard - our mission to revolutionize professional networking with digital business cards. Trusted by 15,000+ professionals worldwide.')

@section('schema')
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "AboutPage",
    "mainEntity": {
        "@type": "Organization",
        "name": "DigitalVCard",
        "url": "{{ url('/') }}/",
        "logo": "{{ url('/') }}/images/logo.png",
        "description": "DigitalVCard is a leading digital business card platform that enables professionals to create, share, and manage their contact information digitally.",
        "foundingDate": "2023",
        "numberOfEmployees": "10-50",
        "sameAs": [
            "https://twitter.com/DigitalVCard",
            "https://linkedin.com/company/digitalvcard",
            "https://instagram.com/digitalvcard"
        ]
    }
}
</script>
@endverbatim
@endsection

@section('content')
<section class="py-20 lg:py-28 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">About DigitalVCard</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">Empowering professionals with modern digital business card solutions since 2023.</p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Our Mission</h2>
                <p class="text-gray-600 dark:text-gray-300 text-lg mb-6">At DigitalVCard, our mission is to transform how professionals connect and share their contact information. We believe in making networking easier, more efficient, and environmentally friendly.</p>
                <p class="text-gray-600 dark:text-gray-300 text-lg mb-6">Traditional paper business cards are wasteful, often lost, and impossible to update. We've created a digital solution that works for everyone - from freelancers to enterprise teams.</p>
                <div class="grid grid-cols-3 gap-6 mt-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-indigo-600 dark:text-indigo-400">15K+</div>
                        <div class="text-gray-500 dark:text-gray-400 text-sm mt-1">Active Users</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-indigo-600 dark:text-indigo-400">50K+</div>
                        <div class="text-gray-500 dark:text-gray-400 text-sm mt-1">Cards Created</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-indigo-600 dark:text-indigo-400">100+</div>
                        <div class="text-gray-500 dark:text-gray-400 text-sm mt-1">Countries</div>
                    </div>
                </div>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=400&fit=crop" alt="DigitalVCard team collaborating on digital business card platform" class="rounded-2xl shadow-2xl" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50 dark:bg-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Our Core Values</h2>
            <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">These principles guide everything we do at DigitalVCard.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 gradient-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Innovation</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Continuously improving our platform with cutting-edge technology.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Security</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Your data security is our top priority with enterprise-grade protection.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Sustainability</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Reducing paper waste through digital solutions.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Community</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Building tools that bring professionals together.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 gradient-primary">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Join Us?</h2>
        <p class="text-indigo-100 mb-8">Create your digital business card today and be part of the future of networking.</p>
        <a href="{{ route('register') }}" class="inline-flex items-center gap-3 bg-white text-indigo-600 font-bold text-lg px-10 py-4 rounded-2xl hover:shadow-2xl hover:shadow-white/25 transition-all">
            Get Started Free
        </a>
    </div>
</section>
@endsection
