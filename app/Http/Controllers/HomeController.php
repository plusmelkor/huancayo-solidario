<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Area;
use App\Models\Organizacion;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Página de inicio con indicadores de impacto y próximas actividades. */
    public function inicio(): View
    {
        $indicadores = [
            'actividades' => Actividad::visibles()->count(),
            'organizaciones' => Organizacion::where('verificada', true)->count(),
            'voluntarios' => Postulacion::where('estado', Postulacion::ASISTIO)->distinct()->count('user_id'),
            'horas' => (int) Postulacion::where('estado', Postulacion::ASISTIO)->sum('horas'),
        ];

        $proximas = Actividad::visibles()
            ->with(['organizacion', 'area', 'distrito'])
            ->orderBy('fecha_inicio')
            ->limit(6)
            ->get();

        $areas = Area::withCount(['actividades' => fn ($q) => $q->visibles()])
            ->orderBy('nombre')
            ->get();

        return view('inicio', compact('indicadores', 'proximas', 'areas'));
    }

    /** Envía a cada usuario a su panel según el rol. */
    public function panel(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Conserva el mensaje de bienvenida a través de esta segunda redirección
        $request->session()->reflash();

        return match (true) {
            $user->esAdmin() => redirect()->route('admin.dashboard'),
            $user->esOrganizacion() => redirect()->route('org.panel'),
            default => redirect()->route('voluntario.postulaciones.index'),
        };
    }
}
