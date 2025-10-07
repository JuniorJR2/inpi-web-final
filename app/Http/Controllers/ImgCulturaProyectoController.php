<?php

namespace App\Http\Controllers;
use App\Models\ImgCasos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\VarDumper\Caster\ImgStub;

class ImgCulturaProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('/modulos/Divulgacion/contenido/multiplesImagenes.proyectoImgCultura');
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
        return view('/modulos/Divulgacion/contenido/multiplesImagenes.EDITproyectoImgCultura', ['gestorImg' => $gestorImg]);
    }

    public function update(Request $request, $id)
    {
        //
        $updateData = request()->validate([
            'imagen' => 'required|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'path' => 'required',
            'proyecto_id' => 'required',
        ]);

        $gestorImgUpdate = ImgCasos::findOrFail($id);

        if ($imagen = $request->file('imagen')) {
            $rutaGuardarImg = 'DivulgacionImg/CulturaImg/CultProyectoImg/';
            $imagenProyec = 'MOD' . '-' . $gestorImgUpdate->imagen;
            $imagen->move($rutaGuardarImg, $imagenProyec);

            if ($gestorImgUpdate->imagen != '') {
                unlink(public_path('DivulgacionImg/CulturaImg/CultProyectoImg/' . $gestorImgUpdate->imagen));
            }

            $updateData['imagen'] = $imagenProyec;
        } else {
            unset($updateData['imagen']);
        }

        ImgCasos::whereId($id)->update($updateData);
        return redirect('/ContenidoCultura')->with('success', 'Registro actualizado satisfactoriamente');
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
        unlink(public_path('DivulgacionImg/CulturaImg/CultProyectoImg/' . $datall->imagen));
        $datall->delete();
        return redirect('/ContenidoCultura')->with('success', 'Registro eliminado satisfactoriamente');
    }

}
