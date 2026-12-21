<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Table('organizaciones')]
#[Fillable(['nombre','cif','email','telefono','activa','direccion'])]
class Organizacion extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizacionFactory> */
    use HasFactory;
}
