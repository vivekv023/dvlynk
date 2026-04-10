<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Card;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'video-call-booking')) {
                abort(403, 'This feature requires the Video Call Booking add-on.');
            }
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $cardId = $request->get('card_id');
        
        if ($cardId) {
            $card = Card::where('id', $cardId)->where('user_id', Auth::id())->firstOrFail();
            $appointments = $card->appointments()->orderBy('scheduled_at', 'desc')->get();
        } else {
            $cards = Auth::user()->cards()->with('appointments')->get();
            $appointments = collect();
            foreach ($cards as $card) {
                $appointments = $appointments->merge($card->appointments);
            }
            $appointments = $appointments->sortByDesc('scheduled_at')->values();
        }

        $cards = Auth::user()->cards;

        return view('appointments.index', compact('appointments', 'cards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $card = Card::where('id', $validated['card_id'])->firstOrFail();

        $appointment = Appointment::create([
            'card_id' => $card->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'scheduled_at' => $validated['scheduled_at'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Appointment booked successfully!');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Appointment deleted.');
    }
}
