<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('real_estate_investments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('property_id');
            $table->decimal('amount', 15, 2);
            $table->unsignedInteger('tokens')->default(0);
            $table->decimal('profit_earned', 15, 2)->default(0);
            $table->string('status')->default('active'); // active|expired|cancelled
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expire_date')->nullable();
            $table->timestamp('last_growth')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('property_id')->references('id')->on('real_estate_properties')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('real_estate_investments');
    }
};
