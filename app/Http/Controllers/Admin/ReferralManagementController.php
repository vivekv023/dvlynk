<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\ReferralCode;
use App\Models\ReferralSetting;
use App\Models\ReferralOffer;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ReferralManagementController extends Controller
{
    public function index(): View
    {
        $settings = ReferralSetting::getSettings();
        
        $stats = [
            'total_referrals' => Referral::count(),
            'successful_referrals' => Referral::whereIn('status', ['registered', 'paid', 'upgraded'])->count(),
            'paid_referrals' => Referral::where('status', 'paid')->count(),
            'total_users_with_referrals' => ReferralCode::whereHas('user')->distinct('user_id')->count(),
            'total_upgrades' => Referral::where('status', 'upgraded')->count(),
        ];
        
        $recentReferrals = Referral::with(['referrer', 'referee'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $topReferrers = User::with('referralCode')
            ->whereHas('referralCode')
            ->withCount(['referralRecords as successful_referrals_count' => function ($query) {
                $query->whereIn('status', ['registered', 'paid', 'upgraded']);
            }])
            ->orderBy('successful_referrals_count', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.referrals.index', compact(
            'settings',
            'stats',
            'recentReferrals',
            'topReferrers'
        ));
    }

    public function settings(): View
    {
        $settings = ReferralSetting::getSettings();
        
        return view('admin.referrals.settings', compact('settings'));
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'is_enabled' => 'sometimes|boolean',
            'pro_plan_referrals_required' => 'required|integer|min:1',
            'premium_plan_referrals_required' => 'required|integer|min:1',
            'pro_plan_name' => 'required|string|max:50',
            'premium_plan_name' => 'required|string|max:50',
            'auto_upgrade_enabled' => 'sometimes|boolean',
            'terms_conditions' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $settings = ReferralSetting::first();
        $settings->update($request->only([
            'is_enabled',
            'pro_plan_referrals_required',
            'premium_plan_referrals_required',
            'pro_plan_name',
            'premium_plan_name',
            'auto_upgrade_enabled',
            'terms_conditions',
        ]));
        
        return response()->json([
            'success' => true,
            'message' => 'Referral settings updated successfully',
        ]);
    }

    public function allReferrals(Request $request): View
    {
        $query = Referral::with(['referrer:id,name,email', 'referee:id,name,email']);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('referrer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $referrals = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.referrals.all', compact('referrals'));
    }

    public function offers(): View
    {
        $offers = ReferralOffer::orderBy('display_order')->orderBy('id')->get();
        
        return view('admin.referrals.offers', compact('offers'));
    }

    public function storeOffer(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|max:2048',
            'button_text' => 'required|string|max:50',
            'button_url' => 'nullable|string|max:255',
            'position' => 'required|in:top,middle,bottom,popup',
            'status' => 'required|in:active,inactive,scheduled',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'show_on_registration' => 'sometimes|boolean',
            'show_on_landing' => 'sometimes|boolean',
            'display_order' => 'nullable|integer|min:0',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $data = $request->only([
            'title',
            'description',
            'button_text',
            'button_url',
            'position',
            'status',
            'starts_at',
            'ends_at',
            'show_on_registration',
            'show_on_landing',
            'display_order',
        ]);
        
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('referral-banners', 'public');
        }
        
        $offer = ReferralOffer::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Offer banner created successfully',
            'offer' => $offer,
        ]);
    }

    public function updateOffer(Request $request, ReferralOffer $offer): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:100',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|max:2048',
            'button_text' => 'sometimes|string|max:50',
            'button_url' => 'nullable|string|max:255',
            'position' => 'sometimes|in:top,middle,bottom,popup',
            'status' => 'sometimes|in:active,inactive,scheduled',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'show_on_registration' => 'sometimes|boolean',
            'show_on_landing' => 'sometimes|boolean',
            'display_order' => 'nullable|integer|min:0',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $data = $request->only([
            'title',
            'description',
            'button_text',
            'button_url',
            'position',
            'status',
            'starts_at',
            'ends_at',
            'show_on_registration',
            'show_on_landing',
            'display_order',
        ]);
        
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('referral-banners', 'public');
        }
        
        $offer->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Offer banner updated successfully',
            'offer' => $offer,
        ]);
    }

    public function destroyOffer(ReferralOffer $offer): JsonResponse
    {
        $offer->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Offer banner deleted successfully',
        ]);
    }

    public function toggleOfferStatus(ReferralOffer $offer): JsonResponse
    {
        $newStatus = $offer->status === 'active' ? 'inactive' : 'active';
        $offer->update(['status' => $newStatus]);
        
        return response()->json([
            'success' => true,
            'message' => 'Offer status updated',
            'status' => $newStatus,
        ]);
    }

    public function allUsers(): View
    {
        $users = User::with('referralCode')
            ->withCount(['referralRecords as total_referrals' => function ($query) {
                $query->whereIn('status', ['registered', 'paid', 'upgraded']);
            }])
            ->withCount(['referralRecords as paid_referrals' => function ($query) {
                $query->where('status', 'paid');
            }])
            ->having('total_referrals', '>', 0)
            ->orderBy('total_referrals', 'desc')
            ->paginate(20);
        
        return view('admin.referrals.users', compact('users'));
    }
}
