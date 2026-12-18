<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Area;
use App\Models\Distrito;
use App\Models\User;
use Database\Seeders\CatalogoSeeder;

/**
 * Ayudas para crear datos de prueba.
 */
trait CreaDatos
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
    }

    protected function usuarioOrganizacion(bool $verificada = true): User
    {
        return User::factory()->organizacion($verificada)->create();
    }

    protected function voluntario(): User
    {
        return User::factory()->create();
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    protected function actividad(User $responsable, array $datos = []): Actividad
    {
        return $responsable->organizacion->actividades()->create(array_merge([
            'area_id' => Area::first()->id,
            'distrito_id' => Distrito::first()->id,
            'titulo' => 'Reforzamiento escolar en El Tambo',
            'descripcion' => 'Apoyo con tareas de matemática a niños de primaria del barrio.',
            'lugar' => 'Local comunal La Esperanza',
            'fecha_inicio' => now()->addDays(3),
            'fecha_fin' => now()->addDays(3)->addHours(3),
            'vacantes' => 2,
            'horas_estimadas' => 3,
            'estado' => Actividad::PUBLICADA,
        ], $datos));
    }

    /** Datos válidos para el formulario de actividad. */
    protected function formularioActividad(array $cambios = []): array
    {
        return array_merge([
            'area_id' => Area::first()->id,
            'distrito_id' => Distrito::first()->id,
            'titulo' => 'Limpieza del río Shullcas',
            'descripcion' => 'Recojo de residuos sólidos en la ribera del río con materiales entregados por el colectivo.',
            'requisitos' => 'Ropa cómoda',
            'lugar' => 'Puente Huancayo',
            'fecha_inicio' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'fecha_fin' => now()->addDays(5)->addHours(4)->format('Y-m-d\TH:i'),
            'vacantes' => 10,
            'horas_estimadas' => 4,
            'estado' => Actividad::PUBLICADA,
        ], $cambios);
    }
}
