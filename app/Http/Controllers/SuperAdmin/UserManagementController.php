<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    public function index()
    {
        // ✅ Ambil data dari admins (tanpa kolom phone dan address)
        $admins = Admin::select(
            'id',
            'name',
            'email',
            'company',
            'is_active',
            'created_at',
            DB::raw("'admin' as type"),
            DB::raw("'Event Organizer' as role")
        );

        // ✅ Ambil data dari clients (tanpa kolom phone dan address)
        $clients = Client::select(
            'id',
            'name',
            'email',
            'company',
            'is_active',
            'created_at',
            DB::raw("'client' as type"),
            DB::raw("'Client' as role")
        );

        // ✅ Union dan pagination otomatis
        $users = $admins
            ->union($clients)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('superadmin.users.index', compact('users'));
    }

    public function create()
    {
        return view('superadmin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email|unique:clients,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:event_organizer,client',
            'company' => 'nullable|string|max:255',
        ]);

        if ($validated['role'] === 'event_organizer') {
            Admin::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'company' => $validated['company'] ?? null,
                'is_active' => true,
            ]);

            return redirect()->route('superadmin.users.index')
                            ->with('success', 'Event Organizer berhasil ditambahkan!');
        } elseif ($validated['role'] === 'client') {
            Client::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'company' => $validated['company'] ?? null,
                'is_active' => true,
            ]);

            return redirect()->route('superadmin.users.index')
                            ->with('success', 'Client berhasil ditambahkan!');
        }

        return back()->withErrors(['role' => 'Role tidak valid.']);
    }

    public function edit(Request $request, string $id)
    {
        $type = $request->query('type');

        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
            $user->role = 'event_organizer';
            $user->type = 'admin';
        } elseif ($type === 'client') {
            $user = Client::findOrFail($id);
            $user->role = 'client';
            $user->type = 'client';
        } else {
            abort(404, 'User tidak ditemukan');
        }

        return view('superadmin.users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $type = $request->input('type');

        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
        } elseif ($type === 'client') {
            $user = Client::findOrFail($id);
        } else {
            abort(404, 'User tidak ditemukan');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:' . ($type === 'admin' ? 'admins' : 'clients') . ',email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'company' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'User berhasil diupdate!');
    }

    public function destroy(Request $request, string $id)
    {
        $type = $request->query('type');

        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
        } elseif ($type === 'client') {
            $user = Client::findOrFail($id);
        } else {
            abort(404, 'User tidak ditemukan');
        }

        $user->delete();

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'User berhasil dihapus!');
    }

    public function toggleStatus(Request $request, string $id)
    {
        $type = $request->query('type');

        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
        } elseif ($type === 'client') {
            $user = Client::findOrFail($id);
        } else {
            abort(404, 'User tidak ditemukan');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return back()->with('success', "User berhasil {$status}!");
    }
}
