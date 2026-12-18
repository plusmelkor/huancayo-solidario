<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Actividad de voluntariado (una jornada, campaña o apoyo puntual).
 */
class Actividad extends Model
{
    protected $table = 'actividades';

    public const BORRADOR = 'borrador';
    public const PUBLICADA = 'publicada';
    public const CERRADA = 'cerrada';
    public const CANCELADA = 'cancelada';

    public const ESTADOS = [
        self::BORRADOR => 'Borrador',
        self::PUBLICADA => 'Publicada',
        self::CERRADA => 'Cerrada',
        self::CANCELADA => 'Cancelada',
    ];

    protected $fillable = [
        'area_id',
        'distrito_id',
        'titulo',
        'descripcion',
        'requisitos',
        'lugar',
        'fecha_inicio',
        'fecha_fin',
        'vacantes',
        'horas_estimadas',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'vacantes' => 'integer',
            'horas_estimadas' => 'integer',
        ];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class);
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /**
     * Actividades visibles para el público: publicadas, de organizaciones verificadas
     * y que todavía no terminan.
     */
    public function scopeVisibles(Builder $query): Builder
    {
        return $query->where('estado', self::PUBLICADA)
            ->where('fecha_fin', '>=', now())
            ->whereHas('organizacion', fn (Builder $q) => $q->where('verificada', true));
    }

    /** Voluntarios aceptados o que ya asistieron (ocupan vacante). */
    public function cuposOcupados(): int
    {
        return $this->postulaciones()
            ->whereIn('estado', [Postulacion::ACEPTADA, Postulacion::ASISTIO])
            ->count();
    }

    public function cuposDisponibles(): int
    {
        return max(0, $this->vacantes - $this->cuposOcupados());
    }

    /** Se puede postular si está publicada, aún no empieza y la organización está verificada. */
    public function admitePostulaciones(): bool
    {
        return $this->estado === self::PUBLICADA
            && $this->fecha_inicio->isFuture()
            && $this->organizacion->verificada;
    }

    public function yaInicio(): bool
    {
        return $this->fecha_inicio->isPast();
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }
}
