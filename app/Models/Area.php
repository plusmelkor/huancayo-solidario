<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Área temática de voluntariado.
 */
class Area extends Model
{
    protected $table = 'areas';

    protected $fillable = ['nombre', 'descripcion', 'icono'];

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }
}
