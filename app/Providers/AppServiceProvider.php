<?php

namespace App\Providers;

use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;
use Illuminate\Support\Facades\View;
use App\Models\Settings;
use App\Models\TermsPrivacy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage as FacadesStorage;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            FacadesStorage::extend('sftp', function ($app, $config) {
                return new Filesystem(new SftpAdapter($config));
            });
        } catch (\Exception $e) {
            // SFTP extension not available, skip
        }

        Paginator::useBootstrap();

        // Explicitly register Livewire components that are still used
        // Comment out or remove components that no longer exist
        Livewire::component('admin.manage-users', \App\Http\Livewire\Admin\ManageUsers::class);
        
        // Comment out components that might not exist
        // Livewire::component('admin.buy-slot', \App\Http\Livewire\Admin\BuySlot::class);
        // Livewire::component('admin.software-module', \App\Http\Livewire\Admin\SoftwareModule::class);
        // Livewire::component('admin.theme-display', \App\Http\Livewire\Admin\ThemeDisplay::class);
        // Livewire::component('admin.trading-payment', \App\Http\Livewire\Admin\TradingPayment::class);
        // Livewire::component('admin.admin-notifications', \App\Http\Livewire\Admin\AdminNotifications::class);
        // Livewire::component('admin.admin-notifications-count', \App\Http\Livewire\Admin\AdminNotificationsCount::class);
        // Livewire::component('user.crypto-payment', \App\Http\Livewire\User\CryptoPayment::class);
        // Livewire::component('user.crypto-withdaw', \App\Http\Livewire\User\CryptoWithdaw::class);
        // Livewire::component('user.investment-plan', \App\Http\Livewire\User\InvestmentPlan::class);
        // Livewire::component('user.new-deposit', \App\Http\Livewire\User\NewDeposit::class);
        // Livewire::component('user.subscribe-to-signal', \App\Http\Livewire\User\SubscribeToSignal::class);
        // Livewire::component('user.notifications', \App\Http\Livewire\User\Notifications::class);
        // Livewire::component('user.notifications-count', \App\Http\Livewire\User\NotificationsCount::class);
        // Livewire::component('user.system-courses', \App\Http\Livewire\User\SystemCourses::class);

        // Sharing settings with all view
        try {
            $settings = Settings::where('id', '1')->first();
            
            // Create a default settings object if none exists
            if (!$settings) {
                $settings = new Settings();
                $settings->site_name = 'TaskFlow Pro';
                $settings->modules = '[]';
                $settings->save();
            }

            $terms = TermsPrivacy::find(1);
            if (!$terms) {
                $terms = new TermsPrivacy();
                $terms->description = 'Default terms and conditions.';
                $terms->useterms = 'yes';
                $terms->save();
            }

            View::share('settings', $settings);
            View::share('terms', $terms);
            View::share('moresettings', null); // SettingsCont is removed
            View::share('mod', $settings->modules ?? '[]');
        } catch (\Exception $e) {
            // Log error but don't crash
            \Log::error('AppServiceProvider error: ' . $e->getMessage());
            
            // Share default values
            View::share('settings', null);
            View::share('terms', null);
            View::share('moresettings', null);
            View::share('mod', '[]');
        }
    }
}