<?php

namespace App\Http\Controllers;

use App\Models\Distrito;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Datos personales del usuario conectado (derecho de rectificación, Ley 29733).
 */
class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('perfil.edit', [
            'user' => $request->user(),
            'distritos' => Distrito::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'telefono' => ['nullable', 'regex:/^9\d{8}$/'],
            'distrito_id' => ['nullable', 'exists:distritos,id'],
            'habilidades' => ['nullable', 'string', 'max:255'],
            'password_actual' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'telefono.regex' => 'El celular debe tener 9 dígitos y empezar con 9.',
        ], [
            'name' => 'nombre completo',
            'telefono' => 'celular',
            'distrito_id' => 'distrito',
            'password_actual' => 'contraseña actual',
        ]);

        $user->fill([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'distrito_id' => $datos['distrito_id'] ?? null,
            'habilidades' => $datos['habilidades'] ?? null,
        ]);

        if (! empty($datos['password'])) {
            $user->password = $datos['password']; // se cifra con el cast "hashed"
        }

        $user->save();

        return back()->with('ok', 'Tus datos se actualizaron.');
    }
}
