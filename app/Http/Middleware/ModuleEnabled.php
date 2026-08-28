<?php

namespace App\Http\Middleware;

use App\Models\Settings;
use Closure;
use Illuminate\Http\Request;

class ModuleEnabled
{
    /**
     * Block the request if the given module is disabled in the settings modules JSON.
     *
     * Usage in routes:  ->middleware('module.enabled:real_estate')
     */
    public function handle(Request $request, Closure $next, string $module)
    {
        $settings = Settings::find(1);

        $enabled = $settings && isset($settings->modules[$module])
            ? (bool) $settings->modules[$module]
            : false;

        if (!$enabled) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This feature is not available.'], 403);
            }
            return redirect()->route('dashboard')
                ->with('message', 'This feature is currently unavailable.');
        }

        return $next($request);
    }
}
