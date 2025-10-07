<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivContenido extends Model
{
    use HasFactory;
    protected $fillable = [
        'modulo_cont',
        'tipo_cont',
        'titulo_cont',
        'descripcion_cont',
        'img_cont',
        'vid_cont',
        'doc_cont',
        'fecha_cont',
        'hora_cont',
        'fecha_inicio',
        'fecha_fin',
        ];
}