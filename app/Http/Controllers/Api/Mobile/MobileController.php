<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\MobileAppSdkService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MobileController extends Controller
{
    protected MobileAppSdkService $sdk;

    public function __construct(MobileAppSdkService $sdk)
    {
        $this->sdk = $sdk;
    }

    public function authenticate(Request $request): JsonResponse
    {
        $request->validate([
            'app_id' => 'required|string',
            'app_secret' => 'required|string',
        ]);

        $result = $this->sdk->authenticateApp($request->only(['app_id', 'app_secret']));

        return response()->json($result);
    }

    public function getCard(Request $request, string $slug): JsonResponse
    {
        $visitorToken = $request->header('X-Visitor-Token');
        
        $result = $this->sdk->getCardForMobile($slug, $visitorToken);

        return response()->json($result);
    }

    public function createLead(Request $request): JsonResponse
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000',
            'source' => 'nullable|string|max:50',
        ]);

        $result = $this->sdk->createLeadFromMobile($request->all());

        return response()->json($result);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        $result = $this->sdk->submitContactForm($request->all());

        return response()->json($result);
    }

    public function getShareData(Request $request, int $cardId): JsonResponse
    {
        $card = \App\Models\Card::find($cardId);
        
        if (!$card) {
            return response()->json(['success' => false, 'message' => 'Card not found'], 404);
        }

        $result = $this->sdk->getShareableData($card);

        return response()->json($result);
    }

    public function registerPushToken(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|string',
            'token' => 'required|string',
            'platform' => 'required|in:ios,android',
        ]);

        $result = $this->sdk->registerPushToken(
            $request->input('user_id'),
            $request->input('token'),
            $request->input('platform')
        );

        return response()->json($result);
    }

    public function sendNotification(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|string',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:500',
            'data' => 'nullable|array',
        ]);

        $result = $this->sdk->sendPushNotification(
            $request->input('user_id'),
            $request->input('title'),
            $request->input('body'),
            $request->input('data', [])
        );

        return response()->json($result);
    }

    public function getAnalytics(Request $request, int $cardId): JsonResponse
    {
        $result = $this->sdk->getAnalyticsSummary($cardId);

        return response()->json($result);
    }

    public function sdkConfig(): JsonResponse
    {
        return response()->json(MobileAppSdkService::getSdkConfig());
    }

    public function initiateWhatsApp(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'nullable|string|max:1000',
        ]);

        $url = $this->sdk->initiateWhatsApp(
            $request->input('phone'),
            $request->input('message', '')
        );

        return response()->json([
            'success' => true,
            'url' => $url,
        ]);
    }

    public function initiateCall(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $url = $this->sdk->initiateCall($request->input('phone'));

        return response()->json([
            'success' => true,
            'url' => $url,
        ]);
    }

    public function initiateEmail(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'body' => 'nullable|string',
        ]);

        $url = $this->sdk->initiateEmail(
            $request->input('email'),
            $request->input('subject'),
            $request->input('body')
        );

        return response()->json([
            'success' => true,
            'url' => $url,
        ]);
    }
}
