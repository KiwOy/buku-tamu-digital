<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('client.login');
        }

        $user = Auth::user();

        if (!$user->isClient()) {
            Auth::logout();
            return redirect()->route('client.login')
                           ->with('error', 'Akses ditolak. Anda bukan Client.');
        }

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('client.login')
                           ->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        return $next($request);
    }
}
