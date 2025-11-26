<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'admin/scanner/verify',  // ✅ Only scanner route
        'api/*',                 // ✅ All API routes
        'guest/*/scan',          // ✅ Guest scan routes
    ];
}
