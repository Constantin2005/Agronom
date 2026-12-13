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
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Огурец, Томат, ...
            $table->float('kc_coefficient')->default(1.0);// Коэффициент расхода воды
            $table->integer('frost_resistance')->default(0); // До какой нижней границы темепературы выдерживает растение
            $table->integer('heat_resistance')->default(25); // До какой верхней границы темепературы выдерживает растение
            $table->integer('temperature_for_covering')->default(10); // температура, при которой культура растёт, но лучше укрыть
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
