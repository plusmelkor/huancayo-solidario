<?php

namespace App\Policies;

use App\Models\Postulacion;
use App\Models\User;

class PostulacionPolicy
{
    /** El voluntario cancela su propia postulación mientras la actividad no haya empezado. */
    public function cancelar(User $user, Postulacion $postulacion): bool
    {
        return $postulacion->user_id === $user->id
            && in_array($postulacion->estado, [Postulacion::PENDIENTE, Postulacion::ACEPTADA], true)
            && ! $postulacion->actividad->yaInicio();
    }

    /** La organización que publicó la actividad (o el admin) responde la postulación. */
    public function responder(User $user, Postulacion $postulacion): bool
    {
        if ($user->esAdmin()) {
            return true;
        }

        return $user->esOrganizacion()
            && $user->organizacion !== null
            && $user->organizacion->id === $postulacion->actividad->organizacion_id;
    }

    /** La constancia solo la ve su dueño, la organización o el admin, y solo si asistió. */
    public function verConstancia(User $user, Postulacion $postulacion): bool
    {
        if ($postulacion->estado !== Postulacion::ASISTIO) {
            return false;
        }

        return $postulacion->user_id === $user->id || $this->responder($user, $postulacion);
    }
}
