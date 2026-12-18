<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Verificación de organizaciones: evita que cuentas falsas publiquen
 * convocatorias engañosas o capten datos de voluntarios.
 */
class OrganizacionController extends Controller
{
    public function index(Request $request): View
    {
        $filtro = $request->query('estado', 'pendientes');

        $organizaciones = Organizacion::with(['responsable', 'distrito'])
            ->withCount('actividades')
            ->when($filtro === 'pendientes', fn ($q) => $q->where('verificada', false))
            ->when($filtro === 'verificadas', fn ($q) => $q->where('verificada', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.organizaciones', compact('organizaciones', 'filtro'));
    }

    public function verificar(Organizacion $organizacion): RedirectResponse
    {
        $organizacion->verificada = true;
        $organizacion->verificada_at = now();
        $organizacion->save();

        return back()->with('ok', "«{$organizacion->nombre}» fue verificada y ya puede publicar actividades.");
    }

    /** Al revocar, sus actividades dejan de mostrarse al público (el scope exige organización verificada). */
    public function revocar(Organizacion $organizacion): RedirectResponse
    {
        $organizacion->verificada = false;
        $organizacion->verificada_at = null;
        $organizacion->save();

        return back()->with('ok', "Se retiró la verificación de «{$organizacion->nombre}».");
    }
}
