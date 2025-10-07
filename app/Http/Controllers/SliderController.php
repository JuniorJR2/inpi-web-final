<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DivSlider;

class SliderController extends Controller
{
    public function index()
    {
        $VarDivSld = DivSlider::all();
        return view('modulos/Divulgacion/slider.slider_view',compact('VarDivSld'));
    }

    public function create()
    {
     return view('modulos/Divulgacion/slider.formulario_slider');  
    }

    //Guardado de datos del slider
    public function store(Request $request)
    {
        $storeData = $request->validate([
            'modulo_sld' => 'required|max:100',
            'titulo_sld' => 'required|max:100',
            'texto_sld' => 'required|max:255',
            'img_sld' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'doc_sld'=>'mimetypes:application/pdf|max:10000',
            'vid_sld', 
            
        ]);
        //Guardado de imagen
        if($imagen = $request->file('img_sld')){
            $rutaGuardarImg ='DivulgacionImg/SliderImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $storeData['img_sld'] = $imagenPublic;
        }
        //Guardado de PDF
        if ($request->hasFile('doc_sld')){
            $archivo_sld=$request->file('doc_sld');
            $nomPdf= 'pdf_'.time().'.'.$archivo_sld->guessExtension();
            $rutaPdf= public_path('DocumentosDivulgacion/SliderDoc/'.$nomPdf);

            if($archivo_sld->guessExtension()=='pdf'){
                copy($archivo_sld,$rutaPdf);
                $storeData['doc_sld']=$nomPdf;
            }
           
        }

        $VarDivSld = DivSlider::create($storeData);
        return redirect('/Slider')->with('success', 'SE GUARDO CORRECTAMENTE');
        
    }

    public function edit($id)
    {
        $VarDivSld = DivSlider::findOrFail ($id);
        return view ('modulos/Divulgacion/slider.formulario_edit_slider',compact('VarDivSld'));

    }
    public function update(Request $request, $id)
    {
        $VarDivSld=DivSlider::findOrFail($id);
        $updateData = $request->validate([
            'modulo_sld' => 'required|max:100',
            'titulo_sld' => 'required|max:100',
            'texto_sld' => 'required|max:255',
            'doc_sld'=>'mimetypes:application/pdf|max:10000',
            'vid_sld', 
            
        ]);
        //Guardado de imagen
        if($imagen = $request->file('img_sld')){
            $rutaGuardarImg ='DivulgacionImg/SliderImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $updateData['img_sld'] = $imagenPublic;

            if($VarDivSld->img_sld != ''){
                unlink(public_path('DivulgacionImg/SliderImg/'.$VarDivSld->img_sld));
                }
                $updateData['img_sld'] = $imagenPublic;
        }
        //Guardado de PDF
        if ($request->hasFile('doc_sld')){
            $archivo_sld=$request->file('doc_sld');
            $nomPdf= 'pdf_'.time().'.'.$archivo_sld->guessExtension();
            $rutaPdf= public_path('DocumentosDivulgacion/SliderDoc/'.$nomPdf);

            if($archivo_sld->guessExtension()=='pdf'){
                if($VarDivSld->doc_sld != ''){
                unlink(public_path('DocumentosDivulgacion/SliderDoc/'.$VarDivSld->doc_sld));
                }
                copy($archivo_sld,$rutaPdf);
                $updateData['doc_sld']=$nomPdf;
            }
           
        }
       DivSlider::whereId($id)->update($updateData);
        return redirect('/Slider')->with('success','SE AH ACTUALIZADO');
    }

    public function destroy($id)
    {
       $VarDivSld=DivSlider::findOrFail($id);
       unlink(public_path('DivulgacionImg/SliderImg/'.$VarDivSld->img_sld));
       if($VarDivSld->doc_sld != ''){
       unlink(public_path('DocumentosDivulgacion/SliderDoc/'.$VarDivSld->doc_sld));
       }
       $VarDivSld->delete();
       return redirect('/Slider')->with('success','Se elimino correctamente');
    }
}