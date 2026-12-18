<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizacionRequest;
use App\Models\Distrito;
use App\Models\Organizacion;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel principal de la organización y edición de sus datos públicos.
 */
class PanelController extends Controller
{
    public function index(Request $request): View
    {
        $organizacion = $this->organizacion($request);
        $idsActividades = $organizacion->actividades()->pluck('id');

        $resumen = [
            'publicadas' => $organizacion->actividades()->where('estado', 'publicada')->where('fecha_fin', '>=', now())->count(),
            'pendientes' => Postulacion::whereIn('actividad_id', $idsActividades)->where('estado', Postulacion::PENDIENTE)->count(),
            'voluntarios' => Postulacion::whereIn('actividad_id', $idsActividades)->where('estado', Postulacion::ASISTIO)->distinct()->count('user_id'),
            'horas' => (int) Postulacion::whereIn('actividad_id', $idsActividades)->where('estado', Postulacion::ASISTIO)->sum('horas'),
        ];

        $proximas = $organizacion->actividades()
            ->where('fecha_fin', '>=', now())
            ->whereIn('estado', ['borrador', 'publicada'])
            ->withCount(['postulaciones as pendientes_count' => fn ($q) => $q->where('estado', Postulacion::PENDIENTE)])
            ->orderBy('fecha_inicio')
            ->limit(5)
            ->get();

        return view('org.panel', compact('organizacion', 'resumen', 'proximas'));
    }

    public function edit(Request $request): View
    {
        return view('org.datos', [
            'organizacion' => $this->organizacion($request),
            'distritos' => Distrito::orderBy('nombre')->get(),
            'tipos' => Organizacion::TIPOS,
        ]);
    }

    public function update(OrganizacionRequest $request): RedirectResponse
    {
        $this->organizacion($request)->update($request->validated());

        return back()->with('ok', 'Los datos de la organización se actualizaron.');
    }

    private function organizacion(Request $request): Organizacion
    {
        $organizacion = $request->user()->organizacion;
        abort_if($organizacion === null, 403, 'Tu cuenta no tiene una organización asociada.');

        return $organizacion;
    }
}
