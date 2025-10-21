<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ClientAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isClient()) {
            return redirect()->route('client.dashboard');
        }
        
        return view('auth.client.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            if ($user->isClient() && $user->is_active) {
                $request->session()->regenerate();
                return redirect()->intended(route('client.dashboard'));
            }
            
            Auth::logout();
            
            if (!$user->is_active) {
                throw ValidationException::withMessages([
                    'email' => ['Akun Anda telah dinonaktifkan.'],
                ]);
            }
            
            throw ValidationException::withMessages([
                'email' => ['Access denied. Client only.'],
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('client.login');
    }
}
