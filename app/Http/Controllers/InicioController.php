<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//PRUEBA 
use Illuminate\Support\Facades\DB;  
use App\Models\DivContenido;
use App\Models\DivSlider;
use App\Models\User;

class InicioController extends Controller
{
    public function __construct()
    {
       // $this->middleware('permission:sitioweb', ['only' => ['index']]);
    }
    

    //
    public function index()
    {
    //Para seccionar por tipo de info
    $consulta = DivContenido::all();
    $orden = DivContenido::orderBy('id','DESC')->get();
    //Para el slider 
    $consulta_slider = DivSlider::all();
    return view('modulos.index', compact('consulta','consulta_slider','orden'));
               
    }

    public function consulta ($id)
    {
        
    }
    
}