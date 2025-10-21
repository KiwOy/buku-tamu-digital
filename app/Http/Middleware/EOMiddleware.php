<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EOMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('eo.login');
        }

        $user = Auth::user();

        if (!$user->isEventOrganizer()) {
            Auth::logout();
            return redirect()->route('eo.login')
                           ->with('error', 'Akses ditolak. Anda bukan Event Organizer.');
        }

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('eo.login')
                           ->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        return $next($request);
    }
}
