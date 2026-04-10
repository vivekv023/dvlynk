<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Lead;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\CardView;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalCards' => Card::count(),
            'totalLeads' => Lead::count(),
            'totalViews' => CardView::count(),
            'activeSubscriptions' => Subscription::where('status', 'active')->count(),
            'recentUsers' => User::latest()->take(10)->get(),
            'recentCards' => Card::with('user')->latest()->take(10)->get(),
        ];

        $viewsData = CardView::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'viewsData'));
    }

    public function users()
    {
        $users = User::with(['cards', 'subscriptions.plan'])
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function userShow(User $user)
    {
        $user->load(['cards', 'subscriptions.plan']);

        return view('admin.user-show', compact('user'));
    }

    public function userUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $user->update($validated);

        return back()->with('success', 'User updated successfully.');
    }

    public function userDestroy(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Cannot delete admin user.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function cards()
    {
        $cards = Card::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.cards', compact('cards'));
    }

    public function cardToggle(Card $card)
    {
        $card->update(['is_active' => !$card->is_active]);

        return back()->with('success', 'Card status updated.');
    }

    public function subscriptions()
    {
        $subscriptions = Subscription::with(['user', 'plan'])
            ->latest()
            ->paginate(20);

        return view('admin.subscriptions', compact('subscriptions'));
    }

    public function approveSubscription(Subscription $subscription)
    {
        $subscription->update([
            'status' => 'active',
            'starts_at' => now(),
        ]);

        return back()->with('success', 'Subscription activated successfully!');
    }

    public function plans()
    {
        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.plans', compact('plans'));
    }

    public function planStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:plans,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cards_limit' => 'required|integer',
            'analytics' => 'boolean',
            'custom_themes' => 'boolean',
            'crm_leads' => 'boolean',
            'priority_support' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['analytics'] = $request->has('analytics');
        $validated['custom_themes'] = $request->has('custom_themes');
        $validated['crm_leads'] = $request->has('crm_leads');
        $validated['priority_support'] = $request->has('priority_support');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        Plan::create($validated);

        return back()->with('success', 'Plan created successfully.');
    }

    public function planUpdate(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cards_limit' => 'required|integer',
            'analytics' => 'boolean',
            'custom_themes' => 'boolean',
            'crm_leads' => 'boolean',
            'priority_support' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['analytics'] = $request->has('analytics');
        $validated['custom_themes'] = $request->has('custom_themes');
        $validated['crm_leads'] = $request->has('crm_leads');
        $validated['priority_support'] = $request->has('priority_support');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        $plan->update($validated);

        return back()->with('success', 'Plan updated successfully.');
    }

    public function planDestroy(Plan $plan)
    {
        if ($plan->subscriptions()->count() > 0) {
            return back()->with('error', 'Cannot delete plan with active subscriptions.');
        }

        $plan->delete();

        return back()->with('success', 'Plan deleted successfully.');
    }

    public function leads()
    {
        $leads = Lead::with('card.user')
            ->latest()
            ->paginate(20);

        return view('admin.leads', compact('leads'));
    }

    public function leadUpdate(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,converted,lost',
        ]);

        $lead->update($validated);

        return back()->with('success', 'Lead status updated.');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function settingsUpdate(Request $request)
    {
        $settings = $request->except('_token', '_method');

        foreach ($settings as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
