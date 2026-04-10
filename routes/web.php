<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PublicCardController;
use App\Http\Controllers\PaymentLinkController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\AiBioController;
use App\Http\Controllers\AiSettingsController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\Admin\ReferralManagementController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AdController;

Route::get('/', function () {
    $testimonials = \App\Models\Testimonial::active()->ordered()->get();
    $plans = \App\Models\Plan::active()->orderBy('price')->get();
    $features = \App\Models\Feature::active()->orderBy('sort_order')->get()->groupBy('category');
    $activeTopOffer = \App\Models\ReferralOffer::active()->forLanding()->ordered()->first();
    return view('website.welcome', compact('testimonials', 'plans', 'features', 'activeTopOffer'));
})->name('home');

// Legal Pages
Route::get('/privacy-policy', function () {
    return view('website.legal.privacy');
})->name('legal.privacy');

Route::get('/terms-of-service', function () {
    return view('website.legal.terms');
})->name('legal.terms');

Route::get('/cookie-policy', function () {
    return view('website.legal.cookie');
})->name('legal.cookie');

Route::get('/gdpr', function () {
    return view('website.legal.gdpr');
})->name('legal.gdpr');

// About Page
Route::get('/about', function () {
    return view('website.about');
})->name('about');

// Contact Page
Route::get('/contact', function () {
    return view('website.contact');
})->name('contact');

// Blog Pages
Route::get('/blog', function () {
    return view('website.blog.index');
})->name('blog');

Route::get('/blog/digital-visiting-card-guide', function () {
    return view('website.blog.digital-visiting-card-guide');
})->name('blog.digital-visiting-card-guide');

Route::get('/blog/digital-vs-paper-cards', function () {
    return view('website.blog.digital-vs-paper-cards');
})->name('blog.digital-vs-paper-cards');

Route::get('/blog/qr-code-tips', function () {
    return view('website.blog.qr-code-tips');
})->name('blog.qr-code-tips');

Route::get('/blog/professional-branding', function () {
    return view('website.blog.professional-branding');
})->name('blog.professional-branding');

Route::get('/blog/networking-tips', function () {
    return view('website.blog.networking-tips');
})->name('blog.networking-tips');

Route::get('/blog/save-environment', function () {
    return view('website.blog.save-environment');
})->name('blog.save-environment');

Route::get('/blog/create-digital-business-card', function () {
    return view('website.blog.create-digital-business-card');
})->name('blog.create-digital-business-card');

Route::get('/blog/digital-visiting-card-vs-paper-cards', function () {
    return view('website.blog.digital-visiting-card-vs-paper-cards');
})->name('blog.digital-visiting-card-vs-paper-cards');

Route::get('/blog/qr-code-business-cards', function () {
    return view('website.blog.qr-code-business-cards');
})->name('blog.qr-code-business-cards');

Route::get('/blog/free-digital-business-card', function () {
    return view('website.blog.free-digital-business-card');
})->name('blog.free-digital-business-card');

Route::get('/blog/best-digital-business-card-app', function () {
    return view('website.blog.best-digital-business-card-app');
})->name('blog.best-digital-business-card-app');

Route::get('/blog/digital-visiting-card-india', function () {
    return view('website.blog.digital-visiting-card-india');
})->name('blog.digital-visiting-card-india');

Route::get('/blog/virtual-business-card', function () {
    return view('website.blog.virtual-business-card');
})->name('blog.virtual-business-card');

Route::get('/blog/nfc-business-card', function () {
    return view('website.blog.nfc-business-card');
})->name('blog.nfc-business-card');

Route::get('/blog/online-business-card', function () {
    return view('website.blog.online-business-card');
})->name('blog.online-business-card');

Route::get('/blog/mobile-business-card', function () {
    return view('website.blog.mobile-business-card');
})->name('blog.mobile-business-card');

Route::get('/blog/paperless-business-card', function () {
    return view('website.blog.paperless-business-card');
})->name('blog.paperless-business-card');

Route::get('/blog/professional-digital-card', function () {
    return view('website.blog.professional-digital-card');
})->name('blog.professional-digital-card');

Route::get('/blog/mini-website-business-card', function () {
    return view('website.blog.mini-website-business-card');
})->name('blog.mini-website-business-card');

Route::get('/blog/qr-code-generator-business-card', function () {
    return view('website.blog.qr-code-generator-business-card');
})->name('blog.qr-code-generator-business-card');

