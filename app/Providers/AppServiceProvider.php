<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Las actividades se programan en hora del Perú (UTC-5)
        config(['app.timezone' => 'America/Lima']);
        date_default_timezone_set('America/Lima');
    }

    public function boot(): void
    {
        // La paginación usa los estilos de Bootstrap 5 (las vistas usan Bootstrap, no Tailwind)
        Paginator::useBootstrapFive();

        // Fechas en español ("lunes 12 de enero")
        Carbon::setLocale('es');
    }
}
