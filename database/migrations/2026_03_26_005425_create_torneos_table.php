<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('equipo'); // Campo para el equipo que jugará
            $table->string('juego');
            $table->date('fecha');
            $table->string('estatus')->default('Proximamente');
            $table->string('descripcion')->nullable(); // Usado para el nombre del Líder
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};