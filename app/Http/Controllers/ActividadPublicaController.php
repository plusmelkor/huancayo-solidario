<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Area;
use App\Models\Distrito;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Catálogo público de actividades de voluntariado.
 */
class ActividadPublicaController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'integer', 'exists:areas,id'],
            'distrito' => ['nullable', 'integer', 'exists:distritos,id'],
        ]);

        $actividades = Actividad::visibles()
            ->with(['organizacion', 'area', 'distrito'])
            ->when($filtros['q'] ?? null, function ($query, $texto) {
                // Consulta parametrizada: el texto nunca se concatena al SQL
                $query->where(fn ($q) => $q->where('titulo', 'like', "%{$texto}%")
                    ->orWhere('descripcion', 'like', "%{$texto}%"));
            })
            ->when($filtros['area'] ?? null, fn ($query, $area) => $query->where('area_id', $area))
            ->when($filtros['distrito'] ?? null, fn ($query, $distrito) => $query->where('distrito_id', $distrito))
            ->orderBy('fecha_inicio')
            ->paginate(9)
            ->withQueryString();

        return view('actividades.index', [
            'actividades' => $actividades,
            'areas' => Area::orderBy('nombre')->get(),
            'distritos' => Distrito::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }

    public function show(Request $request, Actividad $actividad): View
    {
        $this->authorize('view', $actividad);

        $actividad->load(['organizacion.distrito', 'area', 'distrito']);

        // Postulación del voluntario conectado, si existe
        $miPostulacion = $request->user()
            ? $actividad->postulaciones()->where('user_id', $request->user()->id)->first()
            : null;

        return view('actividades.show', [
            'actividad' => $actividad,
            'miPostulacion' => $miPostulacion,
            'cuposDisponibles' => $actividad->cuposDisponibles(),
        ]);
    }
}
