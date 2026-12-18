<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Listado de usuarios y activación/desactivación de cuentas.
 */
class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'rol' => ['nullable', Rule::in([User::ROL_VOLUNTARIO, User::ROL_ORGANIZACION, User::ROL_ADMIN])],
        ]);

        $usuarios = User::query()
            ->when($filtros['q'] ?? null, fn ($q, $texto) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$texto}%")
                ->orWhere('email', 'like', "%{$texto}%")))
            ->when($filtros['rol'] ?? null, fn ($q, $rol) => $q->where('rol', $rol))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.usuarios', compact('usuarios', 'filtros'));
    }

    public function cambiarEstado(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $usuario->activo = ! $usuario->activo;
        $usuario->save();

        return back()->with('ok', $usuario->activo ? 'Cuenta activada.' : 'Cuenta desactivada.');
    }
}
