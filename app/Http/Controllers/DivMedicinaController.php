<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DivContenido;
class DivMedicinaController extends Controller
{
    public function index()
    {
        $VarDivMed = DivContenido::all();
    //return view('modulos/servicios.medicina',compact('VarDivMed'));
    return view('modulos/Divulgacion/contenido/vistas/medicina_principal',compact('VarDivMed'));
    }  

   public function create()
   {
    return view('modulos/Divulgacion/contenido/formCreate.form_div_medicina');
   }

   public function store(Request $request)
    {
        
        $storeData = $request->validate([
            
            'modulo_cont' => 'required|max:100',
            'tipo_cont'=> 'required|max:100',
            'titulo_cont' => 'required|max:100',
            'descripcion_cont' => 'required|max:255',
            'img_cont' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'vid_cont',
            'doc_cont'=>'mimetypes:application/pdf|max:10000',
            'hora_cont'=> 'required|max:50',
            'fecha_cont'=>'required|max:50',
        ]);
        if($imagen = $request->file('img_cont')){
            $rutaGuardarImg ='DivulgacionImg/MedicinaImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $storeData['img_cont'] = $imagenPublic;
        }
       
        //Guardado de PDF
        if ($request->hasFile('doc_cont')){
            $archivo=$request->file('doc_cont');
            $nomPdf= 'pdf_'.time().'-'.$archivo->getClientOriginalName();
            $rutaPdf= public_path('DocumentosDivulgacion/MedicinaDoc/'.$nomPdf);

            if($archivo->guessExtension()=='pdf'){
                copy($archivo,$rutaPdf);
                $storeData['doc_cont']=$nomPdf;
            }
           
        }

        $VarDivMed = DivContenido::create($storeData);
        return redirect('/ContenidoMedicina')->with('success', 'SE GUARDO CORRECTAMENTE');
        
    }

    public function edit($id)
    {
        $VarDivMed = DivContenido::findOrFail ($id);
        return view ('modulos/Divulgacion/contenido/formEdit.form_edit_medicina',compact('VarDivMed'));

    }

        public function update(Request $request, $id)
        {
            $updateData = $request->validate([
                'modulo_cont' => 'required|max:100',
                'tipo_cont'=> 'required|max:100',
                'titulo_cont' => 'required|max:100',
                'descripcion_cont' => 'required|max:255',
                'img_cont' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'vid_cont',
                'doc_cont'=>'mimetypes:application/pdf|max:10000',
                'hora_cont'=> 'required|max:50',
                'fecha_cont'=>'required|max:50',
            ]);
            //Actualizado y borrado de imagen anterior
            $VarDivMed =DivContenido::findOrFail ($id);
                if($imagen = $request->file('img_cont')){
                    $rutaGuardarImg ='DivulgacionImg/MedicinaImg/';
                    $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
                    $imagen -> move($rutaGuardarImg, $imagenPublic);
                    //Condicion para borrar el archivo anterior
                        if($VarDivMed->img_cont != ''){
                        unlink(public_path('DivulgacionImg/MedicinaImg/'.$VarDivMed->img_cont));
                        }
                        $updateData['img_cont'] = $imagenPublic;      
                }
                
            //Guardado de PDF
                if ($request->hasFile('doc_cont')){
                    $archivo=$request->file('doc_cont');
                    $nomPdf= 'pdf_'.time().'-'.$archivo->getClientOriginalName();
                    $rutaPdf= public_path('DocumentosDivulgacion/MedicinaDoc/'.$nomPdf);
                    
                    if($archivo->guessExtension()=='pdf'){
                        //Condicion para borrar el archivo anterior
                        if($VarDivMed->doc_cont != ''){
                            unlink(public_path('DocumentosDivulgacion/MedicinaDoc/'.$VarDivMed->doc_cont));
                            }
                        copy($archivo,$rutaPdf);
                        $updateData['doc_cont']=$nomPdf;
                    }
                
                }

            DivContenido::whereId($id)->update($updateData);
            return redirect('/ContenidoMedicina')->with('success','SE AH ACTUALIZADO');
        }

    public function destroy($id)
    {
       $VarDivMed=DivContenido::findOrFail($id);
       unlink(public_path('DivulgacionImg/MedicinaImg/'.$VarDivMed->img_cont));
       unlink(public_path('DocumentosDivulgacion/MedicinaDoc/'.$VarDivMed->doc_cont));
       $VarDivMed->delete();
       return redirect('/ContenidoMedicina')->with('success','Se elimino correctamente');
    }
}