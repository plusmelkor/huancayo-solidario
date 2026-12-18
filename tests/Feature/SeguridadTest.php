<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeguridadTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    public function test_se_envian_cabeceras_de_seguridad(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_el_contenido_ingresado_se_escapa_contra_xss(): void
    {
        $actividad = $this->actividad($this->usuarioOrganizacion(), [
            'titulo' => '<script>alert("xss")</script> Jornada',
        ]);

        $this->get(route('actividades.show', $actividad))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_la_busqueda_resiste_intentos_de_inyeccion_sql(): void
    {
        $this->actividad($this->usuarioOrganizacion(), ['titulo' => 'Actividad normal']);

        $this->get('/actividades?q='.urlencode("' OR '1'='1"))
            ->assertOk()
            ->assertDontSee('Actividad normal');
    }

    public function test_los_formularios_requieren_token_csrf(): void
    {
        // Fuera de las pruebas, Laravel exige el token; aquí se comprueba que el formulario lo incluye.
        $this->get('/login')->assertSee('name="_token"', false);
    }
}
