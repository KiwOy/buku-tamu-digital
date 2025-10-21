<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Statistik Events
        $totalEvents = Event::where('user_id', $userId)->count();
        $activeEvents = Event::where('user_id', $userId)->where('status', 'aktif')->count();
        $draftEvents = Event::where('user_id', $userId)->where('status', 'draft')->count();
        $completedEvents = Event::where('user_id', $userId)->where('status', 'selesai')->count();

        // Total tamu dari semua event user
        $totalGuests = Guest::whereHas('event', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        // Check-ins hari ini (pakai created_at atau updated_at)
        $todayCheckIns = Guest::whereHas('event', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->where('status_kehadiran', 'hadir')
        ->whereDate('updated_at', today()) // UBAH INI dari waktu_hadir
        ->count();

        // Event terbaru
        $recentEvents = Event::where('user_id', $userId)
                             ->latest()
                             ->take(5)
                             ->get();

        // Tamu terbaru
        $recentGuests = Guest::whereHas('event', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with('event')
        ->latest()
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalEvents',
            'activeEvents',
            'draftEvents',
            'completedEvents',
            'totalGuests',
            'todayCheckIns',
            'recentEvents',
            'recentGuests'
        ));
    }
}
