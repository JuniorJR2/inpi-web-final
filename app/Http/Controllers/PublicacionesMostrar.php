<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\DivDefensoria;

use Illuminate\Http\Request;

class PublicacionesMostrar extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $DivulDef = DivDefensoria::all();
        $correo = 'promotorDefensoria@gmail.com';
        $user = DB::select('select name, apellido_p, apellido_m, cargo from users where email = ?',[$correo]);
        return view('/modulos/servicios/Defensoria.defensoria', compact('DivulDef','user'));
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