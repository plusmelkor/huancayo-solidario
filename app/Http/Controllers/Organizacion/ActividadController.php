<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActividadRequest;
use App\Models\Actividad;
use App\Models\Area;
use App\Models\Distrito;
use App\Models\Organizacion;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD de actividades de la organización conectada.
 */
class ActividadController extends Controller
{
    public function index(Request $request): View
    {
        $organizacion = $this->organizacion($request);

        $actividades = $organizacion->actividades()
            ->with(['area', 'distrito'])
            ->withCount([
                'postulaciones as pendientes_count' => fn ($q) => $q->where('estado', Postulacion::PENDIENTE),
                'postulaciones as aceptados_count' => fn ($q) => $q->whereIn('estado', [Postulacion::ACEPTADA, Postulacion::ASISTIO]),
            ])
            ->orderByDesc('fecha_inicio')
            ->paginate(10);

        return view('org.actividades.index', compact('organizacion', 'actividades'));
    }

    public function create(Request $request): View
    {
        return view('org.actividades.create', $this->datosFormulario($request) + [
            'actividad' => new Actividad(['estado' => Actividad::BORRADOR, 'vacantes' => 10, 'horas_estimadas' => 4]),
        ]);
    }

    public function store(ActividadRequest $request): RedirectResponse
    {
        $this->organizacion($request)->actividades()->create($request->validated());

        return redirect()->route('org.actividades.index')->with('ok', 'Actividad registrada.');
    }

    public function edit(Request $request, Actividad $actividad): View
    {
        $this->authorize('update', $actividad);

        return view('org.actividades.edit', $this->datosFormulario($request) + compact('actividad'));
    }

    public function update(ActividadRequest $request, Actividad $actividad): RedirectResponse
    {
        $this->authorize('update', $actividad);

        $ocupados = $actividad->cuposOcupados();
        if ((int) $request->input('vacantes') < $ocupados) {
            return back()->withInput()
                ->withErrors(['vacantes' => "Ya aceptaste a {$ocupados} voluntarios; las vacantes no pueden ser menos."]);
        }

        $actividad->update($request->validated());

        return redirect()->route('org.actividades.index')->with('ok', 'Actividad actualizada.');
    }

    public function destroy(Actividad $actividad): RedirectResponse
    {
        $this->authorize('update', $actividad);

        if (! auth()->user()->can('delete', $actividad)) {
            return back()->with('error', 'No se puede eliminar una actividad que ya tiene postulantes. Puedes cambiar su estado a "Cancelada".');
        }

        $actividad->delete();

        return redirect()->route('org.actividades.index')->with('ok', 'Actividad eliminada.');
    }

    private function datosFormulario(Request $request): array
    {
        return [
            'organizacion' => $this->organizacion($request),
            'areas' => Area::orderBy('nombre')->get(),
            'distritos' => Distrito::orderBy('nombre')->get(),
            'estados' => Actividad::ESTADOS,
        ];
    }

    private function organizacion(Request $request): Organizacion
    {
        $organizacion = $request->user()->organizacion;
        abort_if($organizacion === null, 403, 'Tu cuenta no tiene una organización asociada.');

        return $organizacion;
    }
}
