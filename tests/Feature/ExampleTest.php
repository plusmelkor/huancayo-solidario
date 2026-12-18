<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase, CreaDatos;

    public function test_las_paginas_publicas_cargan(): void
    {
        $this->get('/')->assertOk()->assertSee('Huancayo Solidario');
        $this->get('/actividades')->assertOk();
        $this->get('/organizaciones')->assertOk();
        $this->get('/privacidad')->assertOk();
        $this->get('/verificar')->assertOk();
    }
}
