<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sitio extends Model
{
    use HasFactory;
    protected $fillable = [
        'codigo',
        'ubicacion',
        'tipo',
        'superficie',
        'actividad',
        'horario_funcionamiento',
        'dias_funcionamiento',
        'georeferencia',
        'acera',
        'sindicato',
        'estado',
    ];
}
