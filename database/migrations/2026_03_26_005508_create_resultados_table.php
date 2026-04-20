<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('resultados', function (Blueprint $table) {
        $table->id();
        $table->string('torneo_nombre');
        $table->string('juego'); // Nuevo campo
        $table->string('primero'); // 1er lugar
        $table->string('segundo'); // 2do lugar
        $table->string('tercero')->nullable(); // 3er lugar (opcional)
        $table->string('premio')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};