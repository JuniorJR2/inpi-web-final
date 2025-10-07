<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivDefensoria extends Model
{
    use HasFactory;
    protected $fillable = [
        'tipo_info',
        'titulo_info',
        'descripcion_info',
        'ubicacion_info',
        'hora_info',
        'fecha_info',
        'archivo_info',
        'imagen_info'
    ];
}

