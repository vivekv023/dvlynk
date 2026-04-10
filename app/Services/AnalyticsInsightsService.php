<?php

namespace App\Services;

use App\Models\Card;
use App\Models\CardView;
use App\Models\Lead;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsInsightsService
{
    protected Card $card;

    public function setCard(Card $card): self
    {
        $this->card = $card;
        return $this;
    }

    public function getInsights(): array
    {
        $views = $this->card->views();
        $leads = $this->card->leads();

        return [
            'overview' => $this->getOverviewStats(),
            'insights' => $this->generateInsights(),
            'trends' => $this->getTrends(),
            'recommendations' => $this->getRecommendations(),
            'peak_times' => $this->getPeakTimes(),
            'sources' => $this->getSourceAnalysis(),
        ];
    }

    protected function getOverviewStats(): array
    {
        $totalViews = $this->card->views_count;
        $totalLeads = $this->card->leads()->count();
        $totalQrScans = $this->card->qr_scans_count;
        
        $leadsThisWeek = $this->card->leads()
            ->where('created_at', '>=', now()->subWeek())
            ->count();
            
        $viewsThisWeek = CardView::where('card_id', $this->card->id)
            ->where('created_at', '>=', now()->subWeek())
            ->count();

        $conversionRate = $totalViews > 0 ? round(($totalLeads / $totalViews) * 100, 2) : 0;

        return [
            'total_views' => $totalViews,
            'total_leads' => $totalLeads,
            'total_qr_scans' => $totalQrScans,
            'leads_this_week' => $leadsThisWeek,
            'views_this_week' => $viewsThisWeek,
            'conversion_rate' => $conversionRate,
        ];
    }

    protected function generateInsights(): array
    {
        $insights = [];

        $views = CardView::where('card_id', $this->card->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        if ($views->isEmpty()) {
            return [
                [
                    'type' => 'info',
                    'title' => 'No Data Yet',
                    'message' => 'Start sharing your card to see analytics insights.'
                ]
            ];
        }

        $weeklyViews = $views->groupBy(function ($view) {
            return $view->created_at->format('Y-W');
        })->map->count();

        if ($weeklyViews->count() > 1) {
            $firstWeek = $weeklyViews->first();
            $lastWeek = $weeklyViews->last();
            $change = $firstWeek > 0 ? round((($lastWeek - $firstWeek) / $firstWeek) * 100) : 0;
            
            if ($change > 20) {
                $insights[] = [
                    'type' => 'success',
                    'title' => 'Growing Audience',
                    'message' => "Your views increased by {$change}% this week compared to last week!"
                ];
            } elseif ($change < -20) {
                $insights[] = [
                    'type' => 'warning',
                    'title' => 'Declining Views',
                    'message' => "Views dropped by " . abs($change) . "%. Consider sharing your card more."
                ];
            }
        }

        $leadsCount = $this->card->leads()->count();
        if ($leadsCount > 0) {
            $conversionRate = ($leadsCount / max($views->count(), 1)) * 100;
            
            if ($conversionRate > 5) {
                $insights[] = [
                    'type' => 'success',
                    'title' => 'Great Conversion',
                    'message' => round($conversionRate) . "% of visitors are becoming leads. That's excellent!"
                ];
            } elseif ($conversionRate < 1) {
                $insights[] = [
                    'type' => 'tip',
                    'title' => 'Boost Conversions',
                    'message' => 'Only ' . round($conversionRate, 1) . "% converted. Add a stronger call-to-action."
                ];
            }
        }

        $deviceStats = $views->groupBy('device_type')->map->count()->sortDesc();
        $mobileViews = $deviceStats->get('mobile', 0);
        $totalViews = $deviceStats->sum();
        
        if ($totalViews > 0 && ($mobileViews / $totalViews) > 0.6) {
            $insights[] = [
                'type' => 'info',
                'title' => 'Mobile-First Audience',
                'message' => round(($mobileViews / $totalViews) * 100) . "% of views are on mobile. Ensure your card looks great on small screens."
            ];
        }

        $hourlyViews = $views->groupBy(function ($view) {
            return $view->created_at->hour;
        })->map->count()->sortDesc();
        
        if ($hourlyViews->isNotEmpty()) {
            $peakHour = $hourlyKeys = $hourlyViews->keys()->first();
            $insights[] = [
                'type' => 'info',
                'title' => 'Peak Activity Time',
                'message' => "Most visitors view your card around " . $this->formatHour($peakHour) . "."
            ];
        }

        return $insights;
    }

    protected function getTrends(): array
    {
        $views = CardView::where('card_id', $this->card->id)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $leads = Lead::where('card_id', $this->card->id)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'views' => $views->pluck('count', 'date')->toArray(),
            'leads' => $leads->pluck('count', 'date')->toArray(),
        ];
    }

    protected function getRecommendations(): array
    {
        $recommendations = [];
        $leads = $this->card->leads()->count();
        $views = $this->card->views_count;

        if ($views < 100) {
            $recommendations[] = [
                'priority' => 'high',
                'title' => 'Increase Visibility',
                'description' => 'Share your card on social media and add it to your email signature.'
            ];
        }

        if ($leads < 5 && $views > 50) {
            $recommendations[] = [
                'priority' => 'high',
                'title' => 'Improve Lead Capture',
                'description' => 'Add a compelling reason for visitors to connect with you.'
            ];
        }

        if ($this->card->socialLinks()->count() < 3) {
            $recommendations[] = [
                'priority' => 'medium',
                'title' => 'Add More Social Links',
                'description' => 'Connect more social profiles to build trust.'
            ];
        }

        if (!$this->card->whatsapp) {
            $recommendations[] = [
                'priority' => 'medium',
                'title' => 'Add WhatsApp',
                'description' => 'Adding WhatsApp can increase response rates by 40%.'
            ];
        }

        if ($this->card->services()->count() < 3) {
            $recommendations[] = [
                'priority' => 'low',
                'title' => 'Showcase More Services',
                'description' => 'Add more services to help visitors understand your offerings.'
            ];
        }

        return $recommendations;
    }

    protected function getPeakTimes(): array
    {
        $views = CardView::where('card_id', $this->card->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        $byHour = $views->groupBy(function ($view) {
            return $view->created_at->hour;
        })->map->count();

        $byDay = $views->groupBy(function ($view) {
            return $view->created_at->dayName;
        })->map->count();

        return [
            'hours' => $byHour->toArray(),
            'days' => $byDay->toArray(),
            'best_hour' => $byHour->keys()->first() ?? null,
            'best_day' => $byDay->keys()->first() ?? null,
        ];
    }

    protected function getSourceAnalysis(): array
    {
        $views = CardView::where('card_id', $this->card->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        $bySource = $views->groupBy('source')->map->count();
        $byCountry = $views->groupBy('country')->map->count()->sortDesc()->take(5);
        $byDevice = $views->groupBy('device_type')->map->count();

        return [
            'sources' => $bySource->toArray(),
            'countries' => $byCountry->toArray(),
            'devices' => $byDevice->toArray(),
        ];
    }

    protected function formatHour(int $hour): string
    {
        if ($hour === 0) return '12 AM';
        if ($hour === 12) return '12 PM';
        return $hour > 12 ? ($hour - 12) . ' PM' : $hour . ' AM';
    }
}
