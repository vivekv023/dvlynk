@extends('layouts.website')

@section('title', 'Terms of Service - DigitalVCard')

@section('content')
<div class="py-12 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Terms of Service</h1>
            
            <div class="prose prose-gray max-w-none">
                <p class="text-gray-500 text-sm mb-6">Last updated: {{ now()->format('F d, Y') }}</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">1. Acceptance of Terms</h2>
                <p class="text-gray-600 mb-6">By accessing and using DigitalVCard, you accept and agree to be bound by the terms and provisions of this agreement. If you do not agree to abide by these terms, please do not use this service.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">2. Description of Service</h2>
                <p class="text-gray-600 mb-6">DigitalVCard provides a platform for creating and managing digital business cards. We reserve the right to modify, suspend, or discontinue any part of the service at any time.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">3. User Accounts</h2>
                <p class="text-gray-600 mb-4">To access certain features, you must create an account. You are responsible for:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>Maintaining the confidentiality of your login credentials</li>
                    <li>All activities that occur under your account</li>
                    <li>Notifying us immediately of any unauthorized use</li>
                    <li>Providing accurate and complete information</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">4. Acceptable Use</h2>
                <p class="text-gray-600 mb-4">You agree not to use the service to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li>Violate any applicable laws or regulations</li>
                    <li>Infringe on intellectual property rights</li>
                    <li>Distribute malware or harmful code</li>
                    <li>Harass, abuse, or harm other users</li>
                    <li>Send spam or unsolicited communications</li>
                    <li>Impersonate others falsely</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">5. Intellectual Property</h2>
                <p class="text-gray-600 mb-6">You retain ownership of content you create. By uploading content, you grant us a license to use, store, and display it to provide the service.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">6. Payment Terms</h2>
                <p class="text-gray-600 mb-6">Subscription fees are billed in advance. You can cancel your subscription at any time, and the cancellation will take effect at the end of the current billing period.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">7. Limitation of Liability</h2>
                <p class="text-gray-600 mb-6">To the maximum extent permitted by law, DigitalVCard shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of the service.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">8. Changes to Terms</h2>
                <p class="text-gray-600 mb-6">We reserve the right to modify these terms at any time. We will notify users of significant changes via email or prominent notice on the service.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">9. Termination</h2>
                <p class="text-gray-600 mb-6">We may terminate or suspend your account immediately, without prior notice, for any breach of these Terms of Service.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">10. Governing Law</h2>
                <p class="text-gray-600 mb-6">These Terms shall be governed by and construed in accordance with the laws, without regard to its conflict of law provisions.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">11. Contact</h2>
                <p class="text-gray-600 mb-2">For questions about these Terms, please contact us at:</p>
                <p class="text-gray-600">Email: legal@digitalvcard.com</p>
            </div>
        </div>
    </div>
</div>
@endsection
