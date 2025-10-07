<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DivContenido;
use Illuminate\Support\Facades\DB;

class DivViewController extends Controller
{

    public function index_medicina()
    {
    $UsuarioVerDiv = DivContenido::all();
    $orden = DivContenido::orderBy('id','DESC')->get();
    return view('modulos/servicios.medicina',compact('UsuarioVerDiv','orden'));
    }

    public function index_cultura()
    {
    $UsuarioVerDiv = DivContenido::all();
    $orden1 = DivContenido::orderBy('id','DESC')->get();
    return view('modulos/servicios.cultura',compact('UsuarioVerDiv','orden1'));
    }

    public function edit_cultura($id)
    {
        $UsuarioVerDiv = DivContenido::findOrFail ($id);
        $id_busca = $id;
        //$datallImg = DB::table('img_casos')->select('id','imagen')->where('caso_id','=',$id)->get('id','imagen');
        $imagenesCultura = DB::select('select * from img_casos where proyecto_id=?',[$id_busca]);
       
        return view('modulos/Divulgacion/proyectos.view_cultura_proyecto', ['imagenesCultura'=>$imagenesCultura,'proyecto_id'=>$id_busca],compact('UsuarioVerDiv','imagenesCultura'));
    }
}