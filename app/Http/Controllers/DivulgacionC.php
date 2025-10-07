<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\divulgacion;
//INTENTO
use Illuminate\Support\Facades\DB;


class DivulgacionC extends Controller
{

    public function index()
    {
        $VarDivulgacion = divulgacion::all();

        return view('modulos/servicios.cultura',compact('VarDivulgacion'));
    }

    public function create()
    {
     return view('modulos/Divulgacion/publicaciones.formulario_divulgacion');  
    }
    
    public function store(Request $request)
    {
        $storeData = $request->validate([
            
            'tipoinfo_cult' => 'required|max:100',
            'titulo_cult' => 'required|max:100',
            'descripcion_cult' => 'required|max:255',
            'archivo_cult'=>'mimetypes:application/pdf|max:10000',
            'hrs_cult'=> 'required|max:50',
            'fecha_cult'=>'required|max:50',
            'imagen_d' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if($imagen = $request->file('imagen_d')){
            $rutaGuardarImg ='DivulgacionImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $storeData['imagen_d'] = $imagenPublic;
        }
        //intento de guardar archivo
        /*if ($request->hasFile('archivo_cult')){
            $archivo=$request->file('archivo_cult');
            $archivo->move(public_path().'/ArchivosPrueba/',$archivo->getClientOriginalExtension());
            $storeData['archivo_cult']= $archivo;
        }*/
        //Guardado de PDF
        if ($request->hasFile('archivo_cult')){
            $archivo=$request->file('archivo_cult');
            $nomPdf= 'pdf_'.time().'.'.$archivo->guessExtension();
            $rutaPdf= public_path('ArchivosPrueba/'.$nomPdf);

            if($archivo->guessExtension()=='pdf'){
                copy($archivo,$rutaPdf);
                $storeData['archivo_cult']=$nomPdf;
            }
           
        }

        $VarDivulgacion = divulgacion::create($storeData);
        return redirect('/ControlDivulgacion')->with('success', 'SE GUARDO CORRECTAMENTE');
        
    }
    
    public function show($id)
    {
        //
    }
    
    public function edit($id)
    {
        $VarDivulgacion = divulgacion::findOrFail ($id);
        return view ('modulos/Divulgacion/publicaciones.formulario_edit',compact('VarDivulgacion'));

    }
   
    public function update(Request $request, $id)
    {
        $updateData = $request->validate([
            'tipoinfo_cult' => 'required|max:100',
            'titulo_cult' => 'required|max:100',
            'descripcion_cult' => 'required|max:255',
            'archivo_cult'=> 'mimetypes:application/pdf|max:10000',
            'hrs_cult'=> 'required|max:50',
            'fecha_cult'=>'required|max:50',
        ]);
        
        if($imagen = $request->file('imagen_d')){
            $rutaGuardarImg ='DivulgacionImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $updateData['imagen_d'] = $imagenPublic;
        }else{
            unset ($updateData ['imagen_d']);
        }

        //Guardado de PDF
        if ($request->hasFile('archivo_cult')){
            $archivo=$request->file('archivo_cult');
            $nomPdf= 'pdf_'.time().'.'.$archivo->guessExtension();
            $rutaPdf= public_path('ArchivosPrueba/'.$nomPdf);

            if($archivo->guessExtension()=='pdf'){
                copy($archivo,$rutaPdf);
                $updateData['archivo_cult']=$nomPdf;
            }
            
        }
        divulgacion::whereId($id)->update($updateData);
        return redirect('/ControlDivulgacion')->with('success','SE AH ACTUALIZADO');
    }
    

    public function destroy($id)
    {
       $VarDivulgacion=divulgacion::findOrFail($id);
       unlink(public_path('DivulgacionImg/'.$VarDivulgacion->imagen_d));
       unlink(public_path('ArchivosPrueba/'.$VarDivulgacion->archivo_cult));
       $VarDivulgacion->delete();
       return redirect('/ControlDivulgacion')->with('success','Se elimino correctamente');
    }
}