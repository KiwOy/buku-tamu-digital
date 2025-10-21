<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isEventOrganizer()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Coba login dengan email atau name
        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        if (Auth::attempt([$loginField => $credentials['username'], 'password' => $credentials['password']])) {
            $user = Auth::user();
            
            // Cek role dan status aktif
            if ($user->isEventOrganizer() && $user->is_active) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }
            
            Auth::logout();
            
            if (!$user->is_active) {
                throw ValidationException::withMessages([
                    'username' => ['Akun Anda telah dinonaktifkan.'],
                ]);
            }
            
            throw ValidationException::withMessages([
                'username' => ['Akses ditolak. Anda bukan Event Organizer.'],
            ]);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->except('password'));
    }

    public function showRegisterForm()
    {
        return view('auth.admin.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'event_organizer',
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')
                        ->with('success', 'Registrasi berhasil!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}
