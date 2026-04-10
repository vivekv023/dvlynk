@extends('layouts.website')

@section('title', 'Privacy Policy - DigitalVCard')

@section('content')
<div class="py-12 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Privacy Policy</h1>
            
            <div class="prose prose-gray max-w-none">
                <p class="text-gray-500 text-sm mb-6">Last updated: {{ now()->format('F d, Y') }}</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">1. Information We Collect</h2>
                <p class="text-gray-600 mb-4">We collect information you provide directly to us, including:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>Account information (name, email address, password)</li>
                    <li>Profile information (photo, bio, company details)</li>
                    <li>Contact information (phone number, address)</li>
                    <li>Payment information (processed securely through payment providers)</li>
                    <li>Content you create (business card designs, images, text)</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">2. How We Use Your Information</h2>
                <p class="text-gray-600 mb-4">We use the information we collect to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>Provide, maintain, and improve our services</li>
                    <li>Process transactions and send related information</li>
                    <li>Send you technical notices, updates, and support messages</li>
                    <li>Respond to your comments, questions, and requests</li>
                    <li>Analyze usage patterns to improve user experience</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">3. Information Sharing</h2>
                <p class="text-gray-600 mb-4">We do not sell, trade, or otherwise transfer your personal information to third parties except:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>With your explicit consent</li>
                    <li>To comply with legal obligations</li>
                    <li>To protect our rights, privacy, safety, or property</li>
                    <li>In connection with a merger, acquisition, or sale of assets</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">4. Data Security</h2>
                <p class="text-gray-600 mb-6">We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">5. Your Rights</h2>
                <p class="text-gray-600 mb-4">Under GDPR, you have the right to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>Access your personal data</li>
                    <li>Rectify inaccurate personal data</li>
                    <li>Request erasure of your personal data</li>
                    <li>Restrict processing of your personal data</li>
                    <li>Data portability</li>
                    <li>Object to processing</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">6. Cookies and Tracking</h2>
                <p class="text-gray-600 mb-4">We use cookies and similar tracking technologies. For detailed information, please see our <a href="{{ route('legal.cookie') }}" class="text-indigo-600 hover:underline">Cookie Policy</a>.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">7. Contact Us</h2>
                <p class="text-gray-600 mb-2">If you have any questions about this Privacy Policy, please contact us at:</p>
                <p class="text-gray-600">Email: privacy@digitalvcard.com</p>
            </div>
        </div>
    </div>
</div>
@endsection
