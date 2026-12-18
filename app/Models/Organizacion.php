<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Organización social que publica actividades de voluntariado.
 */
class Organizacion extends Model
{
    protected $table = 'organizaciones';

    public const TIPOS = [
        'ong' => 'ONG / Asociación',
        'comedor' => 'Comedor popular / Olla común',
        'parroquia' => 'Parroquia / Grupo religioso',
        'colectivo' => 'Colectivo vecinal o juvenil',
        'institucion' => 'Institución pública o educativa',
        'otro' => 'Otro',
    ];

    /** "verificada" se cambia solo desde el panel del administrador. */
    protected $fillable = [
        'nombre',
        'tipo',
        'ruc',
        'descripcion',
        'direccion',
        'distrito_id',
        'telefono',
        'email_contacto',
    ];

    protected function casts(): array
    {
        return [
            'verificada' => 'boolean',
            'verificada_at' => 'datetime',
        ];
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class);
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }

    public function etiquetaTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? 'Otro';
    }
}
