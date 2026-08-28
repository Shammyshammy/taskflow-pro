<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTwelvedataApiKeyToSettingsContsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->string('twelvedata_api_key')->nullable()->after('use_crypto_feature');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->dropColumn('twelvedata_api_key');
        });
    }
}
