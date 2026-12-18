<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Organizacion;
use Illuminate\View\View;

/**
 * Directorio público de organizaciones verificadas.
 */
class OrganizacionPublicaController extends Controller
{
    public function index(): View
    {
        $organizaciones = Organizacion::where('verificada', true)
            ->with('distrito')
            ->withCount(['actividades' => fn ($q) => $q->visibles()])
            ->orderBy('nombre')
            ->paginate(12);

        return view('organizaciones.index', compact('organizaciones'));
    }

    public function show(Organizacion $organizacion): View
    {
        abort_unless($organizacion->verificada, 404);

        $actividades = $organizacion->actividades()
            ->visibles()
            ->with(['area', 'distrito'])
            ->orderBy('fecha_inicio')
            ->get();

        // Impacto acumulado de la organización (sin datos personales)
        $horasGeneradas = (int) $organizacion->actividades()
            ->join('postulaciones', 'postulaciones.actividad_id', '=', 'actividades.id')
            ->where('postulaciones.estado', 'asistio')
            ->sum('postulaciones.horas');

        $realizadas = $organizacion->actividades()
            ->where('estado', '!=', Actividad::CANCELADA)
            ->where('fecha_fin', '<', now())
            ->count();

        return view('organizaciones.show', compact('organizacion', 'actividades', 'horasGeneradas', 'realizadas'));
    }
}
