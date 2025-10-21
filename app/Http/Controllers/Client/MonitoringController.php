<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $events = Event::where('client_id', $user->id)
                       ->where('status', 'aktif')
                       ->with('guests')
                       ->get();

        $selectedEvent = $events->first();

        if ($selectedEvent) {
            $guests = $selectedEvent->guests;
            $totalGuests = $guests->count();
            $attendedGuests = $guests->where('status_kehadiran', 'hadir')->count();
        } else {
            $guests = collect();
            $totalGuests = 0;
            $attendedGuests = 0;
        }

        return view('client.monitoring', compact(
            'events',
            'selectedEvent',
            'guests',
            'totalGuests',
            'attendedGuests'
        ));
    }

    public function realtime()
    {
        $user = Auth::user();
        
        $event = Event::where('client_id', $user->id)
                     ->where('status', 'aktif')
                     ->first();

        if (!$event) {
            return response()->json(['error' => 'No active event'], 404);
        }

        $guests = Guest::where('event_id', $event->id)
                       ->orderBy('updated_at', 'desc')
                       ->get();

        return response()->json([
            'total' => $guests->count(),
            'attended' => $guests->where('status_kehadiran', 'hadir')->count(),
            'guests' => $guests,
        ]);
    }
}
