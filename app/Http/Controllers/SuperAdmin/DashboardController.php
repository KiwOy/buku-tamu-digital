<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Client;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ Hitung total user dari admins dan clients
        $totalAdmins = Admin::count();
        $totalClients = Client::count();
        $totalUsers = $totalAdmins + $totalClients;

        // ✅ Hitung Event Organizers (dari tabel admins)
        $eventOrganizers = $totalAdmins;

        // ✅ Hitung Clients
        $clients = $totalClients;

        // ✅ Hitung Total Events
        $totalEvents = Event::count();

        // ✅ Recent Users (gabungan dari admins dan clients)
        $recentAdmins = Admin::latest()
            ->limit(5)
            ->get()
            ->map(function ($admin) {
                return (object) [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'role' => 'Event Organizer',
                    'is_active' => $admin->is_active,
                    'created_at' => $admin->created_at,
                    'type' => 'admin',
                ];
            });

        $recentClients = Client::latest()
            ->limit(5)
            ->get()
            ->map(function ($client) {
                return (object) [
                    'id' => $client->id,
                    'name' => $client->name,
                    'email' => $client->email,
                    'role' => 'Client',
                    'is_active' => $client->is_active,
                    'created_at' => $client->created_at,
                    'type' => 'client',
                ];
            });

        // ✅ Gabungkan dan sort by created_at
        $recentUsers = $recentAdmins
            ->merge($recentClients)
            ->sortByDesc('created_at')
            ->take(5);

        // ✅ Recent Events
        $recentEvents = Event::with('admin')
            ->latest()
            ->limit(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'eventOrganizers',
            'clients',
            'totalEvents',
            'recentUsers',
            'recentEvents'
        ));
    }
}
