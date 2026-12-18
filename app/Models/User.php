<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario del sistema. El campo "rol" define qué puede hacer:
 *  - voluntario:   busca actividades, postula y acumula horas.
 *  - organizacion: responsable de una organización que publica actividades.
 *  - admin:        verifica organizaciones y administra catálogos y usuarios.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROL_VOLUNTARIO = 'voluntario';
    public const ROL_ORGANIZACION = 'organizacion';
    public const ROL_ADMIN = 'admin';

    /**
     * Campos asignables en masa. "rol" y "activo" NO están aquí a propósito:
     * se asignan explícitamente para evitar que alguien se dé permisos de administrador.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'telefono',
        'distrito_id',
        'habilidades',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'acepto_privacidad_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class);
    }

    public function organizacion(): HasOne
    {
        return $this->hasOne(Organizacion::class);
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    public function esVoluntario(): bool
    {
        return $this->rol === self::ROL_VOLUNTARIO;
    }

    public function esOrganizacion(): bool
    {
        return $this->rol === self::ROL_ORGANIZACION;
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    /** Total de horas de voluntariado con asistencia confirmada. */
    public function horasAcumuladas(): int
    {
        return (int) $this->postulaciones()
            ->where('estado', Postulacion::ASISTIO)
            ->sum('horas');
    }

    public function etiquetaRol(): string
    {
        return match ($this->rol) {
            self::ROL_ADMIN => 'Administrador',
            self::ROL_ORGANIZACION => 'Organización',
            default => 'Voluntario',
        };
    }
}
