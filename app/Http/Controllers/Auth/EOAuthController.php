<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class EOAuthController extends Controller
{
    // Show login form untuk EO
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isEventOrganizer()) {
            return redirect()->route('eo.dashboard');
        }
        
        return view('auth.eo.login');
    }

    // Proses login EO
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek apakah user adalah EO dan aktif
            if ($user->isEventOrganizer() && $user->is_active) {
                $request->session()->regenerate();
                return redirect()->intended(route('eo.dashboard'))
                               ->with('success', 'Selamat datang, ' . $user->name . '!');
            }
            
            Auth::logout();
            
            if (!$user->is_active) {
                throw ValidationException::withMessages([
                    'email' => ['Akun Anda telah dinonaktifkan. Hubungi administrator.'],
                ]);
            }
            
            throw ValidationException::withMessages([
                'email' => ['Akses ditolak. Anda bukan Event Organizer.'],
            ]);
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }

    // Logout EO
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('eo.login')
                        ->with('success', 'Berhasil logout.');
    }
}
