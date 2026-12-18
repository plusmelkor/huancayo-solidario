<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Postulación de un voluntario a una actividad.
 */
class Postulacion extends Model
{
    protected $table = 'postulaciones';

    public const PENDIENTE = 'pendiente';
    public const ACEPTADA = 'aceptada';
    public const RECHAZADA = 'rechazada';
    public const CANCELADA = 'cancelada';
    public const ASISTIO = 'asistio';
    public const NO_ASISTIO = 'no_asistio';

    public const ESTADOS = [
        self::PENDIENTE => 'Pendiente',
        self::ACEPTADA => 'Aceptada',
        self::RECHAZADA => 'No seleccionada',
        self::CANCELADA => 'Cancelada',
        self::ASISTIO => 'Asistió',
        self::NO_ASISTIO => 'No asistió',
    ];

    /** Color de Bootstrap para cada estado. */
    public const COLORES = [
        self::PENDIENTE => 'warning',
        self::ACEPTADA => 'primary',
        self::RECHAZADA => 'secondary',
        self::CANCELADA => 'secondary',
        self::ASISTIO => 'success',
        self::NO_ASISTIO => 'danger',
    ];

    protected $fillable = ['mensaje'];

    protected function casts(): array
    {
        return [
            'horas' => 'integer',
            'respondida_at' => 'datetime',
        ];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function voluntario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Los datos de contacto del voluntario solo se muestran a la organización si fue aceptado. */
    public function contactoVisible(): bool
    {
        return in_array($this->estado, [self::ACEPTADA, self::ASISTIO, self::NO_ASISTIO], true);
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function colorEstado(): string
    {
        return self::COLORES[$this->estado] ?? 'secondary';
    }
}
