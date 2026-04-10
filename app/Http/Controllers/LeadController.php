<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'lead-management')) {
                abort(403, 'This feature requires the Lead Management add-on.');
            }
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $leads = Lead::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('card')->latest()->paginate(15);

        return view('leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        $this->authorizeLead($lead);
        
        $lead->load('card');
        return view('leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);
        
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,qualified,converted,closed',
            'notes' => 'nullable|string',
        ]);

        $lead->update($validated);

        return redirect()->route('leads.index')
            ->with('success', 'Lead updated successfully');
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeLead($lead);
        
        $lead->delete();

        return redirect()->route('leads.index')
            ->with('success', 'Lead deleted successfully');
    }

    private function authorizeLead(Lead $lead)
    {
        if ($lead->card->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
