@extends('layouts.website')

@section('title', 'Cookie Policy - DigitalVCard')

@section('content')
<div class="py-12 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Cookie Policy</h1>
            
            <div class="prose prose-gray max-w-none">
                <p class="text-gray-500 text-sm mb-6">Last updated: {{ now()->format('F d, Y') }}</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">1. What Are Cookies</h2>
                <p class="text-gray-600 mb-4">Cookies are small text files that are stored on your device when you visit a website. They help websites remember your preferences and improve your browsing experience.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">2. Types of Cookies We Use</h2>
                
                <h3 class="text-lg font-medium text-gray-900 mt-6 mb-2">Essential Cookies</h3>
                <p class="text-gray-600 mb-4">These cookies are necessary for the website to function properly. They enable core functionality such as security, network management, and accessibility.</p>
                
                <h3 class="text-lg font-medium text-gray-900 mt-6 mb-2">Performance Cookies</h3>
                <p class="text-gray-600 mb-4">These cookies collect information about how visitors use our website, such as which pages are most frequently visited. This data helps us improve our service.</p>
                
                <h3 class="text-lg font-medium text-gray-900 mt-6 mb-2">Functionality Cookies</h3>
                <p class="text-gray-600 mb-6">These cookies allow the website to remember choices you make and provide enhanced, personalized features.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">3. Third-Party Cookies</h2>
                <p class="text-gray-600 mb-4">Some cookies are placed by third-party services that appear on our pages. We use:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                    <li><strong>Analytics:</strong> Google Analytics to understand how visitors use our site</li>
                    <li><strong>Payment Processing:</strong> Stripe/Razorpay for secure payment handling</li>
                    <li><strong>Marketing:</strong> Facebook Pixel and other marketing tools (if enabled)</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">4. Cookie Table</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Cookie Name</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Purpose</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Duration</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600 font-mono">session_id</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Maintain user session</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Session</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600 font-mono">_ga</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Google Analytics</td>
                                <td class="px-4 py-3 text-sm text-gray-600">2 years</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600 font-mono">_gid</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Google Analytics</td>
                                <td class="px-4 py-3 text-sm text-gray-600">24 hours</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600 font-mono">csrf_token</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Security protection</td>
                                <td class="px-4 py-3 text-sm text-gray-600">Session</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">5. Managing Cookies</h2>
                <p class="text-gray-600 mb-4">You can control and/or delete cookies as you wish. You can delete all cookies that are already on your computer and you can set most browsers to prevent them from being placed.</p>

                <h2 class="text-xl font-semibold text-gray-900 mt-8 mb-4">6. Contact</h2>
                <p class="text-gray-600">For questions about our use of cookies, please contact us at: <strong>privacy@digitalvcard.com</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection
