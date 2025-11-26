<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        // Ambil semua event dengan status aktif
        $events = Event::where('status', 'aktif')
                       ->with('guests')
                       ->get();

        // Event yang dipilih (dari request atau default event pertama)
        $selectedEventId = $request->get('event_id', $events->first()->id ?? null);
        $selectedEvent = Event::find($selectedEventId);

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
}
