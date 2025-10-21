<?php

protected function redirectTo(Request $request): ?string
{
    if (! $request->expectsJson()) {
        // Cek prefix URL untuk redirect yang tepat
        if ($request->is('superadmin/*')) {
            return route('superadmin.login');
        }
        if ($request->is('client/*')) {
            return route('client.login');
        }
        return route('admin.login');
    }
    return null;
}

