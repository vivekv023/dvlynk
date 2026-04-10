<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\ReferralCode;
use App\Models\ReferralSetting;
use App\Models\ReferralOffer;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ReferralController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $settings = ReferralSetting::getSettings();
        $referralCode = ReferralService::getOrCreateReferralCode($user);
        $stats = $user->referral_stats;
        $referrals = Referral::with('referee')
            ->where('referrer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('referrals.index', compact(
            'user',
            'settings',
            'referralCode',
            'stats',
            'referrals'
        ));
    }

    public function shareLink(Request $request): JsonResponse
    {
        $user = auth()->user();
        $referralCode = ReferralService::getOrCreateReferralCode($user);
        
        $type = $request->get('type', 'link');
        $platform = $request->get('platform', 'copy');
        
        $referralLink = $referralCode->referral_link;
        $message = "Join me on Digital VCard and get amazing digital card features! Use my referral code: {$referralCode->code}";
        
        $result = match ($platform) {
            'whatsapp' => [
                'url' => "https://wa.me/?text=" . urlencode($message . "\n\n" . $referralLink),
            ],
            'email' => [
                'url' => "mailto:?subject=" . urlencode("Join Digital VCard with my referral!") . "&body=" . urlencode($message . "\n\n" . $referralLink),
            ],
            'sms' => [
                'url' => "sms:?body=" . urlencode($message . "\n\n" . $referralLink),
            ],
            default => [
                'link' => $referralLink,
                'code' => $referralCode->code,
                'message' => $message,
            ],
        };
        
        return response()->json([
            'success' => true,
            'data' => $result,
            'platform' => $platform,
        ]);
    }

    public function stats(): JsonResponse
    {
        $user = auth()->user();
        $stats = $user->referral_stats;
        
        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    public function activeOffers(): JsonResponse
    {
        $offers = ReferralOffer::active()
            ->forRegistration()
            ->ordered()
            ->get();
        
        return response()->json([
            'success' => true,
            'offers' => $offers,
        ]);
    }

    public function validateCode(string $code): JsonResponse
    {
        $referralCode = ReferralCode::where('code', strtoupper($code))->first();
        
        if (!$referralCode) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid referral code',
            ], 404);
        }
        
        $user = auth()->user();
        
        if ($referralCode->user_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot use your own referral code',
            ], 400);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Valid referral code',
            'code' => $referralCode->code,
        ]);
    }
}
