<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\Distrito;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Inicio de sesión, registro y cierre de sesión.
 */
class AuthController extends Controller
{
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Solo entran cuentas activas
        if (! Auth::attempt([...$credenciales, 'activo' => true], $request->boolean('recordar'))) {
            return back()
                ->withErrors(['email' => 'Correo o contraseña incorrectos, o la cuenta está desactivada.'])
                ->onlyInput('email');
        }

        // Evita la fijación de sesión
        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    public function mostrarRegistro(): View
    {
        return view('auth.registro', [
            'distritos' => Distrito::orderBy('nombre')->get(),
            'tiposOrganizacion' => Organizacion::TIPOS,
        ]);
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        // Usuario y organización se crean juntos o no se crea ninguno
        $user = DB::transaction(function () use ($datos) {
            $user = new User([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'telefono' => $datos['telefono'] ?? null,
                'distrito_id' => $datos['distrito_id'] ?? null,
            ]);
            // El rol se asigna aquí, nunca desde el formulario directamente
            $user->rol = $datos['tipo_cuenta'] === 'organizacion' ? User::ROL_ORGANIZACION : User::ROL_VOLUNTARIO;
            $user->acepto_privacidad_at = now();
            $user->save();

            if ($user->esOrganizacion()) {
                $user->organizacion()->create([
                    'nombre' => $datos['org_nombre'],
                    'tipo' => $datos['org_tipo'],
                    'ruc' => $datos['org_ruc'] ?? null,
                    'descripcion' => $datos['org_descripcion'],
                    'distrito_id' => $datos['distrito_id'] ?? null,
                    'email_contacto' => $datos['email'],
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $mensaje = $user->esOrganizacion()
            ? 'Cuenta creada. Tu organización será revisada por el administrador antes de publicar actividades.'
            : '¡Bienvenido! Ya puedes postular a las actividades de voluntariado.';

        return redirect()->route('panel')->with('ok', $mensaje);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}
