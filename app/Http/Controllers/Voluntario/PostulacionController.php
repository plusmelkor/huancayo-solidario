<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Postulaciones del voluntario: postular, cancelar y ver sus horas.
 */
class PostulacionController extends Controller
{
    public function index(Request $request): View
    {
        $postulaciones = $request->user()->postulaciones()
            ->with(['actividad.organizacion', 'actividad.distrito'])
            ->latest()
            ->paginate(10);

        return view('voluntario.postulaciones', compact('postulaciones'));
    }

    public function store(Request $request, Actividad $actividad): RedirectResponse
    {
        $datos = $request->validate([
            'mensaje' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $actividad->admitePostulaciones()) {
            return back()->with('error', 'Esta actividad ya no recibe postulaciones.');
        }

        if ($actividad->cuposDisponibles() === 0) {
            return back()->with('error', 'Las vacantes de esta actividad ya están completas.');
        }

        $existente = $actividad->postulaciones()->where('user_id', $request->user()->id)->first();

        if ($existente && $existente->estado !== Postulacion::CANCELADA) {
            return back()->with('error', 'Ya postulaste a esta actividad.');
        }

        // Si había cancelado antes, se reactiva la misma postulación
        $postulacion = $existente ?? new Postulacion();
        $postulacion->fill($datos);
        $postulacion->actividad_id = $actividad->id;
        $postulacion->user_id = $request->user()->id;
        $postulacion->estado = Postulacion::PENDIENTE;
        $postulacion->respondida_at = null;
        $postulacion->save();

        return redirect()->route('voluntario.postulaciones.index')
            ->with('ok', 'Postulación enviada. La organización te responderá pronto.');
    }

    public function cancelar(Request $request, Postulacion $postulacion): RedirectResponse
    {
        $this->authorize('cancelar', $postulacion);

        $postulacion->estado = Postulacion::CANCELADA;
        $postulacion->save();

        return back()->with('ok', 'Cancelaste tu postulación. Gracias por avisar a tiempo.');
    }

    /** Resumen de horas acumuladas y constancias disponibles. */
    public function horas(Request $request): View
    {
        $user = $request->user();

        $asistencias = $user->postulaciones()
            ->where('estado', Postulacion::ASISTIO)
            ->with(['actividad.organizacion', 'actividad.area'])
            ->get()
            ->sortByDesc(fn ($p) => $p->actividad->fecha_inicio);

        $porArea = $asistencias->groupBy(fn ($p) => $p->actividad->area->nombre)
            ->map(fn ($grupo) => $grupo->sum('horas'))
            ->sortDesc();

        return view('voluntario.horas', [
            'asistencias' => $asistencias,
            'totalHoras' => $asistencias->sum('horas'),
            'porArea' => $porArea,
        ]);
    }
}
