<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefSeguimiento extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombreClien', 
        'apellidoP_Clien', 
        'apellidoM_Clien', 
        'telefono_Clien', 
        'correo_Clien', 
        'direccion_Clien', 
        'descripcion',
        'estatus',
        'imagen',
        'archivo_caso'
    ];
}

