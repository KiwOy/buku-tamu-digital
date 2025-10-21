<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil event yang dimiliki client ini
        $events = Event::where('client_id', $user->id)->get();
        
        $totalEvents = $events->count();
        $totalGuests = Guest::whereIn('event_id', $events->pluck('id'))->count();
        $attendedGuests = Guest::whereIn('event_id', $events->pluck('id'))
                               ->where('status_kehadiran', 'hadir')
                               ->count();

        $activeEvent = $events->where('status', 'aktif')->first();

        return view('client.dashboard', compact(
            'events',
            'totalEvents',
            'totalGuests',
            'attendedGuests',
            'activeEvent'
        ));
    }
}
