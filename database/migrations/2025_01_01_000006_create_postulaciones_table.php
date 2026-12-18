<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Postulaciones de voluntarios a actividades. Al registrar la asistencia se guardan
 * las horas y se genera un código para verificar públicamente la constancia.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('mensaje', 500)->nullable();
            $table->string('estado', 20)->default('pendiente'); // pendiente | aceptada | rechazada | cancelada | asistio | no_asistio
            $table->unsignedSmallInteger('horas')->nullable();
            $table->string('codigo_constancia', 12)->nullable()->unique();
            $table->timestamp('respondida_at')->nullable();
            $table->timestamps();

            $table->unique(['actividad_id', 'user_id']); // un voluntario no postula dos veces a la misma actividad
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
