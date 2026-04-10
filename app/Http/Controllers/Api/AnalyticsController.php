<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CardView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *      name="Analytics",
 *      description="Analytics and statistics endpoints"
 * )
 */
class AnalyticsController extends Controller
{
    /**
     * @OA\Get(
     *      path="/analytics",
     *      operationId="listAnalytics",
     *      tags={"Analytics"},
     *      summary="Get overall analytics",
     *      description="Returns aggregated analytics data for all user's cards",
     *      security={"sanctum": {}},
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(
     *              @OA\Property(property="totalViews", type="integer"),
     *              @OA\Property(property="totalLeads", type="integer"),
     *              @OA\Property(property="totalCards", type="integer"),
     *              @OA\Property(property="viewsData", type="array", @OA\Items(
     *                  @OA\Property(property="date", type="string"),
     *                  @OA\Property(property="count", type="integer")
     *              ))
     *          )
     *      )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $cards = $request->user()->cards()->withCount(['leads', 'views'])->get();

        $totalViews = $cards->sum('views_count');
        $totalLeads = $cards->sum('leads_count');

        $viewsData = CardView::whereHas('card', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'totalViews' => $totalViews,
            'totalLeads' => $totalLeads,
            'totalCards' => $cards->count(),
            'viewsData' => $viewsData,
        ]);
    }

    /**
     * @OA\Get(
     *      path="/cards/{card}/analytics",
     *      operationId="showCardAnalytics",
     *      tags={"Analytics"},
     *      summary="Get card-specific analytics",
     *      description="Returns detailed analytics for a specific card",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="card",
     *          in="path",
     *          required=true,
     *          description="Card ID",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(
     *              @OA\Property(property="views", type="array"),
     *              @OA\Property(property="deviceStats", type="array"),
     *              @OA\Property(property="countryStats", type="array"),
     *              @OA\Property(property="totalViews", type="integer"),
     *              @OA\Property(property="totalQrScans", type="integer"),
     *              @OA\Property(property="totalLeads", type="integer")
     *          )
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Unauthorized"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function cardAnalytics(Request $request, Card $card): JsonResponse
    {
        if ($card->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $views = $card->views()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, type')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        $deviceStats = $card->views()
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->get();

        $countryStats = $card->views()
            ->selectRaw('country, COUNT(*) as count')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return response()->json([
            'views' => $views,
            'deviceStats' => $deviceStats,
            'countryStats' => $countryStats,
            'totalViews' => $card->views_count,
            'totalQrScans' => $card->qr_scans_count,
            'totalLeads' => $card->leads()->count(),
        ]);
    }
}
