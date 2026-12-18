<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Area;
use App\Models\Distrito;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Indicadores de impacto social para el administrador.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $indicadores = [
            'voluntarios' => User::where('rol', User::ROL_VOLUNTARIO)->count(),
            'organizaciones' => Organizacion::where('verificada', true)->count(),
            'por_verificar' => Organizacion::where('verificada', false)->count(),
            'actividades' => Actividad::where('estado', '!=', Actividad::BORRADOR)->count(),
            'postulaciones' => Postulacion::count(),
            'horas' => (int) Postulacion::where('estado', Postulacion::ASISTIO)->sum('horas'),
        ];

        // Horas de voluntariado por área (consulta agregada con JOIN)
        $horasPorArea = Area::query()
            ->leftJoin('actividades', 'actividades.area_id', '=', 'areas.id')
            ->leftJoin('postulaciones', function ($join) {
                $join->on('postulaciones.actividad_id', '=', 'actividades.id')
                    ->where('postulaciones.estado', '=', Postulacion::ASISTIO);
            })
            ->groupBy('areas.id', 'areas.nombre')
            ->orderBy('areas.nombre')
            ->get(['areas.nombre', DB::raw('COALESCE(SUM(postulaciones.horas), 0) as horas')]);

        // Actividades por distrito, para ver qué zonas reciben menos apoyo
        $actividadesPorDistrito = Distrito::withCount(['actividades' => fn ($q) => $q->where('estado', '!=', Actividad::BORRADOR)])
            ->orderByDesc('actividades_count')
            ->get();

        $maxHoras = max(1, (int) $horasPorArea->max('horas'));
        $maxActividades = max(1, (int) $actividadesPorDistrito->max('actividades_count'));

        return view('admin.dashboard', compact(
            'indicadores', 'horasPorArea', 'actividadesPorDistrito', 'maxHoras', 'maxActividades'
        ));
    }
}