Route::get('/blog/digital-card-share', function () {
    return view('website.blog.digital-card-share');
})->name('blog.digital-card-share');

Route::get('/blog/business-card-qr-code-size', function () {
    return view('website.blog.business-card-qr-code-size');
})->name('blog.business-card-qr-code-size');

Route::get('/blog/digital-card-analytics', function () {
    return view('website.blog.digital-card-analytics');
})->name('blog.digital-card-analytics');

Route::get('/blog/team-digital-cards', function () {
    return view('website.blog.team-digital-cards');
})->name('blog.team-digital-cards');

Route::get('/blog/digital-card-for-real-estate', function () {
    return view('website.blog.digital-card-for-real-estate');
})->name('blog.digital-card-for-real-estate');

Route::get('/blog/digital-card-for-doctors', function () {
    return view('website.blog.digital-card-for-doctors');
})->name('blog.digital-card-for-doctors');

Route::get('/blog/digital-card-for-lawyers', function () {
    return view('website.blog.digital-card-for-lawyers');
})->name('blog.digital-card-for-lawyers');

Route::get('/blog/digital-card-for-sales', function () {
    return view('website.blog.digital-card-for-sales');
})->name('blog.digital-card-for-sales');

Route::get('/blog/digital-card-for-freelancers', function () {
    return view('website.blog.digital-card-for-freelancers');
})->name('blog.digital-card-for-freelancers');

Route::get('/blog/digital-card-for-startups', function () {
    return view('website.blog.digital-card-for-startups');
})->name('blog.digital-card-for-startups');

Route::get('/blog/digital-card-for-recruiters', function () {
    return view('website.blog.digital-card-for-recruiters');
})->name('blog.digital-card-for-recruiters');

Route::get('/blog/business-card-design-tips', function () {
    return view('website.blog.business-card-design-tips');
})->name('blog.business-card-design-tips');

Route::get('/blog/video-business-card', function () {
    return view('website.blog.video-business-card');
})->name('blog.video-business-card');

Route::get('/blog/portfolio-business-card', function () {
    return view('website.blog.portfolio-business-card');
})->name('blog.portfolio-business-card');

Route::get('/blog/linkedin-digital-card', function () {
    return view('website.blog.linkedin-digital-card');
})->name('blog.linkedin-digital-card');

Route::get('/blog/email-signature-digital-card', function () {
    return view('website.blog.email-signature-digital-card');
})->name('blog.email-signature-digital-card');

Route::get('/blog/conference-digital-card', function () {
    return view('website.blog.conference-digital-card');
})->name('blog.conference-digital-card');

Route::get('/blog/networking-event-digital-card', function () {
    return view('website.blog.networking-event-digital-card');
})->name('blog.networking-event-digital-card');

Route::get('/blog/contactless-business-card', function () {
    return view('website.blog.contactless-business-card');
})->name('blog.contactless-business-card');

Route::get('/blog/digital-visiting-card-benefits', function () {
    return view('website.blog.digital-visiting-card-benefits');
})->name('blog.digital-visiting-card-benefits');

Route::get('/blog/digital-card-statistics', function () {
    return view('website.blog.digital-card-statistics');
})->name('blog.digital-card-statistics');

Route::get('/blog/future-of-business-cards', function () {
    return view('website.blog.future-of-business-cards');
})->name('blog.future-of-business-cards');

Route::get('/blog/digital-card-security', function () {
    return view('website.blog.digital-card-security');
})->name('blog.digital-card-security');

Route::get('/blog/custom-qr-code-business-card', function () {
    return view('website.blog.custom-qr-code-business-card');
})->name('blog.custom-qr-code-business-card');

Route::get('/blog/how-to-scan-qr-code', function () {
    return view('website.blog.how-to-scan-qr-code');
})->name('blog.how-to-scan-qr-code');

Route::get('/blog/digital-card-vs-digital-card-app', function () {
    return view('website.blog.digital-card-vs-digital-card-app');
})->name('blog.digital-card-vs-digital-card-app');

Route::get('/blog/single-vs-team-digital-cards', function () {
    return view('website.blog.single-vs-team-digital-cards');
})->name('blog.single-vs-team-digital-cards');

Route::get('/blog/business-card-replacement', function () {
    return view('website.blog.business-card-replacement');
})->name('blog.business-card-replacement');

