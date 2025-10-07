<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\CitasModel;
use Illuminate\Support\Facades\Log;

class FullCalenderController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function index(Request $request)
    {
        
        if($request->ajax()) {
           
                $data = CitasModel::whereDate('start', '>=', $request->start)
                       ->whereDate('end',   '<=', $request->end)
                       ->where('servicio', 'Derechos de la mujer')
                       ->get(['id', 'title', 'start', 'end' , 'fecha', 'hora', 'apellido_p', 'apellido_m','sexo','servicio','promotor','tipo_cita','correo','num_telefono','comentarios']);
  
                return response()->json($data);     
        }
  
        return view('fullcalender');
    }
 
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function ajax(Request $request)
    {
 
        switch ($request->type) {
           case 'add':

              $event = CitasModel::create([
                  'title' => $request->title,
                  'start' => $request->start,
                  'end' => $request->end,
                  'fecha' => $request->fecha,
                  'hora' => $request->hora,
                  'apellido_p' => $request->apellido_p,
                  'apellido_m' => $request->apellido_m,
                  'sexo' => $request->sexo,
                  'servicio' => $request->servicio,
                  'promotor' => $request->promotor,
                  'tipo_cita' => $request->tipo_cita,
                  'correo' => $request->correo,
                  'num_telefono' => $request->num_telefono,
                  'comentarios' => $request->comentarios,
              ]);
 
              return response()->json($event);
             break;
  
           case 'update':
              $event = CitasModel::find($request->id)->update([
                  'title' => $request->title,
                  'start' => $request->start,
                  'end' => $request->end,
                  'fecha' => $request->fecha,
                  'hora' => $request->hora,
                  'apellido_p' => $request->apellido_p,
                  'apellido_m' => $request->apellido_m,
                  'sexo' => $request->sexo,
                  'servicio' => $request->servicio,
                  'promotor' => $request->promotor,
                  'tipo_cita' => $request->tipo_cita,
                  'correo' => $request->correo,
                  'num_telefono' => $request->num_telefono,
                  'comentarios' => $request->comentarios,
              ]);
 
              return response()->json($event);
             break;
  
           case 'delete':
              $event = CitasModel::find($request->id)->delete();
  
              return response()->json($event);
             break;
            
            case 'edit':
                $event = CitasModel::selectRaw('COUNT(fecha) AS citas')
                        ->where('fecha', '=', $request->date)
                        ->where('servicio', '=', $request->serv)
                       ->get();
                      
                     /*$event = CitasModel::where('servicio', 'Derechos de la mujer')
                      ->get(['title']); */
                      
                echo $event[0];          
               break;
            
            case 'edit2':
                $event = CitasModel::selectRaw('COUNT(fecha) AS citas')
                        ->where('start', '=', $request->e)
                        ->where('servicio', '=', $request->serv)
                       ->get();
                      
                     /*$event = CitasModel::where('servicio', 'Derechos de la mujer')
                      ->get(['title']); */
                      
                echo $event[0];          
               break;

            case 'edit3':
                $event = CitasModel::selectRaw('COUNT(fecha) AS citas')
                        ->where('fecha', '=', $request->fecha)
                        ->where('id', '!=', $request->id)
                        ->where('servicio', '=', $request->serv)
                       ->get();
                      
                     /*$event = CitasModel::where('servicio', 'Derechos de la mujer')
                      ->get(['title']); */
                      
                echo $event[0];          
               break;

            case 'edit4':
                $event = CitasModel::selectRaw('COUNT(fecha) AS citas')
                        ->where('start', '=', $request->start)
                        ->where('id', '!=', $request->id)
                        ->where('servicio', '=', $request->serv)
                       ->get();
                      
                     /*$event = CitasModel::where('servicio', 'Derechos de la mujer')
                      ->get(['title']); */
                      
                echo $event[0];          
               break;
             
           default:
             # code...
             break;
        }
    }

    public function show(Request $request)
    {
        if($request->ajax()) {
           
            $data = CitasModel::whereDate('start', '>=', $request->start)
                   ->whereDate('end',   '<=', $request->end)
                   ->where('servicio', 'Defensoria juridica')
                   ->get(['id', 'title', 'start', 'end' , 'fecha', 'hora', 'apellido_p', 'apellido_m','sexo','servicio','promotor','tipo_cita','correo','num_telefono','comentarios']);

            return response()->json($data);                 
    }
    return view('fullcalender');
    }
}