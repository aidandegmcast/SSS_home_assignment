<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_models', function (Blueprint $table) {
            $table->enum('type', ['city_car', 'hatchback', 'saloon', 'suv', 'sports', 'pickup', 'van'])
                  ->default('hatchback');
            $table->enum('tier', ['economy', 'mid_range', 'luxury', 'exotic', 'classic'])
                  ->default('mid_range');
        });
    }

    public function down(): void
    {
        Schema::table('car_models', function (Blueprint $table) {
            $table->dropColumn(['type', 'tier']);
        });
    }
};