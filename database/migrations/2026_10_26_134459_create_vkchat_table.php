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
        Schema::create('vkchats', function (Blueprint $table) {
             $table->id(); // Первичный ключ (обязательно)
            
            // Связь с пользователем
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // ID диалога (peer_id), а не пользователя
            $table->unsignedBigInteger('peer_id')->unique(); 
            
            // Состояние диалога
            $table->string('state')->default('start');
            
            $table->timestamps(); // created_at и updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vkchats'); 
    }
};