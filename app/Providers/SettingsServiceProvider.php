<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Settings;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            $settings = Settings::where('id', '1')->first();
            
            if ($settings) {
                // Set configuration values at run time
                config([
                    'app.timezone' => $settings->timezone ?? 'UTC',
                    'app.name' => $settings->site_name ?? 'TaskFlow Pro',
                    'app.url' => $settings->site_address ?? env('APP_URL'),
                ]);

                // Only set mail config if SMTP is configured
                if (!empty($settings->smtp_host)) {
                    config([
                        'mail.mailers.smtp.host' => $settings->smtp_host,
                        'mail.mailers.smtp.port' => $settings->smtp_port,
                        'mail.mailers.smtp.encryption' => $settings->smtp_encrypt,
                        'mail.mailers.smtp.username' => $settings->smtp_user,
                        'mail.mailers.smtp.password' => $settings->smtp_password,
                        'mail.default' => $settings->mail_server ?? 'smtp',
                        'mail.from.address' => $settings->emailfrom,
                        'mail.from.name' => $settings->emailfromname,
                    ]);
                }

                // Google services
                if (!empty($settings->google_id)) {
                    config([
                        'services.google.client_id' => $settings->google_id,
                        'services.google.client_secret' => $settings->google_secret,
                        'services.google.redirect' => $settings->google_redirect,
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log error but don't crash the application
            \Log::error('SettingsServiceProvider error: ' . $e->getMessage());
        }
    }
}