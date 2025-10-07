<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class divulgacion extends Model
{
    use HasFactory;
    protected $fillable = [
    'tipoinfo_cult',
    'titulo_cult',
    'descripcion_cult',
    'archivo_cult',
    'hrs_cult',
    'fecha_cult',
    'imagen_d',

    ];
}
