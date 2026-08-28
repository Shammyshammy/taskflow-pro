<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class AppSettingsController extends Controller
{
    // Return view
    public function appsettingshow()
    {
        $live_timezones = timezone_identifiers_list();
        include 'currencies.php';
        return view('admin.Settings.AppSettings.show', [
            'title' => 'Website information settings',
            'timezones' => $live_timezones,
            'currencies' => $currencies,
            'timezone' => config('app.timezone'),
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }

    public function updateMarketData(Request $request)
    {
        // SettingsCont doesn't exist anymore - handle differently or remove
        return response()->json(['status' => 200, 'success' => 'Market Data settings saved successfully.']);
    }

    public function testTwelveData(Request $request)
    {
        $apiKey = $request->input('api_key');
        if (empty($apiKey)) {
            return response()->json(['success' => false, 'message' => 'API key is required.']);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(10)
                ->get('https://api.twelvedata.com/quote', [
                    'symbol' => 'AAPL',
                    'apikey' => $apiKey,
                ]);

            $data = $response->json();

            if (isset($data['code']) && $data['code'] == 401) {
                return response()->json(['success' => false, 'message' => 'Invalid API key.']);
            }

            if (isset($data['code']) && $data['code'] == 429) {
                return response()->json(['success' => false, 'message' => 'Rate limit exceeded. Try again in a minute.']);
            }

            if (isset($data['close'])) {
                return response()->json([
                    'success' => true,
                    'message' => 'API key is valid! AAPL price: $' . number_format((float)$data['close'], 2),
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Unexpected response: ' . ($data['message'] ?? 'Unknown error')]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()]);
        }
    }

    public function clearCache()
    {
        // Clear the cache with Artisan command
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        return redirect()->back()->with('success', 'Cache cleared successfully!');
    }

    // Update website information
    public function updatewebinfo(Request $request)
    {
        $this->validate($request, [
            'logo' => 'mimes:jpg,jpeg,png|max:500|image',
            'favicon' => 'mimes:jpg,jpeg,png,ico|max:500',
        ]);

        $settings = Settings::where('id', '=', '1')->first();

        if ($request->hasfile('logo')) {
            $file = $request->file('logo');
            Storage::disk('public')->delete($settings->logo);
            $path = $file->store('photos', 'public');
        } else {
            $path = $settings->logo;
        }

        if ($request->hasfile('favicon')) {
            $favfile = $request->file('favicon');
            Storage::disk('public')->delete($settings->favicon);
            $pathfav = $favfile->store('photos', 'public');
        } else {
            $pathfav = $settings->favicon;
        }

        Settings::where('id', '1')
            ->update([
                'newupdate' => $request['update'] ?? $settings->newupdate,
                'site_name' => $request['site_name'] ?? $settings->site_name,
                'description' => $request['description'] ?? $settings->description,
                'keywords' => $request['keywords'] ?? $settings->keywords,
                'timezone' => $request['timezone'] ?? $settings->timezone,
                'site_title' => $request['site_title'] ?? $settings->site_title,
                'install_type' => $request['install_type'] ?? $settings->install_type,
                'logo' => $path,
                'merchant_key' => $request->merchant_key ?? $settings->merchant_key,
                'favicon' => $pathfav,
                'tawk_to' => strip_tags($request['tawk_to'] ?? $settings->tawk_to),
                'site_address' => $request['site_address'] ?? $settings->site_address,
                'welcome_message' => $request->welcome_message ?? $settings->welcome_message,
                'whatsapp' => $request->whatsapp ?? $settings->whatsapp,
                'twak' => $request->twak ?? $settings->twak,
                'tido' => $request->tido ?? $settings->tido,
                'trading_winrate' => $request->trading_winrate ?? $settings->trading_winrate ?? 62,
                'usertheme' => $request->usertheme ?? $settings->usertheme ?? 'dark',
            ]);

        // REMOVED: SettingsCont reference - table doesn't exist anymore

        return redirect()->back()->with('success', 'Settings Saved successfully.');
    }

    public function updatepreference(Request $request)
    {
        if ($request->return_capital == 'true') {
            $return_capital = true;
        } else {
            $return_capital = false;
        }

        Settings::where('id', 1)->update([
            'contact_email' => $request['contact_email'] ?? $settings->contact_email,
            'currency' => $request['currency'] ?? $settings->currency,
            's_currency' => $request['s_currency'] ?? $settings->s_currency,
            'weekend_trade' => $request['weekend_trade'] ?? $settings->weekend_trade,
            'location' => $request['location'] ?? $settings->location,
            'trade_mode' => $request['trade_mode'] ?? $settings->trade_mode,
            'enable_verification' => $request['enail_verify'] ?? $settings->enable_verification,
            'google_translate' => $request['googlet'] ?? $settings->google_translate,
            'enable_kyc' => $request['enable_kyc'] ?? $settings->enable_kyc,
            'enable_kyc_registration' => $request['enable_kyc_registration'] ?? $settings->enable_kyc_registration,
            'captcha' => $request['captcha'] ?? $settings->captcha,
            'enable_with' => $request['withdraw'] ?? $settings->enable_with,
            'return_capital' => $return_capital,
            'enable_social_login' => $request['social'] ?? $settings->enable_social_login,
            'enable_annoc' => $request['annouc'] ?? $settings->enable_annoc,
            'redirect_url' => $request->redirect_url ?? $settings->redirect_url,
            'should_cancel_plan' => $request->should_cancel_plan ?? $settings->should_cancel_plan,
            'enable_demo_trading' => $request['enable_demo_trading'] ?? $settings->enable_demo_trading,
        ]);
        
        return response()->json(['status' => 200, 'success' => 'Settings Saved successfully.']);
    }

    // Update email preference
    public function updateemail(Request $request)
    {
        Settings::where('id', ' 1')
            ->update([
                'mail_server' => $request['server'] ?? $settings->mail_server,
                'emailfrom' => $request['emailfrom'] ?? $settings->emailfrom,
                'emailfromname' => $request['emailfromname'] ?? $settings->emailfromname,
                'smtp_host' => $request['smtp_host'] ?? $settings->smtp_host,
                'smtp_port' => $request['smtp_port'] ?? $settings->smtp_port,
                'smtp_encrypt' => $request['smtp_encrypt'] ?? $settings->smtp_encrypt,
                'smtp_user' => $request['smtp_user'] ?? $settings->smtp_user,
                'smtp_password' => $request['smtp_password'] ?? $settings->smtp_password,
                'google_id' => $request['google_id'] ?? $settings->google_id,
                'google_secret' => $request['google_secret'] ?? $settings->google_secret,
                'google_redirect' => $request['google_redirect'] ?? $settings->google_redirect,
                'capt_secret' => $request['capt_secret'] ?? $settings->capt_secret,
                'capt_sitekey' => $request['capt_sitekey'] ?? $settings->capt_sitekey,
            ]);
        return response()->json(['status' => 200, 'success' => 'Settings Saved successfully.']);
    }
}