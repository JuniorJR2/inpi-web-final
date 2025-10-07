<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImgCasos extends Model
{
    use HasFactory;
    protected $fillable = [
        'imagen',
        'path',
    ];
}
