<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        // Ambil semua event
        $events = Event::withCount('guests')->get();

        // Event yang dipilih
        $selectedEventId = $request->get('event_id', $events->first()->id ?? null);
        $selectedEvent = Event::find($selectedEventId);

        if ($selectedEvent) {
            $totalGuests = $selectedEvent->guests()->count();
            $attendedGuests = $selectedEvent->guests()->where('status_kehadiran', 'hadir')->count();
            $notAttendedGuests = $totalGuests - $attendedGuests;
            $attendanceRate = $totalGuests > 0 ? round(($attendedGuests / $totalGuests) * 100, 2) : 0;

            $recentAttendance = $selectedEvent->guests()
                                              ->where('status_kehadiran', 'hadir')
                                              ->orderBy('waktu_scan', 'desc')
                                              ->take(10)
                                              ->get();
        } else {
            $totalGuests = 0;
            $attendedGuests = 0;
            $notAttendedGuests = 0;
            $attendanceRate = 0;
            $recentAttendance = collect();
        }

        return view('client.reports.index', compact(
            'events',
            'selectedEvent',
            'totalGuests',
            'attendedGuests',
            'notAttendedGuests',
            'attendanceRate',
            'recentAttendance'
        ));
    }
}
