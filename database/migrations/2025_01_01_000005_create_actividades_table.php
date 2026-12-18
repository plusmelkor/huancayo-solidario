<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Actividades de voluntariado publicadas por las organizaciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')->constrained('organizaciones')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('distrito_id')->constrained('distritos')->restrictOnDelete();
            $table->string('titulo', 150);
            $table->text('descripcion');
            $table->string('requisitos', 500)->nullable();
            $table->string('lugar', 200);
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->unsignedSmallInteger('vacantes');
            $table->unsignedSmallInteger('horas_estimadas');
            $table->string('estado', 20)->default('borrador'); // borrador | publicada | cerrada | cancelada
            $table->timestamps();

            $table->index(['estado', 'fecha_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
