<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ── Global middleware ──────────────────────────────────────────────
        // TrustProxies is now configured inline; no separate Kernel needed.
        $middleware->trustProxies(at: '*');

        // ── Web group additions (appended after Laravel's defaults) ────────
        $middleware->web(append: [
            \Laravel\Jetstream\Http\Middleware\AuthenticateSession::class,
            \App\Http\Middleware\HandleCsrfTokenMismatch::class,
            \App\Http\Middleware\BlockIpAddressMiddleware::class,
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\CheckBannedUser::class,
        ]);

        // ── CSRF exceptions (moved from VerifyCsrfToken::$except) ─────────
        $middleware->validateCsrfTokens(except: [
            'get-started/',
            'refresh-csrf',
        ]);

        // ── Named middleware aliases (moved from Kernel::$routeMiddleware) ─
        $middleware->alias([
            '2fa'            => \App\Http\Middleware\TwoFactorVerify::class,
            'isadmin'        => \App\Http\Middleware\EnsureIsAdmin::class,
            'complete.kyc'   => \App\Http\Middleware\EnsureKycIsCompleted::class,
            'check.banned'   => \App\Http\Middleware\CheckBannedUser::class,
            'adminguest'     => \App\Http\Middleware\RedirectIfAdminIsLoggedIIn::class,
            'module.enabled' => \App\Http\Middleware\ModuleEnabled::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception rendering/reporting from app/Exceptions/Handler.php
        // The Handler class itself is kept for any future customisation.
    })
    ->create();
