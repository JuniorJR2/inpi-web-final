<?php

namespace App\Http\Controllers;

use App\Models\DivDefensoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DivDefensoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('permission:defensoria-create', ['only' => ['create']]);
    }

    public function index()
    {
        //
        $DivulDef = DivDefensoria::all();
        return view('/modulos/servicios/Defensoria.publicaciones', compact('DivulDef'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('/modulos/servicios/defensoria.DivDefCreate');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $storeDataDivDef = $request->validate([
            'tipo_info' => 'required|max:255',
            'titulo_info' => 'required|max:255',
            'descripcion_info' => 'required',
            'hora_info' => 'required|max:255',
            'fecha_info' => 'required|max:255',
            'ubicacion_info' => 'required|max:255',
            'archivo_info' => 'mimetypes:application/pdf|max:4096',
            'imagen_info' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]);

        if ($imagen_info = $request->file('imagen_info')) {
            $rutaGuardarImg = 'Defensoria/DefDivImg/';
            $imagenDiv = date('YmdHis') . '.' . $imagen_info->getClientOriginalExtension();
            $imagen_info->move($rutaGuardarImg, $imagenDiv);
            $storeDataDivDef['imagen_info'] = $imagenDiv;
        }

        if ($request->hasFile('archivo_info')) {
            $archivo = $request->file('archivo_info');
            $nomPdf = 'pdf_' . time() . '.' . $archivo->guessExtension();
            $rutaPdf = public_path('Defensoria/ArchivosDef/' . $nomPdf);

            if ($archivo->guessExtension() == 'pdf') {
                copy($archivo, $rutaPdf);
                $storeDataDivDef['archivo_info'] = $nomPdf;
            }
        }
        $DivulDef = DivDefensoria::create($storeDataDivDef);
        return redirect('/defensoria_divulgacion')->with('completed', 'Publicación guardada correctamente!');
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
        $DivulDef = DivDefensoria::all();
        return view('/modulos/servicios/defensoria.defensoria', compact('DivulDef'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $DivulDef = DivDefensoria::findOrFail($id);
        return view('/modulos/servicios/defensoria.DivDefEdit', compact('DivulDef'));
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
        $updateDataDivDef = request()->validate([
            'tipo_info' => 'required|max:255',
            'titulo_info' => 'required|max:255',
            'descripcion_info' => 'required',
            'hora_info' => 'required|max:255',
            'fecha_info' => 'required|max:255',
            'ubicacion_info' => 'required|max:255',
            'archivo_info' => 'mimetypes:application/pdf|max:4096',
        ]);
        $deleteImg=DivDefensoria::findOrFail($id);
        if ($imagen_info = $request->file('imagen_info')) {
            $rutaGuardarImg = 'Defensoria/DefDivImg/';
            $imagenDiv = date('YmdHis') . '.' . $imagen_info->getClientOriginalExtension();
            $imagen_info->move($rutaGuardarImg, $imagenDiv);

            if ($deleteImg->imagen_info != '') {
                unlink(public_path('Defensoria/DefDivImg/' . $deleteImg->imagen_info));
            }
            $updateDataDivDef['imagen_info'] = $imagenDiv;
        } else {
            unset($updateDataDivDef['imagen_info']);
        }
        if ($request->hasFile('archivo_info')) {
            $archivo = $request->file('archivo_info');
            $nomPdf = 'pdf_' . time() . '.' . $archivo->guessExtension();
            $rutaPdf = public_path('Defensoria/ArchivosDef/' . $nomPdf);
            if ($archivo->guessExtension() == 'pdf') {
                copy($archivo, $rutaPdf);
                $updateDataDivDef['archivo_info'] = $nomPdf;
            }
        }
        DivDefensoria::whereId($id)->update($updateDataDivDef);
        return redirect('/defensoria_divulgacion')->with('success', 'Publicación actualizada satisfactoriamente!');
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
        $DivulDef = DivDefensoria::findOrFail($id);
        unlink(public_path('Defensoria/DefDivImg/' . $DivulDef->imagen_info));
        unlink(public_path('Defensoria/ArchivosDef/' . $DivulDef->archivo_info));
        $DivulDef->delete();
        return redirect('/defensoria_divulgacion')->with('completed', 'Publicación eliminada correctamenete!');
    }
}