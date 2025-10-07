<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DivContenido;
use App\Models\ImgCasos;
use Illuminate\Support\Facades\DB;
class DivCulturaController extends Controller
{
    public function index()
    {
    $VarDivCult = DivContenido::all();
    $orden = DivContenido::orderBy('id','DESC')->get();
    return view('modulos/Divulgacion/contenido/vistas/cultura_principal',compact('VarDivCult','orden'));
    }  

   public function create()
   {
    return view('modulos/Divulgacion/contenido/formCreate.form_div_cultura');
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
            'hora_cont'=> 'max:50',
            'fecha_cont'=>'max:50',
            'fecha_inicio'=>'max:50',
            'fecha_fin'=>'max:50',
        ]);
        //Guardado de Imagen
        if($imagen = $request->file('img_cont')){
            $rutaGuardarImg ='DivulgacionImg/CulturaImg/';
            $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
            $imagen -> move($rutaGuardarImg, $imagenPublic);
            $storeData['img_cont'] = $imagenPublic;
        }
       //FIN Guardado de Imagen
        //Guardado de PDF
        if ($request->hasFile('doc_cont')){
            $archivo=$request->file('doc_cont');
            $nomPdf= 'pdf_'.time().'-'.$archivo->getClientOriginalName();
            $rutaPdf= public_path('DocumentosDivulgacion/CulturaDoc/'.$nomPdf);

            if($archivo->guessExtension()=='pdf'){
                copy($archivo,$rutaPdf);
                $storeData['doc_cont']=$nomPdf;
            }
        }
        //fin Guardado de PDF

        //Guardando datos, img y pdf
        $VarDivCult = DivContenido::create($storeData);

        //guardado de multiples imagenes
        $id_proyecto = $VarDivCult->id;
        $num = 1;
        if ($request->hasfile('imagen')) {
           
            $storeDataImg = $request->validate(([
                'imagen' => 'required',
                'imagen.*' => 'mimes:jpeg,png,jpg,gif,svg|max:4096',
                ]));

            foreach ($request->file('imagen') as $key => $imagen) {
                $numName = $num++;
                $imagenProyecto = date('YmdHis') . '-' . $numName . '.' . $imagen->getClientOriginalExtension();
                $rutaGuardarImg = 'DivulgacionImg/CulturaImg/CultProyectoImg/';

                $imagen->move($rutaGuardarImg, $imagenProyecto);

                $insert[$key]['imagen'] = $imagenProyecto;
                $insert[$key]['path'] = $rutaGuardarImg . $imagenProyecto;
                $insert[$key]['proyecto_id'] = $id_proyecto;
                //$insert[$key]['timestamp'] = date("Y-m-d H:i:s", strtotime('now'));
                //$storeDataImg['imagen'] = $imagenCaso;
            }
            //inserccion de multiples imagenes
            $VarDivCult = ImgCasos::insert($insert);
        }

        //Fin guardado multiples imagenes
        return redirect('/ContenidoCultura')->with('success', 'SE GUARDO CORRECTAMENTE');
        
    }

    public function show($id)
    {
        $id_busca = $id;
        //$datallImg = DB::table('img_casos')->select('id','imagen')->where('caso_id','=',$id)->get('id','imagen');
        $imagenesCultura = DB::select('select * from img_casos where proyecto_id=?',[$id_busca]);
        return view('/modulos/Divulgacion/contenido/multiplesImagenes.proyectoImgCultura',['imagenesCultura'=>$imagenesCultura,'proyecto_id'=>$id_busca]);
    }


    public function edit($id)
    {
        $VarDivCult = DivContenido::findOrFail ($id);
        return view ('modulos/Divulgacion/contenido/formEdit.form_edit_cultura',compact('VarDivCult'));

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
                'hora_cont'=> 'max:50',
                'fecha_cont'=>'max:50',
                'fecha_inicio'=>'max:50',
                'fecha_fin'=>'max:50',
            ]);

            //Actualizado y borrado de imagen anterior
        $VarDivCult =DivContenido::findOrFail ($id);
                if($imagen = $request->file('img_cont')){
                    $rutaGuardarImg ='DivulgacionImg/CulturaImg/';
                    $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
                    $imagen -> move($rutaGuardarImg, $imagenPublic);
                    //Condicion para borrar el archivo anterior
                        if($VarDivCult->img_cont != ''){
                        unlink(public_path('DivulgacionImg/CulturaImg/'.$VarDivCult->img_cont));
                        }
                        $updateData['img_cont'] = $imagenPublic;      
                }
            //FIN Actualizado y borrado de imagen anterior  

            //Actualizado PDF y borrar anterior
                if ($request->hasFile('doc_cont')){
                    $archivo=$request->file('doc_cont');
                    $nomPdf= 'pdf_'.time().'-'.$archivo->getClientOriginalName();
                    $rutaPdf= public_path('DocumentosDivulgacion/CulturaDoc/'.$nomPdf);
                    
                    if($archivo->guessExtension()=='pdf'){
                        //Condicion para borrar el archivo anterior
                        if($VarDivCult->doc_cont != ''){
                            unlink(public_path('DocumentosDivulgacion/CulturaDoc/'.$VarDivCult->doc_cont));
                            }
                        copy($archivo,$rutaPdf);
                        $updateData['doc_cont']=$nomPdf;
                    }
                }
             //Actualizado PDF y borrar anterior
            
        
        //Actualizado de multiples imagenes
        $id_proyecto = $VarDivCult->id;
        $num = 1;
        //$hola =$request->hasFile('tipo_cont');
        if ($request->hasfile('imagen')) { //si encuentra nuevas img borra las anteriores
            //Consultamos los nombres de las imagenes
            $NombresImg = DB::select('select * from img_casos where proyecto_id=?', [$id]);
            foreach ($NombresImg as $imgDelete) {
            //ciclo para borrar las imagenes 
            $Nombre = $imgDelete->imagen;
            $registros = DB::delete('delete from img_casos where proyecto_id=?',[$id]);
            unlink(public_path('DivulgacionImg/CulturaImg/CultProyectoImg/' . $Nombre));
            } 
            //despues de eliminar anteriores, guarda las nuevas imagenes
                $updateDataImg = $request->validate(([
                    'imagen',
                    'imagen.*' => 'mimes:jpeg,png,jpg,gif,svg|max:4096',
                    ]));
            
                foreach ($request->file('imagen') as $key => $imagen) {
                    $numName = $num++;
                    $imagenProyecto = date('YmdHis') . '-' . $numName . '.' . $imagen->getClientOriginalExtension();
                    $rutaGuardarImg = 'DivulgacionImg/CulturaImg/CultProyectoImg/';

                    $imagen->move($rutaGuardarImg, $imagenProyecto);

                    $insert[$key]['imagen'] = $imagenProyecto;
                    $insert[$key]['path'] = $rutaGuardarImg . $imagenProyecto;
                    $insert[$key]['proyecto_id'] = $id_proyecto;
                    //$insert[$key]['timestamp'] = date("Y-m-d H:i:s", strtotime('now'));
                    //$storeDataImg['imagen'] = $imagenCaso;
                }
                $VarDivCult = ImgCasos::insert($insert);
            //FIN despues de eliminar anteriores, guarda las nuevas imagenes   
        }
        //si se cambia de proyecto a cualquier otro tipo, borra las imagenes almacenadas en el proyecto cambiado
        elseif($request->input('tipo_cont') != 'Proyecto'){ 
                       //Consultamos los nombres de las imagenes
                       $NombresImg = DB::select('select * from img_casos where proyecto_id=?', [$id]);
                       foreach ($NombresImg as $imgDelete) {
                       //ciclo para borrar las imagenes 
                       $Nombre = $imgDelete->imagen;
                       $registros = DB::delete('delete from img_casos where proyecto_id=?',[$id]);
                       unlink(public_path('DivulgacionImg/CulturaImg/CultProyectoImg/' . $Nombre));
                       } 
        }
        //Fin actualizado multiples imagenes
        DivContenido::whereId($id)->update($updateData);
        return redirect('/ContenidoCultura')->with('success','SE AH ACTUALIZADO');
    }

    public function destroy(Request $request,$id)
    {
    //condicion para comprobar si se agregaron multiples imagenes
    if ($request->hasfile('imagen')) {
    //Consultamos los nombres de las imagenes
    $NombresImg = DB::select('select * from img_casos where proyecto_id=?', [$id]);
        foreach ($NombresImg as $imgDelete) {
        //ciclo para borrar las imagenes 
        $Nombre = $imgDelete->imagen;
         unlink(public_path('DivulgacionImg/CulturaImg/CultProyectoImg/' . $Nombre));
        }

        $VarDivCult=DivContenido::findOrFail($id);
        unlink(public_path('DivulgacionImg/CulturaImg/'.$VarDivCult->img_cont));
        if($request->hasfile('doc_cont')){ //si encuentra un documento, los borra
        unlink(public_path('DocumentosDivulgacion/CulturaDoc/'.$VarDivCult->doc_cont));
        }
    }
    else{//sino encuentra multiples imagenes, borra solo img y doc
    $VarDivCult=DivContenido::findOrFail($id);
       unlink(public_path('DivulgacionImg/CulturaImg/'.$VarDivCult->img_cont));
       if($request->hasfile('doc_cont')){ //si encuentra un documento, los borra
        unlink(public_path('DocumentosDivulgacion/CulturaDoc/'.$VarDivCult->doc_cont));
        }
    }

    //eliminandoo reeegistros
    $VarDivCult->delete();
    
    return redirect('/ContenidoCultura')->with('success','Se elimino correctamente');
    }
}