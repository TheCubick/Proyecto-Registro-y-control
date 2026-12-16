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
        // Crea la tabla al migrar.
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            // Claves foráneas; ON DELETE CASCADE: al borrar el padre se borran sus visitas.
            $table->foreignId('visitor_id')->constrained('visitors')->onDelete('cascade');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('reason');
            $table->string('badge_number')->nullable();
            // Hora de entrada obligatoria; la salida queda en NULL mientras la persona sigue dentro.
            $table->timestamp('entry_time');
            $table->timestamp('exit_time')->nullable();
            // Estado de la visita; por defecto 'dentro'.
            $table->enum('status', ['dentro', 'completado', 'cancelado'])->default('dentro');
            // Columnas created_at y updated_at.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revierte la migración (migrate:rollback).
        Schema::dropIfExists('visits');
    }
};
