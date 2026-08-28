<?php

// Debug route — auth-protected, local/development only (loaded by RouteServiceProvider)
Route::middleware(['auth'])->group(function () {
    Route::get('debug-trading-history', [\App\Http\Controllers\User\DebugController::class, 'debugTradingHistory'])->name('debug.tradinghistory');
});