Route::get('/blog/how-to-share-contact-info', function () {
    return view('website.blog.how-to-share-contact-info');
})->name('blog.how-to-share-contact-info');

Route::get('/blog/digital-card-for-instagram', function () {
    return view('website.blog.digital-card-for-instagram');
})->name('blog.digital-card-for-instagram');

Route::get('/blog/vcard-qr-code', function () {
    return view('website.blog.vcard-qr-code');
})->name('blog.vcard-qr-code');

Route::get('/blog/business-card-with-linktree', function () {
    return view('website.blog.business-card-with-linktree');
})->name('blog.business-card-with-linktree');

Route::get('/blog/digital-card-for-whatsapp', function () {
    return view('website.blog.digital-card-for-whatsapp');
})->name('blog.digital-card-for-whatsapp');

Route::get('/blog/multi-language-digital-card', function () {
    return view('website.blog.multi-language-digital-card');
})->name('blog.multi-language-digital-card');

Route::get('/blog/digital-card-for-facebook', function () {
    return view('website.blog.digital-card-for-facebook');
})->name('blog.digital-card-for-facebook');

// Careers Page (placeholder)
Route::get('/careers', function () {
    return view('website.about');
})->name('careers');

// Product Routes (moved after card routes)

    // AI Routes
    Route::post('/ai/generate-bio', [AiBioController::class, 'generateBio'])->name('ai.generate-bio');
    Route::post('/ai/enhance-bio', [AiBioController::class, 'enhanceBio'])->name('ai.enhance-bio');
    
    // User AI Settings
    Route::post('/user/ai-settings/save', [AiSettingsController::class, 'save'])->name('user.ai-settings.save');
    Route::post('/user/ai-settings/test', [AiSettingsController::class, 'test'])->name('user.ai-settings.test');

// QR Code Routes
Route::post('/qr/preview', [QrCodeController::class, 'preview'])->name('qr.preview');
Route::get('/qr/colors', [QrCodeController::class, 'colors'])->name('qr.colors');
Route::get('/cards/{card}/qr/download', [QrCodeController::class, 'download'])->name('qr.download');
Route::get('/qr/upi', [QrCodeController::class, 'upiPayment'])->name('qr.upi');

// Public Card Routes
Route::get('/card/{slug}', [PublicCardController::class, 'show'])->name('card.show');
Route::get('/card/{slug}/vcard', [PublicCardController::class, 'downloadVcard'])->name('card.vcard');
Route::post('/card/{slug}/lead', [PublicCardController::class, 'submitLead'])->name('card.lead');
Route::get('/card/{slug}/qr', [PublicCardController::class, 'qr'])->name('card.qr');
Route::get('/card/{slug}/qr-image', [PublicCardController::class, 'qrImage'])->name('card.qr-image');
Route::get('/card/{slug}/manifest.json', [PublicCardController::class, 'manifest'])->name('pwa.manifest.card');

