<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Services\AnalyticsInsightsService;
use App\Services\FeatureAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected AnalyticsInsightsService $analyticsService;

    public function __construct(AnalyticsInsightsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
        
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'ai-analytics-insights')) {
                abort(403, 'This feature requires the AI Analytics Insights add-on.');
            }
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $cards = $user->cards()->withCount(['leads', 'views'])->get();
        
        $totalViews = $cards->sum('views_count');
        $totalQrScans = $cards->sum('qr_scans_count');
        $totalLeads = $cards->sum('leads_count');

        $viewsData = \App\Models\CardView::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topCards = $cards->sortByDesc('views_count')->take(5);

        return view('analytics.index', compact('cards', 'totalViews', 'totalQrScans', 'totalLeads', 'viewsData', 'topCards'));
    }

    public function cardAnalytics(Request $request, Card $card)
    {
        $this->authorize('view', $card);

        $views = $card->views()->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $leads = $card->leads()->latest()->take(10)->get();

        return view('analytics.card', compact('card', 'views', 'leads'));
    }

    public function insights(Request $request, Card $card)
    {
        $this->authorize('view', $card);

        $insights = $this->analyticsService->setCard($card)->getInsights();

        return response()->json($insights);
    }

    public function export(Request $request, Card $card)
    {
        $this->authorize('view', $card);

        $type = $request->get('type', 'csv');
        
        $leads = $card->leads()->orderBy('created_at', 'desc')->get();
        
        if ($type === 'json') {
            return response()->json($leads);
        }

        $csv = "Name,Email,Phone,Message,Status,Source,Date\n";
        
        foreach ($leads as $lead) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                str_replace('"', '""', $lead->name),
                $lead->email,
                $lead->phone ?? '',
                str_replace('"', '""', $lead->message ?? ''),
                $lead->status,
                $lead->source,
                $lead->created_at->format('Y-m-d H:i:s')
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$card->slug}-leads.csv\"",
        ]);
    }
}
