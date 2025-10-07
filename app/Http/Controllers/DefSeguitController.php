<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DefSeguimiento;
use App\Models\ImgCasos;
use Illuminate\Support\Facades\DB;
use Symfony\Component\VarDumper\Caster\ImgStub;

class DefSeguitController extends Controller
{
    /**A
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
        $datall = DefSeguimiento::all();
        return view('modulos/servicios/Defensoria/Servicios/seguimiento', compact('datall'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('modulos/servicios/Defensoria.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $storeData = request()->validate([
            'nombreClien' => 'required|max:255',
            'apellidoP_Clien' => 'required|max:255',
            'apellidoM_Clien' => 'required|max:255',
            'telefono_Clien' => 'required|max:255',
            'correo_Clien' => 'required|max:255',
            'direccion_Clien' => 'required|max:255',
            'descripcion' => 'required|max:5000',
            'estatus' => 'required|max:255',
            'archivo_caso' => 'mimetypes:application/pdf|max:4096',
        ]);

        if ($request->hasFile('archivo_caso')) {
            $archivo = $request->file('archivo_caso');
            $nomPdf = 'pdf_' . time() . '.' . $archivo->guessExtension();
            $rutaPdf = public_path('Defensoria/ArchivosCaso/' . $nomPdf);

            if ($archivo->guessExtension() == 'pdf') {
                copy($archivo, $rutaPdf);
                $storeData['archivo_caso'] = $nomPdf;
            }
        }

        $datall = DefSeguimiento::create($storeData);

        $id_caso = $datall->id;
        $num = 1;

        $storeDataImg = $request->validate(([
            'imagen' => 'required',
            'imagen.*' => 'mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]));

        if ($request->hasfile('imagen')) {
            foreach ($request->file('imagen') as $key => $imagen) {
                $numName = $num++;
                $imagenCaso = date('YmdHis') . '-' . $numName . '.' . $imagen->getClientOriginalExtension();
                $rutaGuardarImg = 'Defensoria/DefImgs/';

                $imagen->move(public_path() . '/Defensoria/DefImgs/', $imagenCaso);

                $insert[$key]['imagen'] = $imagenCaso;
                $insert[$key]['path'] = $rutaGuardarImg . $imagenCaso;
                $insert[$key]['caso_id'] = $id_caso;
                //$insert[$key]['timestamp'] = date("Y-m-d H:i:s", strtotime('now'));
                //$storeDataImg['imagen'] = $imagenCaso;

            }
        }

        $datall = ImgCasos::insert($insert);
        //$datall = ImgCasos::create($storeDataImg);

        return redirect('/defensoria_casos')->with('success', 'Registro creado satisfactoriamente');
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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $datall = DefSeguimiento::findOrFail($id);
        return view('modulos/servicios/Defensoria.edit', compact('datall'));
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
        $updateData = request()->validate([
            'nombreClien' => 'required|max:255',
            'apellidoP_Clien' => 'required|max:255',
            'apellidoM_Clien' => 'required|max:255',
            'telefono_Clien' => 'required|max:255',
            'correo_Clien' => 'required|max:255',
            'direccion_Clien' => 'required|max:255',
            'estatus' => 'required|max:255',
            'descripcion' => 'required|max:5000',
            'archivo_caso' => 'mimetypes:application/pdf|max:4096',
        ]);

        if ($request->hasFile('archivo_caso')) {
            $archivo = $request->file('archivo_caso');
            $nomPdf = 'pdf_' . time() . '.' . $archivo->guessExtension();
            $rutaPdf = public_path('Defensoria/ArchivosCaso/' . $nomPdf);

            if ($archivo->guessExtension() == 'pdf') {
                copy($archivo, $rutaPdf);
                $updateData['archivo_caso'] = $nomPdf;
            }
        }
        //$updateData -> update($imgUpdate);

        DefSeguimiento::whereId($id)->update($updateData);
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
        $datall = DefSeguimiento::findOrFail($id);
        //Eliminamos el archivo del la ruta en public
        unlink(public_path('Defensoria/ArchivosCaso/' . $datall->archivo_caso));

        //Eliminamos la información de la llave foranea en la tabla img_casos
        //$registros = DB::delete('delete from img_casos where caso_id=?',[$id]);

        //Consultamos los nombres de las imagenes
        $NombresImg = DB::select('select * from img_casos where caso_id=?', [$id]);
        foreach ($NombresImg as $imgDelete) {
            $Nombre = $imgDelete->imagen;
            unlink(public_path('Defensoria/DefImgs/' . $Nombre));
        }

        //Eliminamos los registros en la tabla de casos
        $datall->delete();

        return redirect('/defensoria_casos')->with('success', 'Registro eliminado satisfactoriamente');
    }
}
