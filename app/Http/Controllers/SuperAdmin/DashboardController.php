<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalEO = User::where('role', 'event_organizer')->count();
        $totalClients = User::where('role', 'client')->count();
        $totalEvents = Event::count();
        
        $recentUsers = User::where('role', '!=', 'super_admin')
                           ->latest()
                           ->take(5)
                           ->get();
        
        $recentEvents = Event::with('organizer')
                             ->latest()
                             ->take(5)
                             ->get();

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'totalEO',
            'totalClients',
            'totalEvents',
            'recentUsers',
            'recentEvents'
        ));
    }
}
