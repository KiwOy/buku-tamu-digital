<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil semua event milik client
        $events = Event::where('client_id', $user->id)->get();
        
        // Ambil semua guests dari event-event tersebut
        $guests = Guest::whereIn('event_id', $events->pluck('id'))
                       ->with('event')
                       ->latest()
                       ->paginate(20);

        return view('client.guests.index', compact('guests', 'events'));
    }
}
