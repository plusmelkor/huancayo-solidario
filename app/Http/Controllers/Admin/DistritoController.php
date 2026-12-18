<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distrito;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD del catálogo de distritos.
 */
class DistritoController extends Controller
{
    public function index(): View
    {
        $distritos = Distrito::withCount('actividades')->orderBy('nombre')->get();

        return view('admin.distritos.index', compact('distritos'));
    }

    public function store(Request $request): RedirectResponse
    {
        Distrito::create($this->validar($request));

        return redirect()->route('admin.distritos.index')->with('ok', 'Distrito creado.');
    }

    public function edit(Distrito $distrito): View
    {
        return view('admin.distritos.edit', compact('distrito'));
    }

    public function update(Request $request, Distrito $distrito): RedirectResponse
    {
        $distrito->update($this->validar($request, $distrito));

        return redirect()->route('admin.distritos.index')->with('ok', 'Distrito actualizado.');
    }

    public function destroy(Distrito $distrito): RedirectResponse
    {
        if ($distrito->actividades()->exists()) {
            return back()->with('error', 'No se puede eliminar un distrito que tiene actividades registradas.');
        }

        $distrito->delete();

        return back()->with('ok', 'Distrito eliminado.');
    }

    private function validar(Request $request, ?Distrito $distrito = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('distritos', 'nombre')->ignore($distrito?->id)],
        ]);
    }
}
