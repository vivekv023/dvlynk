<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\SocialLink;
use App\Models\Service;
use App\Models\Portfolio;
use App\Services\CustomQrCodeGenerator;
use App\Services\ImageProcessingService;
use App\Services\CardPreviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    public function index(Request $request)
    {
        $cards = Auth::user()->cards()->withCount(['leads', 'views'])->get();
        
        return view('cards.index', compact('cards'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->canCreateCard()) {
            return redirect()->route('dashboard')
                ->with('error', 'You have reached your card limit. Please upgrade your plan.');
        }

        return view('cards.create');
    }

    public function store(Request $request, ImageProcessingService $imageService)
    {
        $user = Auth::user();
        
        if (!$user->canCreateCard()) {
            return redirect()->route('dashboard')
                ->with('error', 'You have reached your card limit. Please upgrade your plan.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'theme' => 'nullable|string|max:50',
            'template' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
            'show_in_directory' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['first_name'] . '-' . $validated['last_name'] . '-' . Str::random(5));

        if ($request->hasFile('profile_photo')) {
            $result = $imageService->processAndSave(
                file: $request->file('profile_photo'),
                userId: Auth::id(),
                type: 'profile_photo',
                maxWidth: 800,
                maxHeight: 800,
                quality: 85
            );
            if ($result['success']) {
                $validated['profile_photo'] = $result['path'];
            }
        }

        if ($request->hasFile('company_logo')) {
            $result = $imageService->processAndSave(
                file: $request->file('company_logo'),
                userId: Auth::id(),
                type: 'company_logo',
                maxWidth: 600,
                maxHeight: 400,
                quality: 85
            );
            if ($result['success']) {
                $validated['company_logo'] = $result['path'];
            }
        }

        $card = Card::create($validated);

        return redirect()->route('cards.edit', $card)
            ->with('success', 'Card created successfully. Now add your social links and services.');
    }

    public function show(Card $card)
    {
        $this->authorize('view', $card);

        $card->load(['socialLinks', 'services', 'portfolios']);

        return view('cards.show', compact('card'));
    }

    public function edit(Card $card)
    {
        $this->authorize('update', $card);

        $user = Auth::user();
        $currentPlan = $user->current_plan;
        
        $card->load(['socialLinks', 'services', 'portfolios', 'products', 'leads', 'paymentLinks']);
        $webhooks = $user->webhooks;

        $qrGenerator = new CustomQrCodeGenerator();
        $qrColors = $qrGenerator->getDefaultColors();

        return view('cards.edit', compact('card', 'qrColors', 'currentPlan', 'webhooks'));
    }

    public function update(Request $request, Card $card, ImageProcessingService $imageService, CardPreviewService $cardPreviewService)
    {
        $this->authorize('update', $card);

        if ($request->has('update_template_only')) {
            $request->validate([
                'template' => 'required|string|max:50',
            ]);

            $user = $request->user();
            $currentPlan = $user->current_plan;
            
            $proTemplates = ['dark', 'corporate', 'creative', 'medical'];
            $businessTemplates = ['tech', 'luxury', 'fitness', 'bold', 'modern13'];
            
            if (in_array($request->template, $proTemplates) && (!$currentPlan || $currentPlan->price == 0)) {
                return back()->with('error', 'This template requires Pro plan or higher.');
            }
            
            if (in_array($request->template, $businessTemplates) && (!$currentPlan || $currentPlan->price < 99)) {
                return back()->with('error', 'This template requires Business plan.');
            }

            $card->update(['template' => $request->template]);
            $this->generateCardPreview($card, $cardPreviewService);
            return redirect()->route('cards.edit', $card)->with('success', 'Template updated successfully!');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'theme' => 'nullable|string|max:50',
            'template' => 'nullable|string|max:50',
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
            'show_in_directory' => 'boolean',
            // Marketing & SEO
            'facebook_pixel_id' => 'nullable|string|max:50',
            'google_analytics_id' => 'nullable|string|max:50',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            // Card Customization
            'video_background_url' => 'nullable|url|max:500',
            'custom_font_family' => 'nullable|string|max:100',
            'custom_font_url' => 'nullable|url|max:500',
            'animation_enabled' => 'boolean',
            'animation_type' => 'nullable|string|max:50',
            // Security
            'password_enabled' => 'boolean',
            'password' => 'nullable|string|min:4',
        ]);

        if ($request->hasFile('profile_photo')) {
            $result = $imageService->replaceExisting(
                file: $request->file('profile_photo'),
                userId: Auth::id(),
                type: 'profile_photo',
                maxWidth: 800,
                maxHeight: 800,
                quality: 85
            );
            if ($result['success']) {
                $validated['profile_photo'] = $result['path'];
            }
        }

        if ($request->hasFile('company_logo')) {
            $result = $imageService->replaceExisting(
                file: $request->file('company_logo'),
                userId: Auth::id(),
                type: 'company_logo',
                maxWidth: 600,
                maxHeight: 400,
                quality: 85
            );
            if ($result['success']) {
                $validated['company_logo'] = $result['path'];
            }
        }

        $card->update($validated);
        $this->generateCardPreview($card, $cardPreviewService);

        return redirect()->route('cards.edit', $card)
            ->with('success', 'Card updated successfully.');
    }

    public function marketing(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'facebook_pixel_id' => 'nullable|string|max:50',
            'google_analytics_id' => 'nullable|string|max:50',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'video_background_url' => 'nullable|url|max:500',
            'custom_font_family' => 'nullable|string|max:100',
            'custom_font_url' => 'nullable|url|max:500',
            'animation_enabled' => 'boolean',
            'animation_type' => 'nullable|string|max:50',
            'password_enabled' => 'boolean',
            'password' => 'nullable|string|min:4',
            'calendly_url' => 'nullable|url|max:500',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $card->update($validated);

        return redirect()->route('cards.marketing', $card)
            ->with('success', 'Marketing & settings updated successfully.');
    }

    public function destroy(Card $card)
    {
        $this->authorize('delete', $card);

        if ($card->profile_photo) {
            Storage::disk('public')->delete($card->profile_photo);
        }

        if ($card->company_logo) {
            Storage::disk('public')->delete($card->company_logo);
        }

        $card->delete();

        return redirect()->route('cards.index')
            ->with('success', 'Card deleted successfully.');
    }

    public function updateSocialLinks(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'social_links' => 'array',
            'social_links.*.platform' => 'required|string',
            'social_links.*.url' => 'required|url',
        ]);

        $card->socialLinks()->delete();

        foreach ($request->social_links as $index => $link) {
            if (!empty($link['url'])) {
                SocialLink::create([
                    'card_id' => $card->id,
                    'platform' => $link['platform'],
                    'url' => $link['url'],
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        return back()->with('success', 'Social links updated successfully.');
    }

    public function updateServices(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'services' => 'array',
            'services.*.title' => 'required|string',
            'services.*.description' => 'nullable|string',
        ]);

        $card->services()->delete();

        foreach ($request->services as $index => $service) {
            if (!empty($service['title'])) {
                Service::create([
                    'card_id' => $card->id,
                    'title' => $service['title'],
                    'description' => $service['description'] ?? null,
                    'icon' => $service['icon'] ?? null,
                    'button_text' => $service['button_text'] ?? null,
                    'button_url' => $service['button_url'] ?? null,
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        return back()->with('success', 'Services updated successfully.');
    }

    public function updatePortfolios(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'portfolios' => 'array',
            'portfolios.*.title' => 'required|string',
            'portfolios.*.description' => 'nullable|string',
        ]);

        $card->portfolios()->delete();

        foreach ($request->portfolios as $index => $portfolio) {
            if (!empty($portfolio['title'])) {
                Portfolio::create([
                    'card_id' => $card->id,
                    'title' => $portfolio['title'],
                    'description' => $portfolio['description'] ?? null,
                    'link' => $portfolio['link'] ?? null,
                    'video_url' => $portfolio['video_url'] ?? null,
                    'image' => $portfolio['image'] ?? null,
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        return back()->with('success', 'Portfolio updated successfully.');
    }

    public function duplicate(Card $card)
    {
        $this->authorize('update', $card);

        $user = Auth::user();
        
        if (!$user->canCreateCard()) {
            return redirect()->route('dashboard')
                ->with('error', 'You have reached your card limit. Please upgrade your plan.');
        }

        $newCard = $card->replicate();
        $newCard->slug = Str::slug($card->first_name . '-' . $card->last_name . '-' . Str::random(5));
        $newCard->views_count = 0;
        $newCard->qr_scans_count = 0;
        $newCard->save();

        foreach ($card->socialLinks as $socialLink) {
            $newSocialLink = $socialLink->replicate();
            $newSocialLink->card_id = $newCard->id;
            $newSocialLink->save();
        }

        foreach ($card->services as $service) {
            $newService = $service->replicate();
            $newService->card_id = $newCard->id;
            $newService->save();
        }

        foreach ($card->portfolios as $portfolio) {
            $newPortfolio = $portfolio->replicate();
            $newPortfolio->card_id = $newCard->id;
            $newPortfolio->save();
        }

        return redirect()->route('cards.edit', $newCard)
            ->with('success', 'Card duplicated successfully.');
    }

    public function toggle(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $card->update(['is_active' => !$card->is_active]);

        $status = $card->is_active ? 'activated' : 'deactivated';

        return redirect()->back()->with('success', "Card {$status} successfully.");
    }

    // AJAX Endpoints
    public function updateBasicInfo(Request $request, Card $card, ImageProcessingService $imageService, CardPreviewService $cardPreviewService)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:2000',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('profile_photo')) {
            $result = $imageService->replaceExisting(
                file: $request->file('profile_photo'),
                userId: Auth::id(),
                type: 'profile_photo',
                maxWidth: 800,
                maxHeight: 800,
                quality: 85
            );
            if ($result['success']) {
                $validated['profile_photo'] = $result['path'];
                \Log::info('Profile photo saved', [
                    'path' => $result['path'],
                    'url' => $result['url']
                ]);
            } else {
                \Log::error('Profile photo upload failed', [
                    'user_id' => Auth::id(),
                    'error' => $result['error'] ?? 'Unknown error'
                ]);
            }
        }

        if ($request->hasFile('company_logo')) {
            $result = $imageService->replaceExisting(
                file: $request->file('company_logo'),
                userId: Auth::id(),
                type: 'company_logo',
                maxWidth: 600,
                maxHeight: 400,
                quality: 85
            );
            if ($result['success']) {
                $validated['company_logo'] = $result['path'];
            }
        }

        \Log::info('Before update', ['profile_photo' => $card->profile_photo]);
        $card->update($validated);
        \Log::info('After update', ['profile_photo' => $card->profile_photo, 'validated' => $validated['profile_photo'] ?? 'null']);
        
        $card->refresh();
        \Log::info('After refresh', ['profile_photo' => $card->profile_photo]);
        
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);
        
        $previewResult = $this->generateCardPreview($card, $cardPreviewService);

        return response()->json([
            'success' => true,
            'message' => 'Basic information updated successfully!',
            'card' => $card,
            'profile_photo_path' => $card->profile_photo,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render(),
            'preview_image' => $previewResult['preview_image'] ?? null,
        ]);
    }

    public function previewAjax(Request $request, Card $card, CardPreviewService $cardPreviewService)
    {
        $this->authorize('update', $card);

        // Load relationships
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        // Get profile photo URL
        $profilePhotoUrl = $card->profile_photo_url;
        
        // Handle profile photo if uploaded - for real-time preview
        if ($request->hasFile('profile_photo')) {
            // For preview, we'll skip the actual upload and just indicate it's changed
            // The actual file will be handled on save
        }

        // Create a simple object with all fields for preview
        $previewData = [
            'id' => $card->id,
            'first_name' => $request->input('first_name', $card->first_name),
            'last_name' => $request->input('last_name', $card->last_name),
            'designation' => $request->input('designation', $card->designation),
            'company_name' => $request->input('company_name', $card->company_name),
            'email' => $request->input('email', $card->email),
            'phone' => $request->input('phone', $card->phone),
            'whatsapp' => $request->input('whatsapp', $card->whatsapp),
            'website' => $request->input('website', $card->website),
            'address' => $request->input('address', $card->address),
            'bio' => $request->input('bio', $card->bio),
            'profile_photo' => $card->profile_photo,
            'profile_photo_url' => $profilePhotoUrl,
            'template' => $card->template,
            'theme' => $card->theme,
            'socialLinks' => $card->socialLinks,
            'services' => $card->services,
            'portfolios' => $card->portfolios,
            'products' => $card->products,
        ];

        // Create a preview card from the existing card
        $previewCard = $card->replicate();
        $previewCard->fill($previewData);

        $previewHtml = view('partials.card-preview', ['card' => $previewCard])->render();

        return response()->json([
            'success' => true,
            'preview_html' => $previewHtml,
        ]);
    }

    public function templatePreview(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $template = $request->input('template', $card->template ?? 'modern');
        
        $validTemplates = ['modern', 'minimal', 'dark', 'corporate', 'creative', 'tech', 'luxury', 'medical', 'fitness', 'elegant', 'bold', 'nature', 'classic', 'modern13', 'cosmic', 'premium', 'studio'];
        
        if (!in_array($template, $validTemplates)) {
            $template = 'modern';
        }
        
        // Load relationships
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);
        
        // Create a new card object with all data including the new template
        $previewData = $card->toArray();
        $previewData['template'] = $template;
        
        // Create a simple object for the preview
        $previewCard = new \App\Models\Card();
        $previewCard->fill($previewData);
        
        // Manually set relationships
        $previewCard->setRelation('socialLinks', $card->socialLinks);
        $previewCard->setRelation('services', $card->services);
        $previewCard->setRelation('portfolios', $card->portfolios);
        $previewCard->setRelation('products', $card->products);

        // Use the card-preview partial which is designed for preview
        $previewHtml = view('partials.card-preview', ['card' => $previewCard])->render();

        return response()->json([
            'success' => true,
            'preview_html' => $previewHtml,
        ]);
    }

    public function updateTemplate(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'template' => 'required|string|max:50',
        ]);

        $user = $request->user();
        $currentPlan = $user->current_plan;
        
        $proTemplates = ['dark', 'corporate', 'creative', 'medical'];
        $businessTemplates = ['tech', 'luxury', 'fitness', 'bold', 'modern13'];
        
        if (in_array($request->template, $proTemplates) && (!$currentPlan || $currentPlan->price == 0)) {
            return response()->json([
                'success' => false,
                'message' => 'This template requires Pro plan or higher.'
            ], 422);
        }
        
        if (in_array($request->template, $businessTemplates) && (!$currentPlan || $currentPlan->price < 99)) {
            return response()->json([
                'success' => false,
                'message' => 'This template requires Business plan.'
            ], 422);
        }

        $card->update(['template' => $request->template]);
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Template updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function updateSocialLinksAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'social_links' => 'array',
            'social_links.*.platform' => 'required|string',
            'social_links.*.url' => 'nullable|url',
        ]);

        $card->socialLinks()->delete();

        foreach ($request->social_links as $index => $link) {
            if (!empty($link['url'])) {
                SocialLink::create([
                    'card_id' => $card->id,
                    'platform' => $link['platform'],
                    'url' => $link['url'],
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Social links updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function updateServicesAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'services' => 'array',
            'services.*.title' => 'required|string',
            'services.*.description' => 'nullable|string',
        ]);

        $card->services()->delete();

        foreach ($request->services as $index => $service) {
            if (!empty($service['title'])) {
                Service::create([
                    'card_id' => $card->id,
                    'title' => $service['title'],
                    'description' => $service['description'] ?? null,
                    'icon' => $service['icon'] ?? null,
                    'button_text' => $service['button_text'] ?? null,
                    'button_url' => $service['button_url'] ?? null,
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Services updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function updatePortfoliosAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $request->validate([
            'portfolios' => 'array',
            'portfolios.*.title' => 'required|string',
            'portfolios.*.description' => 'nullable|string',
        ]);

        $card->portfolios()->delete();

        foreach ($request->portfolios as $index => $portfolio) {
            if (!empty($portfolio['title'])) {
                Portfolio::create([
                    'card_id' => $card->id,
                    'title' => $portfolio['title'],
                    'description' => $portfolio['description'] ?? null,
                    'link' => $portfolio['link'] ?? null,
                    'video_url' => $portfolio['video_url'] ?? null,
                    'image' => $portfolio['image'] ?? null,
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function updateMarketingAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'facebook_pixel_id' => 'nullable|string|max:50',
            'google_analytics_id' => 'nullable|string|max:50',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'video_background_url' => 'nullable|url|max:500',
            'custom_font_family' => 'nullable|string|max:100',
            'custom_font_url' => 'nullable|url|max:500',
            'animation_enabled' => 'boolean',
            'animation_type' => 'nullable|string|max:50',
            'password_enabled' => 'boolean',
            'password' => 'nullable|string|min:4',
            'calendly_url' => 'nullable|url|max:500',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $card->update($validated);
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Marketing & SEO settings updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function updateCardSettingsAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'is_active' => 'boolean',
            'is_public' => 'boolean',
            'show_in_directory' => 'boolean',
            'password_enabled' => 'boolean',
            'password' => 'nullable|string|min:4',
            'calendly_url' => 'nullable|url|max:500',
            'theme' => 'nullable|array',
            'layout_config' => 'nullable|array',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } elseif (isset($validated['password'])) {
            $validated['password'] = null;
        }

        $card->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Card settings updated successfully!',
            'card' => $card
        ]);
    }

    public function updateQrSettingsAjax(Request $request, Card $card, ImageProcessingService $imageService)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'qr_style' => 'nullable|string|max:50',
            'qr_color' => 'nullable|string|max:20',
            'qr_background_color' => 'nullable|string|max:20',
            'qr_logo' => 'nullable|image|mimes:png,jpg|max:512',
            'qr_logo_size' => 'nullable|integer|min:20|max:100',
        ]);

        $qrSettings = $card->custom_qr_settings ?? [];
        
        if ($request->hasFile('qr_logo')) {
            $result = $imageService->replaceExisting(
                file: $request->file('qr_logo'),
                userId: Auth::id(),
                type: 'qr_logo',
                maxWidth: 200,
                maxHeight: 200,
                quality: 90
            );
            if ($result['success']) {
                $qrSettings['logo'] = $result['path'];
            }
        }

        if ($request->qr_style) $qrSettings['style'] = $request->qr_style;
        if ($request->qr_color) $qrSettings['color'] = $request->qr_color;
        if ($request->qr_background_color) $qrSettings['background_color'] = $request->qr_background_color;
        if ($request->has('qr_logo_size')) $qrSettings['logo_size'] = (int) $request->qr_logo_size;

        $card->update(['custom_qr_settings' => $qrSettings]);

        return response()->json([
            'success' => true,
            'message' => 'QR Code settings updated successfully!',
            'card' => $card,
            'qr_preview' => route('card.qr', $card->slug) . '?t=' . time()
        ]);
    }

    public function updateColorThemeAjax(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'accent_color' => 'nullable|string|max:20',
            'background_color' => 'nullable|string|max:20',
            'text_color' => 'nullable|string|max:20',
        ]);

        $theme = $card->theme ?? [];
        $theme = array_merge($theme, array_filter($validated));

        $card->update(['theme' => $theme]);
        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'message' => 'Color theme updated successfully!',
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    public function getCardData(Card $card)
    {
        $this->authorize('update', $card);

        $card->load(['socialLinks', 'services', 'portfolios', 'products']);

        return response()->json([
            'success' => true,
            'card' => $card,
            'preview_html' => view('partials.card-preview', ['card' => $card])->render()
        ]);
    }

    protected function generateCardPreview(Card $card, CardPreviewService $cardPreviewService): array
    {
        $html = view('partials.card-preview', ['card' => $card])->render();
        
        $result = $cardPreviewService->generatePreview(
            userId: $card->user_id,
            html: $html,
            css: $card->custom_css ?? null
        );

        if ($result['success']) {
            $card->update(['preview_image' => $result['path']]);
            return [
                'success' => true,
                'preview_image' => $result['url'],
            ];
        }

        return [
            'success' => false,
            'error' => $result['error'] ?? 'Failed to generate preview',
        ];
    }

    public function getCardPreviewImage(Card $card, CardPreviewService $cardPreviewService)
    {
        $this->authorize('view', $card);

        $url = $cardPreviewService->getPreviewUrl($card->user_id);

        if ($url) {
            return response()->json([
                'success' => true,
                'preview_image' => $url,
            ]);
        }

        $html = view('partials.card-preview', ['card' => $card])->render();
        $result = $cardPreviewService->generatePreview(
            userId: $card->user_id,
            html: $html,
            css: $card->custom_css ?? null
        );

        if ($result['success']) {
            $card->update(['preview_image' => $result['path']]);
            return response()->json([
                'success' => true,
                'preview_image' => $result['url'],
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Failed to generate preview',
        ], 500);
    }
}
