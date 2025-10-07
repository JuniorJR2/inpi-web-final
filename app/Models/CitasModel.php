<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitasModel extends Model
{
    use HasFactory;
    protected $fillable = [
        'estatus',
        'servicio',
        'title',
        'apellido_p',
        'apellido_m',
        'sexo',
        'promotor',
        'correo',
        'num_telefono',
        'tipo_cita',
        'comentarios',
        'start',
        'end',
        'fecha',
        'hora',
    ];
}
