<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distrito extends Model
{
    protected $table = 'distritos';

    protected $fillable = ['nombre'];

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }

    public function organizaciones(): HasMany
    {
        return $this->hasMany(Organizacion::class);
    }
}
