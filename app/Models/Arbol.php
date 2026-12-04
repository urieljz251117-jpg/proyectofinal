<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arbol extends Model
{
    protected $fillable = [
        'nombre',
        'cantidad',
        'ubicacion',
        'fecha',
        'descripcion',
        'foto'
    ];
}
