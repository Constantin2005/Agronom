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
        Schema::create('plantings', function (Blueprint $table)
        {
            $table->id();
            $table->foreignId('garden_id')->constrained()->onDelete('cascade'); // Привязка к огороду
            $table->string('name'); //Название культуры
            $table->date('planted_at'); //Дата посадки
            $table->string('ground_type'); //Теплица или открытый грунт
            $table->timestamps();
        }); 
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantings');
    }
};
