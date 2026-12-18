<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Organizaciones sociales (ONG, parroquias, comedores, colectivos, instituciones).
 * Cada organización tiene un usuario responsable y debe ser verificada por el administrador
 * antes de publicar actividades.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nombre', 150);
            $table->string('tipo', 40); // ong | comedor | parroquia | colectivo | institucion | otro
            $table->string('ruc', 11)->nullable();
            $table->text('descripcion');
            $table->string('direccion', 200)->nullable();
            $table->foreignId('distrito_id')->nullable()->constrained('distritos')->nullOnDelete();
            $table->string('telefono', 15)->nullable();
            $table->string('email_contacto', 150)->nullable();
            $table->boolean('verificada')->default(false);
            $table->timestamp('verificada_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizaciones');
    }
};
