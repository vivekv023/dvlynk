@extends('layouts.website')

@section('title', 'GDPR Compliance - DigitalVCard')

@section('content')
<div class="py-12 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">GDPR Compliance</h1>
            
            <div class="prose prose-gray max-w-none">
                <p class="text-gray-500 text-sm mb-6">Last updated: {{ now()->format('F d, Y') }}</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">1. Introduction</h2>
                <p class="text-gray-600 mb-4">DigitalVCard is committed to protecting the personal data of all users in accordance with the General Data Protection Regulation (GDPR). This page outlines our compliance measures and your rights under GDPR.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">2. Data Controller</h2>
                <p class="text-gray-600 mb-2">DigitalVCard acts as the data controller for personal data collected through our platform. Contact details:</p>
                <p class="text-gray-600"><strong>Email:</strong> privacy@digitalvcard.com</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">3. Your GDPR Rights</h2>
                <p class="text-gray-600 mb-4">As a user, you have the following rights regarding your personal data:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4 space-y-2">
                    <li><strong>Right to Access:</strong> Request copies of your personal data</li>
                    <li><strong>Right to Rectification:</strong> Correct inaccurate or incomplete data</li>
                    <li><strong>Right to Erasure:</strong> Request deletion of your personal data</li>
                    <li><strong>Right to Restrict Processing:</strong> Limit how we use your data</li>
                    <li><strong>Right to Data Portability:</strong> Transfer data to another organization</li>
                    <li><strong>Right to Object:</strong> Object to our processing of your data</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">4. Data We Collect</h2>
                <p class="text-gray-600 mb-4">We collect and process the following categories of personal data:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li><strong>Identity Data:</strong> Name, username, profile photo</li>
                    <li><strong>Contact Data:</strong> Email address, phone number, physical address</li>
                    <li><strong>Financial Data:</strong> Payment information (processed by Stripe/Razorpay)</li>
                    <li><strong>Technical Data:</strong> IP address, browser type, device information</li>
                    <li><strong>Usage Data:</strong> How you interact with our platform</li>
                    <li><strong>Marketing Data:</strong> Your preferences for receiving marketing communications</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">5. Legal Basis for Processing</h2>
                <p class="text-gray-600 mb-4">We process your personal data based on the following legal grounds:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li><strong>Contract:</strong> Processing necessary to provide our services to you</li>
                    <li><strong>Consent:</strong> Where you have given explicit consent</li>
                    <li><strong>Legitimate Interests:</strong> Where processing is necessary for our legitimate interests</li>
                    <li><strong>Legal Obligation:</strong> Where we need to comply with legal requirements</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">6. Data Retention</h2>
                <p class="text-gray-600 mb-6">We will retain your personal data only for as long as necessary to fulfill the purposes for which it was collected, including to satisfy legal, accounting, or reporting requirements.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">7. Data Security</h2>
                <p class="text-gray-600 mb-6">We implement appropriate technical and organizational security measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">8. Data Breach Notification</h2>
                <p class="text-gray-600 mb-6">In the event of a data breach that affects your rights, we will notify the relevant supervisory authority within 72 hours and inform affected users directly if the breach is likely to result in high risk to their rights.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">9. International Transfers</h2>
                <p class="text-gray-600 mb-6">Where we transfer personal data outside the EEA, we ensure appropriate safeguards are in place, such as Standard Contractual Clauses or adequacy decisions.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">10. Supervisory Authority</h2>
                <p class="text-gray-600 mb-6">You have the right to lodge a complaint with a supervisory authority if you believe our processing of your personal data violates GDPR.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">11. Contact for GDPR Requests</h2>
                <p class="text-gray-600 mb-2">To exercise any of your GDPR rights or for data protection inquiries:</p>
                <p class="text-gray-600"><strong>Email:</strong> gdpr@digitalvcard.com</p>
                <p class="text-gray-600"><strong>Subject Line:</strong> GDPR Request</p>
                <p class="text-gray-600 mt-2">We will respond to your request within 30 days.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">12. Related Policies</h2>
                <ul class="list-disc pl-6 text-gray-600 space-y-2">
                    <li><a href="{{ route('legal.privacy') }}" class="text-indigo-600 hover:underline">Privacy Policy</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="text-indigo-600 hover:underline">Terms of Service</a></li>
                    <li><a href="{{ route('legal.cookie') }}" class="text-indigo-600 hover:underline">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
