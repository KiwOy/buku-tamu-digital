<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $events = Event::where('client_id', $user->id)
                       ->withCount('guests')
                       ->get();

        $selectedEvent = $events->first();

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

    public function export(Event $event)
    {
        // Pastikan event milik client ini
        if ($event->client_id !== Auth::id()) {
            abort(403);
        }

        $guests = $event->guests;

        $csvFileName = 'laporan_' . str_replace(' ', '_', $event->nama_event) . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ];

        $callback = function() use ($guests) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, ['No', 'Nama', 'Email', 'No. Kontak', 'Status Kehadiran', 'Waktu Hadir']);

            // Data
            foreach ($guests as $index => $guest) {
                fputcsv($file, [
                    $index + 1,
                    $guest->nama,
                    $guest->email,
                    $guest->nomor_kontak,
                    $guest->status_kehadiran,
                    $guest->waktu_scan ? $guest->waktu_scan->format('d/m/Y H:i') : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
