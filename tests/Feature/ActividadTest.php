<?php

namespace Tests\Feature;

use App\Models\Actividad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActividadTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    public function test_una_organizacion_verificada_publica_y_la_actividad_es_visible(): void
    {
        $org = $this->usuarioOrganizacion();

        $this->actingAs($org)
            ->post(route('org.actividades.store'), $this->formularioActividad())
            ->assertRedirect(route('org.actividades.index'));

        $this->assertDatabaseHas('actividades', ['titulo' => 'Limpieza del río Shullcas', 'estado' => 'publicada']);
        $this->get('/actividades')->assertSee('Limpieza del río Shullcas');
    }

    public function test_una_organizacion_sin_verificar_no_puede_publicar_pero_si_guardar_borrador(): void
    {
        $org = $this->usuarioOrganizacion(verificada: false);

        $this->actingAs($org)
            ->post(route('org.actividades.store'), $this->formularioActividad())
            ->assertSessionHasErrors('estado');
        $this->assertDatabaseCount('actividades', 0);

        $this->actingAs($org)
            ->post(route('org.actividades.store'), $this->formularioActividad(['estado' => 'borrador']))
            ->assertRedirect();
        $this->assertDatabaseHas('actividades', ['estado' => 'borrador']);
    }

    public function test_los_borradores_no_son_publicos(): void
    {
        $org = $this->usuarioOrganizacion();
        $borrador = $this->actividad($org, ['estado' => Actividad::BORRADOR, 'titulo' => 'Actividad en preparación']);

        $this->get('/actividades')->assertDontSee('Actividad en preparación');
        $this->get(route('actividades.show', $borrador))->assertForbidden();
        $this->actingAs($org)->get(route('actividades.show', $borrador))->assertOk();
    }

    public function test_una_organizacion_no_puede_editar_ni_borrar_actividades_ajenas(): void
    {
        $duena = $this->usuarioOrganizacion();
        $otra = $this->usuarioOrganizacion();
        $actividad = $this->actividad($duena);

        $this->actingAs($otra)->get(route('org.actividades.edit', $actividad))->assertForbidden();
        $this->actingAs($otra)->put(route('org.actividades.update', $actividad), $this->formularioActividad())->assertForbidden();
        $this->actingAs($otra)->delete(route('org.actividades.destroy', $actividad))->assertForbidden();
        $this->assertDatabaseHas('actividades', ['id' => $actividad->id]);
    }

    public function test_la_fecha_de_fin_debe_ser_posterior_al_inicio(): void
    {
        $org = $this->usuarioOrganizacion();

        $this->actingAs($org)
            ->post(route('org.actividades.store'), $this->formularioActividad([
                'fecha_fin' => now()->addDays(4)->format('Y-m-d\TH:i'),
            ]))
            ->assertSessionHasErrors('fecha_fin');
    }

    public function test_los_paneles_se_protegen_por_rol(): void
    {
        $this->get(route('org.panel'))->assertRedirect(route('login'));

        $this->actingAs($this->voluntario())->get(route('org.panel'))->assertForbidden();
        $this->actingAs($this->voluntario())->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->usuarioOrganizacion())->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->usuarioOrganizacion())->get(route('org.panel'))->assertOk();
    }
}
