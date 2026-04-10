<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Lead;
use App\Models\CardView;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $cardsCount = $user->cards()->count();
        $totalViews = $user->cards()->sum('views_count');
        $totalQrScans = $user->cards()->sum('qr_scans_count');
        $totalLeads = Lead::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $recentLeads = Lead::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('card')->latest()->take(5)->get();

        $recentCards = $user->cards()->withCount(['leads', 'views'])->latest()->take(5)->get();

        $viewsData = CardView::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $featureService = new FeatureAccessService($user);
        $userFeatures = $featureService->getAccessibleFeatures();
        $currentPlan = $user->current_plan;

        return view('dashboard', compact(
            'cardsCount',
            'totalViews',
            'totalQrScans',
            'totalLeads',
            'recentLeads',
            'recentCards',
            'viewsData',
            'userFeatures',
            'currentPlan'
        ));
    }
}
