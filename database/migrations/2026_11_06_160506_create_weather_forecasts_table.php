<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('weather_forecasts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('garden_id')->constrained()->onDelete('cascade');
        $table->date('forecast_date'); // На какой день прогноз
        $table->float('temp_max')->nullable();
        $table->float('temp_min')->nullable();
        $table->float('precipitation')->nullable(); // Осадки в мм
        $table->float('soil_moisture')->nullable(); // Влажность почвы
        $table->float('evapotranspiration')->nullable(); // Испарение
        $table->timestamps();
        
        // Уникальный индекс, чтобы не дублировать прогноз на один день
        $table->unique(['garden_id', 'forecast_date']); 
    });
    }   
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_forecasts');
    }
};
