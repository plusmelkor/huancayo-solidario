<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestión de los voluntarios que postularon a una actividad:
 * aceptar o no seleccionar, y registrar la asistencia con sus horas.
 */
class PostulanteController extends Controller
{
    public function index(Actividad $actividad): View
    {
        $this->authorize('gestionar', $actividad);

        $postulaciones = $actividad->postulaciones()
            ->with('voluntario.distrito')
            ->orderByRaw("CASE estado WHEN 'pendiente' THEN 0 WHEN 'aceptada' THEN 1 WHEN 'asistio' THEN 2 ELSE 3 END")
            ->oldest()
            ->get();

        return view('org.postulantes', [
            'actividad' => $actividad,
            'postulaciones' => $postulaciones,
            'cuposDisponibles' => $actividad->cuposDisponibles(),
        ]);
    }

    public function responder(Request $request, Postulacion $postulacion): RedirectResponse
    {
        $this->authorize('responder', $postulacion);

        $datos = $request->validate([
            'accion' => ['required', Rule::in(['aceptar', 'rechazar'])],
        ]);

        $actividad = $postulacion->actividad;

        if (! in_array($postulacion->estado, [Postulacion::PENDIENTE, Postulacion::ACEPTADA], true)) {
            return back()->with('error', 'Esta postulación ya no se puede modificar.');
        }

        if ($datos['accion'] === 'aceptar') {
            if ($postulacion->estado !== Postulacion::PENDIENTE) {
                return back()->with('error', 'La postulación ya estaba aceptada.');
            }
            if ($actividad->cuposDisponibles() === 0) {
                return back()->with('error', 'No quedan vacantes. Aumenta las vacantes de la actividad si necesitas más voluntarios.');
            }
            $postulacion->estado = Postulacion::ACEPTADA;
        } else {
            $postulacion->estado = Postulacion::RECHAZADA;
        }

        $postulacion->respondida_at = now();
        $postulacion->save();

        return back()->with('ok', 'Respuesta registrada.');
    }

    public function asistencia(Request $request, Postulacion $postulacion): RedirectResponse
    {
        $this->authorize('responder', $postulacion);

        $actividad = $postulacion->actividad;

        $datos = $request->validate([
            'resultado' => ['required', Rule::in([Postulacion::ASISTIO, Postulacion::NO_ASISTIO])],
            'horas' => ['nullable', 'required_if:resultado,asistio', 'integer', 'min:1', 'max:200'],
        ]);

        if (! in_array($postulacion->estado, [Postulacion::ACEPTADA, Postulacion::ASISTIO, Postulacion::NO_ASISTIO], true)) {
            return back()->with('error', 'Solo se registra asistencia de voluntarios aceptados.');
        }

        if (! $actividad->yaInicio()) {
            return back()->with('error', 'La asistencia se registra cuando la actividad ya empezó.');
        }

        $postulacion->estado = $datos['resultado'];

        if ($datos['resultado'] === Postulacion::ASISTIO) {
            $postulacion->horas = (int) $datos['horas'];
            // Código único para verificar la constancia
            $postulacion->codigo_constancia ??= $this->generarCodigo();
        } else {
            $postulacion->horas = null;
        }

        $postulacion->save();

        return back()->with('ok', 'Asistencia registrada.');
    }

    private function generarCodigo(): string
    {
        do {
            $codigo = 'HS'.Str::upper(Str::random(8));
        } while (Postulacion::where('codigo_constancia', $codigo)->exists());

        return $codigo;
    }
}
