<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $table = 'clients';

    protected $fillable = [
        'organizacion_id',
        'nombre',
        'cif',
        'email',
        'telefono',
        'direccion',
        'persona_contacto',
        'notas',
    ];

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    // public function usuarios(): HasMany { return $this->hasMany(User::class); }
    // public function equipos(): HasMany  { return $this->hasMany(Equipo::class); }
}