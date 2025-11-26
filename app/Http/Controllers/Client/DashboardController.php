<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Client bisa lihat SEMUA event yang dibuat oleh Admin (EO)
        // dengan status aktif atau berlangsung
        $events = Event::whereIn('status', ['aktif', 'draft', 'berlangsung'])
                      ->withCount(['guests'])
                      ->latest()
                      ->take(10)
                      ->get();
        
        // Total tamu yang ditambahkan oleh semua user (untuk statistik umum)
        $totalGuests = Guest::count();
        
        // Tamu yang hadir hari ini
        $todayCheckIns = Guest::where('status_kehadiran', 'hadir')
                              ->whereDate('waktu_scan', today())
                              ->count();
        
        // Event terbaru
        $recentEvents = $events->take(5);
        
        // Tamu terbaru (global - dari semua event)
        $recentGuests = Guest::with('event')
                            ->latest()
                            ->take(5)
                            ->get();

        return view('client.dashboard', compact(
            'events',
            'totalGuests',
            'todayCheckIns',
            'recentEvents',
            'recentGuests'
        ));
    }
}
