<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure the real_estate key exists in the settings modules JSON column.
     * Does NOT overwrite any existing module flags.
     */
    public function up(): void
    {
        $settings = DB::table('settings')->where('id', 1)->first();

        if (!$settings) {
            return;
        }

        $modules = json_decode($settings->modules ?? '{}', true) ?? [];

        if (!array_key_exists('real_estate', $modules)) {
            $modules['real_estate'] = true; // enabled by default

            DB::table('settings')
                ->where('id', 1)
                ->update(['modules' => json_encode($modules)]);
        }
    }

    public function down(): void
    {
        $settings = DB::table('settings')->where('id', 1)->first();

        if (!$settings) {
            return;
        }

        $modules = json_decode($settings->modules ?? '{}', true) ?? [];
        unset($modules['real_estate']);

        DB::table('settings')
            ->where('id', 1)
            ->update(['modules' => json_encode($modules)]);
    }
};
