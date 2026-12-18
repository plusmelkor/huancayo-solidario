<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta a uno o más roles. Uso en rutas: ->middleware('rol:admin')
 * o ->middleware('rol:organizacion,admin').
 * Si la cuenta fue desactivada por el administrador, cierra la sesión.
 */
class EnsureRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Tu cuenta está desactivada. Comunícate con el administrador.']);
        }

        abort_unless(in_array($user->rol, $roles, true), 403, 'No tienes permiso para ver esta página.');

        return $next($request);
    }
}
