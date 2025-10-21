<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('superadmin.login');
        }

        if (!Auth::user()->isSuperAdmin()) {
            Auth::logout();
            return redirect()->route('superadmin.login')
                           ->with('error', 'Akses ditolak. Anda bukan Super Admin.');
        }

        return $next($request);
    }
}
