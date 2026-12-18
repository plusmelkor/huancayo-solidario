<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    private function datosRegistro(array $cambios = []): array
    {
        return array_merge([
            'tipo_cuenta' => 'voluntario',
            'name' => 'Lucía Quispe',
            'email' => 'lucia@example.com',
            'password' => 'clave1234',
            'password_confirmation' => 'clave1234',
            'telefono' => '987654321',
            'acepta_privacidad' => '1',
            'declara_mayoria' => '1',
        ], $cambios);
    }

    public function test_un_voluntario_se_registra_e_inicia_sesion(): void
    {
        $this->post('/registro', $this->datosRegistro())->assertRedirect(route('panel'));

        $user = User::where('email', 'lucia@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROL_VOLUNTARIO, $user->rol);
        $this->assertNotNull($user->acepto_privacidad_at);
        $this->assertNotSame('clave1234', $user->password); // contraseña cifrada
        $this->assertAuthenticatedAs($user);
    }

    public function test_no_se_puede_registrar_como_administrador_manipulando_el_formulario(): void
    {
        $this->post('/registro', $this->datosRegistro(['rol' => 'admin', 'tipo_cuenta' => 'admin']))
            ->assertSessionHasErrors('tipo_cuenta');

        $this->post('/registro', $this->datosRegistro(['rol' => 'admin']));
        $this->assertSame(User::ROL_VOLUNTARIO, User::where('email', 'lucia@example.com')->value('rol'));
    }

    public function test_el_registro_exige_aceptar_la_politica_de_privacidad(): void
    {
        $this->post('/registro', $this->datosRegistro(['acepta_privacidad' => null]))
            ->assertSessionHasErrors('acepta_privacidad');

        $this->assertDatabaseMissing('users', ['email' => 'lucia@example.com']);
    }

    public function test_una_organizacion_se_registra_pendiente_de_verificacion(): void
    {
        $this->post('/registro', $this->datosRegistro([
            'tipo_cuenta' => 'organizacion',
            'email' => 'comedor@example.com',
            'org_nombre' => 'Comedor Santa Rosa',
            'org_tipo' => 'comedor',
            'org_descripcion' => 'Comedor popular de Chilca.',
        ]))->assertRedirect();

        $user = User::where('email', 'comedor@example.com')->first();
        $this->assertSame(User::ROL_ORGANIZACION, $user->rol);
        $this->assertDatabaseHas('organizaciones', [
            'user_id' => $user->id,
            'nombre' => 'Comedor Santa Rosa',
            'verificada' => false,
        ]);
    }

    public function test_login_correcto_y_cuenta_desactivada(): void
    {
        $activo = User::factory()->create(['email' => 'activo@example.com']);
        User::factory()->inactivo()->create(['email' => 'inactivo@example.com']);

        $this->post('/login', ['email' => 'activo@example.com', 'password' => 'password123'])
            ->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($activo);

        $this->post('/logout');

        $this->post('/login', ['email' => 'inactivo@example.com', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
