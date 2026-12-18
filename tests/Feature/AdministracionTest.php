<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministracionTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    public function test_el_admin_verifica_una_organizacion_y_sus_actividades_se_vuelven_publicas(): void
    {
        $org = $this->usuarioOrganizacion(verificada: false);
        $this->actividad($org, ['titulo' => 'Visita a adultos mayores']);

        $this->get('/actividades')->assertDontSee('Visita a adultos mayores');

        $this->actingAs($this->admin())
            ->patch(route('admin.organizaciones.verificar', $org->organizacion))
            ->assertSessionHas('ok');

        $this->assertTrue($org->organizacion->fresh()->verificada);
        $this->get('/actividades')->assertSee('Visita a adultos mayores');
    }

    public function test_el_admin_desactiva_una_cuenta_y_la_sesion_se_cierra(): void
    {
        $voluntario = $this->voluntario();

        $this->actingAs($this->admin())->patch(route('admin.usuarios.estado', $voluntario));
        $this->assertFalse($voluntario->fresh()->activo);

        $this->actingAs($voluntario->fresh())
            ->get(route('voluntario.postulaciones.index'))
            ->assertRedirect(route('login'));
    }

    public function test_crud_de_areas(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.areas.store'), ['nombre' => 'Cultura', 'icono' => 'music-note'])
            ->assertRedirect(route('admin.areas.index'));
        $this->assertDatabaseHas('areas', ['nombre' => 'Cultura']);

        $area = \App\Models\Area::where('nombre', 'Cultura')->first();
        $this->actingAs($admin)->put(route('admin.areas.update', $area), ['nombre' => 'Cultura y arte', 'icono' => 'palette']);
        $this->assertDatabaseHas('areas', ['id' => $area->id, 'nombre' => 'Cultura y arte']);

        $this->actingAs($admin)->delete(route('admin.areas.destroy', $area));
        $this->assertDatabaseMissing('areas', ['id' => $area->id]);
    }

    public function test_el_dashboard_carga_para_el_admin(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()->assertSee('Horas de voluntariado por área');
        $this->assertSame(1, User::where('rol', User::ROL_ADMIN)->count());
    }
}
