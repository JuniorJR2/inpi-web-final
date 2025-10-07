<?php

namespace App\Http\Controllers;

use App\Models\ImgCasos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\VarDumper\Caster\ImgStub;

class gestorImgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('/modulos/servicios/Defensoria.gestorImg');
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

    public function edit($id)
    {
        $gestorImg = ImgCasos::findOrFail($id);
        return view('/modulos/servicios/Defensoria.editgestorImg', ['gestorImg' => $gestorImg]);
    }

    public function update(Request $request, $id)
    {
        //
        $updateData = request()->validate([
            'imagen' => 'required|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'path' => 'required',
            'caso_id' => 'required',
        ]);

        $gestorImgUpdate = ImgCasos::findOrFail($id);

        if ($imagen = $request->file('imagen')) {
            $rutaGuardarImg = 'Defensoria/DefImgs/';
            $imagenCaso = 'MOD' . '-' . $gestorImgUpdate->imagen;
            $imagen->move($rutaGuardarImg, $imagenCaso);

            if ($gestorImgUpdate->imagen != '') {
                unlink(public_path('Defensoria/DefImgs/' . $gestorImgUpdate->imagen));
            }

            $updateData['imagen'] = $imagenCaso;
        } else {
            unset($updateData['imagen']);
        }

        ImgCasos::whereId($id)->update($updateData);
        return redirect('/defensoria_casos')->with('success', 'Registro actualizado satisfactoriamente');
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
        $datall = ImgCasos::findOrFail($id);
        unlink(public_path('Defensoria/DefImgs/' . $datall->imagen));
        $datall->delete();
        return redirect('/defensoria_casos')->with('success', 'Registro eliminado satisfactoriamente');
    }
}
