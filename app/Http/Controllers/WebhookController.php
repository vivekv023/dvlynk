<?php

namespace App\Http\Controllers;

use App\Models\Webhook;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'webhooks')) {
                abort(403, 'This feature requires the Webhooks add-on.');
            }
            return $next($request);
        });
    }
    
    public function index()
    {
        $webhooks = auth()->user()->webhooks()->orderBy('created_at', 'desc')->get();
        return view('webhooks.index', compact('webhooks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url|max:500',
            'events' => 'required|array|min:1',
            'events.*' => 'string|in:lead.created,appointment.created,card.view,payment.received,*',
        ]);

        $webhook = auth()->user()->webhooks()->create([
            'url' => $validated['url'],
            'events' => $validated['events'],
            'secret' => Str::random(32),
            'is_active' => true,
        ]);

        return back()->with('success', 'Webhook created. Secret: ' . $webhook->secret . ' (save this - it won\'t be shown again)');
    }

    public function toggle(Webhook $webhook)
    {
        $this->authorize('update', $webhook);
        
        $webhook->update(['is_active' => !$webhook->is_active]);
        
        return back()->with('success', 'Webhook ' . ($webhook->is_active ? 'enabled' : 'disabled'));
    }

    public function destroy(Webhook $webhook)
    {
        $this->authorize('update', $webhook);
        
        $webhook->delete();
        
        return back()->with('success', 'Webhook deleted');
    }

    public function regenerateSecret(Webhook $webhook)
    {
        $this->authorize('update', $webhook);
        
        $webhook->update(['secret' => Str::random(32)]);
        
        return back()->with('success', 'New secret: ' . $webhook->secret);
    }
}
