<?php

namespace App\Http\Controllers;

use App\Services\GdprService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class GdprController extends Controller
{
    protected GdprService $gdprService;

    public function __construct(GdprService $gdprService)
    {
        $this->gdprService = $gdprService;
    }

    public function exportData(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $format = $request->get('format', 'json');
        
        if ($format === 'zip') {
            $filePath = $this->gdprService->exportToZip($user);
            
            return response()->download($filePath, 'gdpr_export_' . date('Y-m-d') . '.zip', [
                'Content-Type' => 'application/zip',
            ])->deleteFileAfterSend(true);
        }

        $jsonData = $this->gdprService->exportToJson($user);
        
        return response($jsonData, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="gdpr_export_' . date('Y-m-d') . '.json"',
        ]);
    }

    public function requestDataDeletion(Request $request): JsonResponse
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
            'confirmation' => 'required|accepted',
        ]);

        $user = $request->user();
        
        $result = $this->gdprService->deleteUserData($user, $request->input('reason'));

        if ($result['success']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json($result);
    }

    public function requestDataAnonymization(Request $request): JsonResponse
    {
        $request->validate([
            'confirmation' => 'required|accepted',
        ]);

        $user = $request->user();
        $result = $this->gdprService->anonymizeUserData($user);

        return response()->json($result);
    }

    public function deleteLead(Request $request, int $leadId): JsonResponse
    {
        $user = $request->user();
        
        $lead = \App\Models\Lead::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->find($leadId);

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found',
            ], 404);
        }

        $result = $this->gdprService->deleteLeadData($lead);

        return response()->json($result);
    }

    public function deleteConversation(Request $request, int $conversationId): JsonResponse
    {
        $user = $request->user();
        
        $conversation = \App\Models\Conversation::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->find($conversationId);

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation not found',
            ], 404);
        }

        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted',
        ]);
    }

    public function dataRetentionPolicy(): JsonResponse
    {
        return response()->json([
            'policy' => [
                'active_accounts' => 'Data retained while account is active',
                'inactive_accounts' => 'Data retained for 2 years after last login',
                'leads' => 'Retained for 5 years for analytics purposes',
                'view_logs' => 'Retained for 1 year',
                'deleted_accounts' => 'Data deleted within 30 days of account deletion request',
            ],
            'last_updated' => '2024-01-01',
            'contact_email' => config('mail.from.address', 'support@example.com'),
        ]);
    }

    public function privacyPolicy(Request $request): JsonResponse
    {
        return response()->json([
            'version' => '1.0',
            'effective_date' => '2024-01-01',
            'sections' => [
                'data_collection' => [
                    'title' => 'Data We Collect',
                    'content' => 'We collect information you provide directly to us, including name, email, phone number, and company details when you create a digital business card.',
                ],
                'data_usage' => [
                    'title' => 'How We Use Your Data',
                    'content' => 'Your data is used to provide and improve our services, communicate with you, and analyze usage patterns.',
                ],
                'data_sharing' => [
                    'title' => 'Data Sharing',
                    'content' => 'We do not sell your personal data. We may share data with service providers who assist in operating our platform.',
                ],
                'your_rights' => [
                    'title' => 'Your Rights',
                    'content' => 'Under GDPR, you have the right to access, rectify, erase, restrict, and port your data. You can export or delete your data at any time.',
                ],
            ],
            'contact' => [
                'email' => config('mail.from.address', 'privacy@example.com'),
                'phone' => config('app.support_phone', '+1-800-123-4567'),
            ],
        ]);
    }
}
