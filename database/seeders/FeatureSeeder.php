<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            // AI Features
            ['name' => 'AI Bio Generator', 'slug' => 'ai-bio-generator', 'description' => 'Generate professional bios from basic info using AI', 'category' => 'ai', 'icon' => 'ai', 'sort_order' => 1],
            ['name' => 'AI Analytics Insights', 'slug' => 'ai-analytics-insights', 'description' => 'Smart insights like "Your card is most viewed on weekends"', 'category' => 'ai', 'icon' => 'chart', 'sort_order' => 2],
            ['name' => 'AI Image Enhancement', 'slug' => 'ai-image-enhancement', 'description' => 'Auto-enhance profile photos with AI', 'category' => 'ai', 'icon' => 'image', 'sort_order' => 3],

            // Card Customization
            ['name' => 'Video Background', 'slug' => 'video-background', 'description' => 'Add intro video to cards', 'category' => 'customization', 'icon' => 'video', 'sort_order' => 10],
            ['name' => 'Custom Fonts', 'slug' => 'custom-fonts', 'description' => 'Upload and use custom fonts', 'category' => 'customization', 'icon' => 'type', 'sort_order' => 11],
            ['name' => 'Animated Elements', 'slug' => 'animated-elements', 'description' => 'Add subtle animations on card', 'category' => 'customization', 'icon' => 'animation', 'sort_order' => 12],
            ['name' => 'Color Picker', 'slug' => 'color-picker', 'description' => 'Full color customization beyond themes', 'category' => 'customization', 'icon' => 'palette', 'sort_order' => 13],

            // E-Commerce
            ['name' => 'Product Showcase', 'slug' => 'product-showcase', 'description' => 'Display products with prices', 'category' => 'ecommerce', 'icon' => 'shopping-bag', 'sort_order' => 20],
            ['name' => 'Stripe Payments', 'slug' => 'stripe-payments', 'description' => 'Accept payments via Stripe', 'category' => 'ecommerce', 'icon' => 'credit-card', 'sort_order' => 21],
            ['name' => 'Razorpay Payments', 'slug' => 'razorpay-payments', 'description' => 'Accept payments via Razorpay', 'category' => 'ecommerce', 'icon' => 'credit-card', 'sort_order' => 22],
            ['name' => 'Invoice Generation', 'slug' => 'invoice-generation', 'description' => 'Auto-generate invoices', 'category' => 'ecommerce', 'icon' => 'file-text', 'sort_order' => 23],
            ['name' => 'Quote Request System', 'slug' => 'quote-request', 'description' => 'Allow customers to request quotes', 'category' => 'ecommerce', 'icon' => 'file', 'sort_order' => 24],

            // CRM
            ['name' => 'Lead Management', 'slug' => 'lead-management', 'description' => 'Basic lead collection and management', 'category' => 'crm', 'icon' => 'users', 'sort_order' => 30],
            ['name' => 'Lead Scoring', 'slug' => 'lead-scoring', 'description' => 'Auto-score leads based on engagement', 'category' => 'crm', 'icon' => 'star', 'sort_order' => 31],
            ['name' => 'Lead Follow-up Reminders', 'slug' => 'lead-reminders', 'description' => 'Email reminders to follow up', 'category' => 'crm', 'icon' => 'bell', 'sort_order' => 32],
            ['name' => 'Export to CSV/Excel', 'slug' => 'export-csv', 'description' => 'Export leads to CSV or Excel', 'category' => 'crm', 'icon' => 'download', 'sort_order' => 33],
            ['name' => 'HubSpot Integration', 'slug' => 'hubspot-integration', 'description' => 'Sync leads with HubSpot CRM', 'category' => 'crm', 'icon' => 'link', 'sort_order' => 34],
            ['name' => 'Salesforce Integration', 'slug' => 'salesforce-integration', 'description' => 'Sync leads with Salesforce CRM', 'category' => 'crm', 'icon' => 'link', 'sort_order' => 35],
            ['name' => 'Pipedrive Integration', 'slug' => 'pipedrive-integration', 'description' => 'Sync leads with Pipedrive CRM', 'category' => 'crm', 'icon' => 'link', 'sort_order' => 36],

            // Communication
            ['name' => 'WhatsApp Business', 'slug' => 'whatsapp-business', 'description' => 'Direct WhatsApp messaging', 'category' => 'communication', 'icon' => 'message-circle', 'sort_order' => 40],
            ['name' => 'Video Call Booking', 'slug' => 'video-call-booking', 'description' => 'Calendly integration for booking', 'category' => 'communication', 'icon' => 'video', 'sort_order' => 41],
            ['name' => 'In-app Messaging', 'slug' => 'inapp-messaging', 'description' => 'Chat between visitor and card owner', 'category' => 'communication', 'icon' => 'message-square', 'sort_order' => 42],
            ['name' => 'SMS Notifications', 'slug' => 'sms-notifications', 'description' => 'Get SMS for new leads', 'category' => 'communication', 'icon' => 'smartphone', 'sort_order' => 43],

            // Marketing
            ['name' => 'Custom QR Codes', 'slug' => 'custom-qr-codes', 'description' => 'Brand your QR codes', 'category' => 'marketing', 'icon' => 'qr-code', 'sort_order' => 50],
            ['name' => 'Facebook Pixel', 'slug' => 'facebook-pixel', 'description' => 'Track conversions with Facebook Pixel', 'category' => 'marketing', 'icon' => 'facebook', 'sort_order' => 51],
            ['name' => 'Google Analytics', 'slug' => 'google-analytics', 'description' => 'Track with Google Analytics', 'category' => 'marketing', 'icon' => 'bar-chart', 'sort_order' => 52],
            ['name' => 'SEO Optimization', 'slug' => 'seo-optimization', 'description' => 'SEO optimized card pages', 'category' => 'marketing', 'icon' => 'search', 'sort_order' => 53],
            ['name' => 'Mailchimp Integration', 'slug' => 'mailchimp', 'description' => 'Email marketing integration', 'category' => 'marketing', 'icon' => 'mail', 'sort_order' => 54],

            // Mobile & PWA
            ['name' => 'PWA Support', 'slug' => 'pwa-support', 'description' => 'Progressive Web App installable on mobile', 'category' => 'mobile', 'icon' => 'smartphone', 'sort_order' => 60],
            ['name' => 'Mobile App SDK', 'slug' => 'mobile-app-sdk', 'description' => 'Native mobile app SDK', 'category' => 'mobile', 'icon' => 'package', 'sort_order' => 61],

            // Security
            ['name' => 'Password Protection', 'slug' => 'password-protection', 'description' => 'Password protected cards', 'category' => 'security', 'icon' => 'lock', 'sort_order' => 70],
            ['name' => 'View Access Logs', 'slug' => 'access-logs', 'description' => 'Track who viewed your card', 'category' => 'security', 'icon' => 'eye', 'sort_order' => 71],
            ['name' => 'GDPR Tools', 'slug' => 'gdpr-tools', 'description' => 'Data export/deletion for GDPR', 'category' => 'security', 'icon' => 'shield', 'sort_order' => 72],
            ['name' => 'Two-Factor Authentication', 'slug' => 'two-factor-auth', 'description' => 'Secure your account with 2FA', 'category' => 'security', 'icon' => 'shield-check', 'sort_order' => 73],

            // Developer
            ['name' => 'Webhooks', 'slug' => 'webhooks', 'description' => 'Notify external services', 'category' => 'developer', 'icon' => 'webhook', 'sort_order' => 80],
            ['name' => 'Zapier Integration', 'slug' => 'zapier-integration', 'description' => 'Connect with 5000+ apps', 'category' => 'developer', 'icon' => 'zap', 'sort_order' => 81],
            ['name' => 'Public API Access', 'slug' => 'public-api', 'description' => 'Full API access for developers', 'category' => 'developer', 'icon' => 'code', 'sort_order' => 82],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(['slug' => $feature['slug']], $feature);
        }

        // Assign features to plans
        $freePlan = Plan::where('slug', 'free')->first();
        $proPlan = Plan::where('slug', 'pro')->first();
        $businessPlan = Plan::where('slug', 'business')->first();

        // Free Plan - Basic features only
        $freeFeatures = [
            'ai-bio-generator', 'ai-analytics-insights',
            'lead-management', 'lead-scoring',
            'whatsapp-business', 'video-call-booking',
            'custom-qr-codes', 'pwa-support', 'password-protection',
            'access-logs',
            'google-analytics', 'facebook-pixel',
        ];

        // Pro Plan - Most features
        $proFeatures = array_column($features, 'slug');

        // Business Plan - All features with unlimited limits
        $businessFeatures = array_column($features, 'slug');

        // Attach features to plans (using sync to avoid duplicates)
        if ($freePlan) {
            $freeFeatureIds = Feature::whereIn('slug', $freeFeatures)->pluck('id')->toArray();
            $freePlan->features()->sync(array_fill_keys($freeFeatureIds, ['is_enabled' => true, 'limit' => null]));
        }

        if ($proPlan) {
            $proFeatureIds = Feature::whereIn('slug', $proFeatures)->pluck('id')->toArray();
            $proPlan->features()->sync(array_fill_keys($proFeatureIds, ['is_enabled' => true, 'limit' => null]));
        }

        if ($businessPlan) {
            $businessFeatureIds = Feature::whereIn('slug', $businessFeatures)->pluck('id')->toArray();
            $businessPlan->features()->sync(array_fill_keys($businessFeatureIds, ['is_enabled' => true, 'limit' => null]));
        }
    }
}