// Plans & Subscription
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
Route::get('/docs/plans', function () {
    return view('docs.plans');
})->name('docs.plans');
Route::get('/plans/{plan}', [PlanController::class, 'show'])->name('plans.show');
Route::get('/plans/{plan}/checkout', [PlanController::class, 'checkout'])->name('plans.checkout');
Route::post('/plans/{plan}/upgrade', [PlanController::class, 'processUpgrade'])->name('plans.upgrade');
Route::post('/plans/cancel', [PlanController::class, 'cancel'])->name('plans.cancel');
Route::post('/plans/resume', [PlanController::class, 'resume'])->name('plans.resume');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Card Routes
    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    Route::get('/cards/create', [CardController::class, 'create'])->name('cards.create');
    Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
    
    // Card sub-routes (must be before /cards/{card})
    Route::post('/cards/{card}/toggle', [CardController::class, 'toggle'])->name('cards.toggle');
    Route::post('/cards/{card}/duplicate', [CardController::class, 'duplicate'])->name('cards.duplicate');
    Route::post('/cards/{card}/social-links', [CardController::class, 'updateSocialLinks'])->name('cards.social-links');
    Route::post('/cards/{card}/services', [CardController::class, 'updateServices'])->name('cards.services');
    Route::post('/cards/{card}/portfolios', [CardController::class, 'updatePortfolios'])->name('cards.portfolios');
    Route::post('/cards/{card}/marketing', [CardController::class, 'marketing'])->name('cards.marketing.update');
    Route::post('/cards/{card}/products', [ProductController::class, 'store'])->name('cards.products.store');
    
    // AJAX Routes
    Route::post('/cards/{card}/basic-info', [CardController::class, 'updateBasicInfo'])->name('cards.basic-info');
    Route::post('/cards/{card}/preview-ajax', [CardController::class, 'previewAjax'])->name('cards.preview-ajax');
    Route::post('/cards/{card}/template-preview', [CardController::class, 'templatePreview'])->name('cards.template-preview');
    Route::post('/cards/{card}/template', [CardController::class, 'updateTemplate'])->name('cards.update-template');
    Route::post('/cards/{card}/social-links-ajax', [CardController::class, 'updateSocialLinksAjax'])->name('cards.social-links-ajax');
    Route::post('/cards/{card}/services-ajax', [CardController::class, 'updateServicesAjax'])->name('cards.services-ajax');
    Route::post('/cards/{card}/portfolios-ajax', [CardController::class, 'updatePortfoliosAjax'])->name('cards.portfolios-ajax');
    Route::post('/cards/{card}/marketing-ajax', [CardController::class, 'updateMarketingAjax'])->name('cards.marketing-ajax');
    Route::post('/cards/{card}/settings-ajax', [CardController::class, 'updateCardSettingsAjax'])->name('cards.settings-ajax');
    Route::post('/cards/{card}/qr-settings-ajax', [CardController::class, 'updateQrSettingsAjax'])->name('cards.qr-settings-ajax');
    Route::post('/cards/{card}/color-theme-ajax', [CardController::class, 'updateColorThemeAjax'])->name('cards.color-theme-ajax');
    Route::get('/cards/{card}/data', [CardController::class, 'getCardData'])->name('cards.data');
    Route::get('/cards/{card}/preview-image', [CardController::class, 'getCardPreviewImage'])->name('cards.preview-image');
    
    // Main card routes
    Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');
    Route::get('/cards/{card}/edit', [CardController::class, 'edit'])->name('cards.edit');
    Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
    
    // Payment Links
    Route::get('/payment-links', [PaymentLinkController::class, 'index'])->name('payment-links.index');
    Route::post('/payment-links', [PaymentLinkController::class, 'store'])->name('payment-links.store');
    Route::get('/payment-links/{paymentLink}/edit', [PaymentLinkController::class, 'edit'])->name('payment-links.edit');
    Route::get('/payment-links/{paymentLink}', [PaymentLinkController::class, 'show'])->name('payment-links.show');
    Route::put('/payment-links/{paymentLink}', [PaymentLinkController::class, 'update'])->name('payment-links.update');
    Route::delete('/payment-links/{paymentLink}', [PaymentLinkController::class, 'destroy'])->name('payment-links.destroy');
    Route::post('/payment-links/{paymentLink}/toggle', [PaymentLinkController::class, 'toggle'])->name('payment-links.toggle');
    
    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'status'])->name('appointments.status');
    
    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');
    
    // Invoices - Public Share Route (must be before {invoice} routes)
    Route::get('/invoice/s/{token}', [InvoiceController::class, 'shareShow'])->name('invoices.share.show');
    
    // Invoices
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
    Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.markAsPaid');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/share', [InvoiceController::class, 'share'])->name('invoices.share');
    
    // Quotes
    Route::get('/quotes', [InvoiceController::class, 'quotes'])->name('quotes.index');
    Route::get('/quotes/create', [InvoiceController::class, 'createQuote'])->name('quotes.create');
    Route::post('/quotes', [InvoiceController::class, 'storeQuote'])->name('quotes.store');
    Route::get('/quotes/{quote}', [InvoiceController::class, 'showQuote'])->name('quotes.show');
    
    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/cards/{card}', [AnalyticsController::class, 'cardAnalytics'])->name('analytics.card');
    
    // Leads
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::put('/leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Webhooks
    Route::get('/webhooks', [WebhookController::class, 'index'])->name('webhooks.index');
    Route::post('/webhooks', [WebhookController::class, 'store'])->name('webhooks.store');
    Route::post('/webhooks/{webhook}/toggle', [WebhookController::class, 'toggle'])->name('webhooks.toggle');
    Route::delete('/webhooks/{webhook}', [WebhookController::class, 'destroy'])->name('webhooks.destroy');
    Route::post('/webhooks/{webhook}/regenerate', [WebhookController::class, 'regenerateSecret'])->name('webhooks.regenerate');
    
    // Referral System
    Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/stats', [ReferralController::class, 'stats'])->name('referrals.stats');
    Route::get('/referrals/share', [ReferralController::class, 'shareLink'])->name('referrals.share');
    Route::get('/referrals/offers', [ReferralController::class, 'activeOffers'])->name('referrals.offers');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminDashboardController::class, 'userShow'])->name('users.show');
    Route::put('/users/{user}', [AdminDashboardController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'userDestroy'])->name('users.destroy');
    Route::get('/cards', [AdminDashboardController::class, 'cards'])->name('cards');
    Route::post('/cards/{card}/toggle', [AdminDashboardController::class, 'cardToggle'])->name('cards.toggle');
    Route::get('/subscriptions', [AdminDashboardController::class, 'subscriptions'])->name('subscriptions');
    Route::post('/subscriptions/{subscription}/approve', [AdminDashboardController::class, 'approveSubscription'])->name('subscriptions.approve');
    Route::get('/plans', [AdminDashboardController::class, 'plans'])->name('plans');
    Route::post('/plans', [AdminDashboardController::class, 'planStore'])->name('plans.store');
    Route::put('/plans/{plan}', [AdminDashboardController::class, 'planUpdate'])->name('plans.update');
    Route::delete('/plans/{plan}', [AdminDashboardController::class, 'planDestroy'])->name('plans.destroy');
    Route::get('/leads', [AdminDashboardController::class, 'leads'])->name('leads');
    Route::put('/leads/{lead}', [AdminDashboardController::class, 'leadUpdate'])->name('leads.update');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminDashboardController::class, 'settingsUpdate'])->name('settings.update');
    
    // Feature Management
    Route::get('/features', [FeatureController::class, 'index'])->name('features.index');
    Route::get('/features/create', [FeatureController::class, 'create'])->name('features.create');
    Route::post('/features', [FeatureController::class, 'store'])->name('features.store');
    Route::get('/features/{feature}/edit', [FeatureController::class, 'edit'])->name('features.edit');
    Route::put('/features/{feature}', [FeatureController::class, 'update'])->name('features.update');
    Route::delete('/features/{feature}', [FeatureController::class, 'destroy'])->name('features.destroy');
    Route::post('/features/{feature}/toggle', [FeatureController::class, 'toggle'])->name('features.toggle');
    Route::get('/features/plans/{plan}', [FeatureController::class, 'planFeatures'])->name('features.plan');
    Route::put('/features/plans/{plan}', [FeatureController::class, 'updatePlanFeatures'])->name('features.update-plan');
    Route::post('/features/copy/{plan}', [FeatureController::class, 'copyFeatures'])->name('features.copy');
    
    // Referral Management
    Route::get('/referrals', [ReferralManagementController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/settings', [ReferralManagementController::class, 'settings'])->name('referrals.settings');
    Route::put('/referrals/settings', [ReferralManagementController::class, 'updateSettings'])->name('referrals.settings.update');
    Route::get('/referrals/all', [ReferralManagementController::class, 'allReferrals'])->name('referrals.all');
    Route::get('/referrals/users', [ReferralManagementController::class, 'allUsers'])->name('referrals.users');
    Route::get('/referrals/offers', [ReferralManagementController::class, 'offers'])->name('referrals.offers');
    Route::post('/referrals/offers', [ReferralManagementController::class, 'storeOffer'])->name('referrals.offers.store');
    Route::put('/referrals/offers/{offer}', [ReferralManagementController::class, 'updateOffer'])->name('referrals.offers.update');
    Route::delete('/referrals/offers/{offer}', [ReferralManagementController::class, 'destroyOffer'])->name('referrals.offers.destroy');
    Route::post('/referrals/offers/{offer}/toggle', [ReferralManagementController::class, 'toggleOfferStatus'])->name('referrals.offers.toggle');
    
    // Testimonial Management
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    Route::post('/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    
    // Ad Settings Management
    Route::get('/ads', [AdController::class, 'index'])->name('ads.index');
    Route::put('/ads', [AdController::class, 'update'])->name('ads.update');
});

require __DIR__.'/auth.php';
