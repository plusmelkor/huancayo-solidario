<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega a la tabla users de Laravel los campos propios del sistema.
 * Solo se piden los datos mínimos necesarios (principio de proporcionalidad, Ley 29733).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('rol', 20)->default('voluntario')->after('password'); // voluntario | organizacion | admin
            $table->string('telefono', 15)->nullable()->after('rol');
            $table->foreignId('distrito_id')->nullable()->after('telefono')
                ->constrained('distritos')->nullOnDelete();
            $table->string('habilidades', 255)->nullable()->after('distrito_id');
            $table->boolean('activo')->default(true)->after('habilidades');
            $table->timestamp('acepto_privacidad_at')->nullable()->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('distrito_id');
            $table->dropColumn(['rol', 'telefono', 'habilidades', 'activo', 'acepto_privacidad_at']);
        });
    }
};
