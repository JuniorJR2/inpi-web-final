<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DefSeguimiento;
use App\Models\ImgCasos;
use Illuminate\Support\Facades\DB;

class CasosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $datall = DefSeguimiento::all();
        
        //$todos = DB::select('select id from def_seguimientos');

        //$convert = json_encode($todos);

        //$datallImg = DB::select('select imagen from img_casos where caso_id = ?', [1]);
        //var_dump($datallImg);
        return view('modulos/servicios/Defensoria/casos',compact('datall'));
        //->with('datallImg',$datallImg)
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $id_shearch = $id;
        //$datallImg = DB::table('img_casos')->select('id','imagen')->where('caso_id','=',$id)->get('id','imagen');
        $datallImg = DB::select('select * from img_casos where caso_id=?',[$id_shearch]);

        return view('/modulos/servicios/Defensoria.gestorImg',['datallImg'=>$datallImg,'caso_id'=>$id_shearch]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
