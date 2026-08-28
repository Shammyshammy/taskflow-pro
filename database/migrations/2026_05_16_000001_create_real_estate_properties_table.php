<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('real_estate_properties', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('location');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable();       // gallery: [{label, url}]
            $table->json('features')->nullable();     // ["3 beds", "2 baths", ...]
            $table->string('property_value')->nullable(); // display only, e.g. "$2,400,000"
            $table->decimal('roi_percentage', 5, 2)->default(0);
            $table->unsignedInteger('total_tokens')->default(0);
            $table->unsignedInteger('tokens_sold')->default(0);
            $table->decimal('token_price', 15, 2)->default(0);
            $table->decimal('min_investment', 15, 2)->default(0);
            $table->decimal('max_investment', 15, 2)->default(0);
            $table->string('increment_interval')->default('Daily'); // Hourly|Daily|Weekly|Monthly
            $table->string('increment_type')->default('Percentage'); // Percentage|Fixed
            $table->decimal('increment_amount', 10, 4)->default(0);
            $table->unsignedInteger('expiration_days')->default(365);
            $table->string('tag')->nullable(); // HOT|NEW|TOP
            $table->string('status')->default('active'); // active|inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('real_estate_properties');
    }
};
