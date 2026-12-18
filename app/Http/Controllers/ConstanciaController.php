<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Constancias de voluntariado: vista imprimible y verificación pública por código.
 */
class ConstanciaController extends Controller
{
    public function show(Postulacion $postulacion): View
    {
        $this->authorize('verConstancia', $postulacion);

        $postulacion->load(['voluntario', 'actividad.organizacion', 'actividad.area', 'actividad.distrito']);

        return view('voluntario.constancia', compact('postulacion'));
    }

    /**
     * Cualquier persona (por ejemplo, un empleador o una universidad) puede comprobar
     * que la constancia es auténtica. Solo se muestra lo que ya figura en la constancia.
     */
    public function verificar(Request $request): View
    {
        $datos = $request->validate([
            'codigo' => ['nullable', 'string', 'alpha_num', 'max:12'],
        ]);

        $postulacion = null;
        $codigo = isset($datos['codigo']) ? strtoupper($datos['codigo']) : null;

        if ($codigo) {
            $postulacion = Postulacion::where('codigo_constancia', $codigo)
                ->where('estado', Postulacion::ASISTIO)
                ->with(['voluntario', 'actividad.organizacion'])
                ->first();
        }

        return view('verificar', compact('codigo', 'postulacion'));
    }
}
