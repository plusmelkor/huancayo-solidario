<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD del catálogo de áreas de voluntariado.
 */
class AreaController extends Controller
{
    public function index(): View
    {
        $areas = Area::withCount('actividades')->orderBy('nombre')->get();

        return view('admin.areas.index', compact('areas'));
    }

    public function store(Request $request): RedirectResponse
    {
        Area::create($this->validar($request));

        return redirect()->route('admin.areas.index')->with('ok', 'Área creada.');
    }

    public function edit(Area $area): View
    {
        return view('admin.areas.edit', compact('area'));
    }

    public function update(Request $request, Area $area): RedirectResponse
    {
        $area->update($this->validar($request, $area));

        return redirect()->route('admin.areas.index')->with('ok', 'Área actualizada.');
    }

    public function destroy(Area $area): RedirectResponse
    {
        if ($area->actividades()->exists()) {
            return back()->with('error', 'No se puede eliminar un área que tiene actividades registradas.');
        }

        $area->delete();

        return back()->with('ok', 'Área eliminada.');
    }

    private function validar(Request $request, ?Area $area = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('areas', 'nombre')->ignore($area?->id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'icono' => ['required', 'regex:/^[a-z0-9-]{2,40}$/'],
        ], [
            'icono.regex' => 'El ícono debe ser un nombre de Bootstrap Icons, por ejemplo: book, heart-pulse, tree.',
        ]);
    }
}
