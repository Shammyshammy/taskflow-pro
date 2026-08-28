<?php

use App\Http\Controllers\Admin\ClearCacheController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\Settings;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use App\Http\Controllers\AutoTaskController;
use App\Http\Controllers\AutoRoiController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\LanguageController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/admin/web.php';
require __DIR__ . '/admin/notification.php';
require __DIR__ . '/user/web.php';
require __DIR__ . '/user/plan-routes.php';
//require __DIR__ . '/botman.php';

// Language Routes
Route::post('/change-language', [LanguageController::class, 'changeLanguage'])->name('change.language');
Route::get('/language/{locale}', [LanguageController::class, 'switchLanguage'])->name('language.switch');
Route::get('/current-language', [LanguageController::class, 'getCurrentLanguage'])->name('current.language');

// CSRF Token Refresh Route
Route::get('/refresh-csrf', function () {
    return response()->json([
        'csrf_token' => csrf_token(),
        'config' => [
            'refreshInterval' => config('csrf-refresh.refresh_interval', 60),
            'warningTime' => config('csrf-refresh.warning_time', 10),
            'maxRetries' => config('csrf-refresh.max_retries', 3),
            'autoRefreshEnabled' => config('csrf-refresh.auto_refresh_enabled', true),
            'retryOn419' => config('csrf-refresh.retry_on_419', true),
            'showWarnings' => config('csrf-refresh.show_warnings', true),
        ]
    ]);
})->name('refresh.csrf');




//cron url
Route::get('/cron', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }
    app(AutoTaskController::class)->autotopup();
    return 'OK';
})->name('cron');

Route::get('/run-crypto-update', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    \Artisan::call('update:crypto');
    return 'Crypto prices updated.';
});



Route::get('/copytrade', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    \Artisan::call('copytrade:generate-profits');
    return 'Crypto trade updated.';
});


Route::get('/run-market-update', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    Artisan::call('update:market');
    return 'Market instruments updated.';
});

Route::get('/cronalgo', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    $results = [];

    try {
        \Artisan::call('update:crypto');
        $results[] = 'update:crypto - OK';
    } catch (\Exception $e) {
        $results[] = 'update:crypto - FAILED: ' . $e->getMessage();
    }

    try {
        \Artisan::call('plans:process-roi');
        $results[] = 'plans:process-roi - OK';
    } catch (\Exception $e) {
        $results[] = 'plans:process-roi - FAILED: ' . $e->getMessage();
    }

    try {
        \Artisan::call('auto:run-tasks');
        $results[] = 'auto:run-tasks - OK';
    } catch (\Exception $e) {
        $results[] = 'auto:run-tasks - FAILED: ' . $e->getMessage();
    }

    try {
        \Artisan::call('copytrade:generate-profits');
        $results[] = 'copytrade:generate-profits - OK';
    } catch (\Exception $e) {
        $results[] = 'copytrade:generate-profits - FAILED: ' . $e->getMessage();
    }

    try {
        \Artisan::call('realestate:process-roi');
        $results[] = 'realestate:process-roi - OK';
    } catch (\Exception $e) {
        $results[] = 'realestate:process-roi - FAILED: ' . $e->getMessage();
    }

    return implode("\n", $results);
});

Route::get('/crontwelvedata', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    set_time_limit(900);

    try {
        \Artisan::call('update:twelvedata');
        return 'update:twelvedata - OK';
    } catch (\Exception $e) {
        return 'update:twelvedata - FAILED: ' . $e->getMessage();
    }
});

Route::get('/fetchMarket', function () {
    if (request('key') !== env('CRON_KEY')) {
        abort(403, 'Unauthorized');
    }

    \Artisan::call('schedule:run');
    return 'Schedule run executed.';
});
// Bulk bot trading - generate 20 trades for each bot
// Route::get('/cron/bulk-bot-trades/{trades?}', [AutoTaskController::class, 'generateBulkBotTrades'])->name('cron.bulk.bot.trades');

//new plan system cron url
Route::get('/cron/roi', [AutoRoiController::class, 'processAutomaticRoi'])->name('cron.roi');
//Front Pages Route
//Front Pages Route
Route::get('/', [HomePageController::class, 'index'])->name('home');

// Account Blocked Page
Route::get('/account-blocked', function () {
    $settings = \App\Models\Settings::first();
    return view('auth.account-blocked', compact('settings'));
})->name('account.blocked');

Route::get('terms', [HomePageController::class, 'terms'] )->name('terms');
Route::get('privacy',[HomePageController::class, 'privacy'])->name('privacy');
Route::get('about', [HomePageController::class, 'about'])->name('about');
Route::get('contacts',[HomePageController::class, 'contact'])->name('contacts');
Route::get('contact',[HomePageController::class, 'contact'])->name('contact');
Route::get('faq', [HomePageController::class, 'faq'])->name('faq');
Route::get('why-us', [HomePageController::class, 'whyus'])->name('why-us');
Route::get('regulation', [HomePageController::class, 'regulation'])->name('regulation');
Route::get('etfs', [HomePageController::class, 'etfs'])->name('etfs');
Route::get('forex', [HomePageController::class, 'forex'])->name('forex');

Route::get('for-traders', [HomePageController::class, 'fortrader'])->name('fortrader');
Route::get('trading-conditions', [HomePageController::class, 'terms'])->name('trading_conditions');
Route::get('cryptocurrencies', [HomePageController::class, 'cryptocurrencies'])->name('cryptocurrencies');
Route::get('indices', [HomePageController::class, 'indices'])->name('indices');
Route::get('shares', [HomePageController::class, 'shares'])->name('shares');
Route::get('nfts', [HomePageController::class, 'nfts'])->name('nfts');
Route::get('trade', [HomePageController::class, 'trade'])->name('trade');

Route::get('automate', [HomePageController::class, 'automate'])->name('automate');
Route::get('copy', [HomePageController::class, 'copy'])->name('copy');
Route::get('tradings', function(){
    return view('home.about');
});

Route::get('trading', function(){
    return view('home.about');
});

Route::get('terms', function(){
    return view('home.terms');
});

Route::get('index', function(){
    return view('home.index');
});

