<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivSlider extends Model
{
    use HasFactory;
    protected $fillable = [
        'modulo_sld',
        'titulo_sld',
        'texto_sld',
        'img_sld',
        'doc_sld',
        'vid_sld',
        ];
}