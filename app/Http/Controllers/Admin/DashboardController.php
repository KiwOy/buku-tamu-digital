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
        // ✅ PERBAIKAN: Gunakan guard 'admin' dan ambil ID admin yang login
        $adminId = Auth::guard('admin')->id();

        // Statistik Events
        $totalEvents = Event::where('admin_id', $adminId)->count();
        $activeEvents = Event::where('admin_id', $adminId)->where('status', 'aktif')->count();
        $draftEvents = Event::where('admin_id', $adminId)->where('status', 'draft')->count();
        $completedEvents = Event::where('admin_id', $adminId)->where('status', 'selesai')->count();

        // Total tamu dari semua event admin
        $totalGuests = Guest::whereHas('event', function($query) use ($adminId) {
            $query->where('admin_id', $adminId);
        })->count();

        // Check-ins hari ini (tamu yang statusnya hadir hari ini)
        $todayCheckIns = Guest::whereHas('event', function($query) use ($adminId) {
            $query->where('admin_id', $adminId);
        })
        ->where('status_kehadiran', 'hadir')
        ->whereDate('updated_at', today())
        ->count();

        // Event terbaru (5 event terakhir)
        $recentEvents = Event::where('admin_id', $adminId)
                             ->latest()
                             ->take(5)
                             ->get();

        // Tamu terbaru (5 tamu terakhir)
        $recentGuests = Guest::whereHas('event', function($query) use ($adminId) {
            $query->where('admin_id', $adminId);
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
