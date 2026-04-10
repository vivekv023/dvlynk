<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorAuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TwoFactorAuthController extends Controller
{
    protected TwoFactorAuthService $twoFactorService;

    public function __construct(TwoFactorAuthService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        $status = $this->twoFactorService->getTwoFactorStatus($user);

        return response()->json([
            'success' => true,
            'status' => $status,
        ]);
    }

    public function setup(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->two_factor_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Two-factor authentication is already enabled.',
            ], 400);
        }

        $result = $this->twoFactorService->generateSecret($user);

        return response()->json($result);
    }

    public function enable(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();
        
        $result = $this->twoFactorService->enableTwoFactor($user, $request->input('code'));

        return response()->json($result);
    }

    public function disable(Request $request): JsonResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = $request->user();
        
        $result = $this->twoFactorService->disableTwoFactor($user, $request->input('password'));

        return response()->json($result);
    }

    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();
        
        $secret = decrypt($user->two_factor_secret);
        
        if ($this->twoFactorService->verifyCode($secret, $request->input('code'))) {
            session(['2fa_verified' => true, '2fa_user_id' => $user->id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Verification successful.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid verification code.',
        ], 401);
    }

    public function verifyRecovery(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();
        
        $result = $this->twoFactorService->verifyWithRecoveryCode($user, $request->input('code'));

        if ($result['success']) {
            session(['2fa_verified' => true, '2fa_user_id' => $user->id]);
        }

        return response()->json($result);
    }

    public function sendSmsCode(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $result = $this->twoFactorService->sendVerificationCode($user);

        return response()->json($result);
    }

    public function verifySmsCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();
        
        if ($this->twoFactorService->verifySmsCode($user, $request->input('code'))) {
            session(['2fa_verified' => true, '2fa_user_id' => $user->id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Verification successful.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid verification code.',
        ], 401);
    }

    public function regenerateRecoveryCodes(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $result = $this->twoFactorService->regenerateRecoveryCodes($user);

        return response()->json($result);
    }
}
