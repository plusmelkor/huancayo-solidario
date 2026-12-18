<?php

namespace App\Policies;

use App\Models\Actividad;
use App\Models\User;

/**
 * Quién puede ver y modificar una actividad.
 * Laravel encuentra esta política por convención (Actividad → ActividadPolicy).
 */
class ActividadPolicy
{
    /** Cualquiera ve una actividad publicada de una organización verificada; los borradores solo su organización o el admin. */
    public function view(?User $user, Actividad $actividad): bool
    {
        if (in_array($actividad->estado, [Actividad::PUBLICADA, Actividad::CERRADA], true)
            && $actividad->organizacion->verificada) {
            return true;
        }

        return $user !== null && $this->gestionar($user, $actividad);
    }

    public function update(User $user, Actividad $actividad): bool
    {
        return $this->gestionar($user, $actividad);
    }

    /** Solo se elimina si nadie ha postulado; si ya hay postulantes, se debe cancelar. */
    public function delete(User $user, Actividad $actividad): bool
    {
        return $this->gestionar($user, $actividad) && ! $actividad->postulaciones()->exists();
    }

    /** La organización dueña o el administrador. */
    public function gestionar(User $user, Actividad $actividad): bool
    {
        if ($user->esAdmin()) {
            return true;
        }

        return $user->esOrganizacion()
            && $user->organizacion !== null
            && $user->organizacion->id === $actividad->organizacion_id;
    }
}
