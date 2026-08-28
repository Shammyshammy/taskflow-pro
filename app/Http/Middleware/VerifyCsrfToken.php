<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        'get-started/',
        // Removed broad external URL exception - only keep local paths
        // 'https://onlinetrader.sharedwithexpose.com/get-started',
        'refresh-csrf' // Allow CSRF token refresh without CSRF check
    ];
}
