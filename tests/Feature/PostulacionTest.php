<?php

namespace Tests\Feature;

use App\Models\Postulacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostulacionTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    public function test_un_voluntario_postula_una_sola_vez(): void
    {
        $actividad = $this->actividad($this->usuarioOrganizacion());
        $voluntario = $this->voluntario();

        $this->actingAs($voluntario)
            ->post(route('voluntario.postulaciones.store', $actividad), ['mensaje' => 'Puedo apoyar en la tarde'])
            ->assertRedirect(route('voluntario.postulaciones.index'));

        $this->actingAs($voluntario)
            ->post(route('voluntario.postulaciones.store', $actividad))
            ->assertSessionHas('error');

        $this->assertSame(1, Postulacion::count());
        $this->assertDatabaseHas('postulaciones', ['user_id' => $voluntario->id, 'estado' => 'pendiente']);
    }

    public function test_una_organizacion_no_puede_postular(): void
    {
        $actividad = $this->actividad($this->usuarioOrganizacion());

        $this->actingAs($this->usuarioOrganizacion())
            ->post(route('voluntario.postulaciones.store', $actividad))
            ->assertForbidden();
    }

    public function test_la_organizacion_acepta_hasta_completar_vacantes_y_recien_ve_el_contacto(): void
    {
        $org = $this->usuarioOrganizacion();
        $actividad = $this->actividad($org, ['vacantes' => 1]);
        $v1 = $this->voluntario();
        $v2 = $this->voluntario();

        $this->actingAs($v1)->post(route('voluntario.postulaciones.store', $actividad));
        $this->actingAs($v2)->post(route('voluntario.postulaciones.store', $actividad));
        [$p1, $p2] = Postulacion::orderBy('id')->get()->all();

        // Antes de aceptar, la organización no ve el correo del voluntario
        $this->actingAs($org)->get(route('org.postulantes.index', $actividad))
            ->assertOk()->assertSee($v1->name)->assertDontSee($v1->email);

        $this->actingAs($org)->patch(route('org.postulantes.responder', $p1), ['accion' => 'aceptar']);
        $this->assertSame(Postulacion::ACEPTADA, $p1->fresh()->estado);

        $this->actingAs($org)->get(route('org.postulantes.index', $actividad))->assertSee($v1->email);

        // Sin vacantes, no se acepta a un segundo voluntario
        $this->actingAs($org)->patch(route('org.postulantes.responder', $p2), ['accion' => 'aceptar'])
            ->assertSessionHas('error');
        $this->assertSame(Postulacion::PENDIENTE, $p2->fresh()->estado);
    }

    public function test_otra_organizacion_no_puede_responder_postulaciones_ajenas(): void
    {
        $actividad = $this->actividad($this->usuarioOrganizacion());
        $this->actingAs($this->voluntario())->post(route('voluntario.postulaciones.store', $actividad));

        $this->actingAs($this->usuarioOrganizacion())
            ->patch(route('org.postulantes.responder', Postulacion::first()), ['accion' => 'aceptar'])
            ->assertForbidden();
    }

    public function test_la_asistencia_suma_horas_y_genera_constancia_verificable(): void
    {
        $org = $this->usuarioOrganizacion();
        $actividad = $this->actividad($org);
        $voluntario = $this->voluntario();

        $this->actingAs($voluntario)->post(route('voluntario.postulaciones.store', $actividad));
        $postulacion = Postulacion::first();
        $this->actingAs($org)->patch(route('org.postulantes.responder', $postulacion), ['accion' => 'aceptar']);

        // Antes de que empiece la actividad no se registra asistencia
        $this->actingAs($org)->patch(route('org.postulantes.asistencia', $postulacion), ['resultado' => 'asistio', 'horas' => 3])
            ->assertSessionHas('error');

        // La actividad ya se realizó
        $actividad->update(['fecha_inicio' => now()->subHours(5), 'fecha_fin' => now()->subHours(2)]);

        $this->actingAs($org)->patch(route('org.postulantes.asistencia', $postulacion), ['resultado' => 'asistio', 'horas' => 3])
            ->assertSessionHas('ok');

        $postulacion->refresh();
        $this->assertSame(Postulacion::ASISTIO, $postulacion->estado);
        $this->assertSame(3, $voluntario->horasAcumuladas());
        $this->assertNotNull($postulacion->codigo_constancia);

        $this->actingAs($voluntario)->get(route('constancias.show', $postulacion))->assertOk()->assertSee($postulacion->codigo_constancia);
        $this->actingAs($this->voluntario())->get(route('constancias.show', $postulacion))->assertForbidden();

        $this->get(route('constancias.verificar', ['codigo' => $postulacion->codigo_constancia]))->assertSee('Constancia válida');
        $this->get(route('constancias.verificar', ['codigo' => 'NOEXISTE1']))->assertSee('No existe una constancia válida');
    }

    public function test_el_voluntario_cancela_su_postulacion(): void
    {
        $actividad = $this->actividad($this->usuarioOrganizacion());
        $voluntario = $this->voluntario();
        $this->actingAs($voluntario)->post(route('voluntario.postulaciones.store', $actividad));
        $postulacion = Postulacion::first();

        $this->actingAs($this->voluntario())->patch(route('voluntario.postulaciones.cancelar', $postulacion))->assertForbidden();

        $this->actingAs($voluntario)->patch(route('voluntario.postulaciones.cancelar', $postulacion))->assertSessionHas('ok');
        $this->assertSame(Postulacion::CANCELADA, $postulacion->fresh()->estado);
    }
}
