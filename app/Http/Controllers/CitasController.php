<?php

namespace App\Http\Controllers;

use App\Models\CitasModel;
use App\Models\User;
use Illuminate\Http\Request;

class CitasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $CitasDatos = CitasModel::all();

        return view('modulos/servicios.citas_view',compact('CitasDatos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('modulos/servicios.form_citas');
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

        $storeDataCitas = $request->validate([
            'estatus',
            'servicio' => 'required|max:255',
            'title' => 'required|max:255',
            'apellido_p' => 'required|max:255',
            'apellido_m' => 'required|max:255',
            'sexo' => 'required|max:255',
            'promotor' => 'required|max:255',
            'correo' => 'required|max:255',
            'num_telefono' => 'required|max:255',
            'tipo_cita' => 'required|max:255',
            'comentarios' => 'required',
            'start'=> 'required',
            'end'=>'required',
            'fecha'=> 'required',
            'hora'=>'required',
        ]);
        
        $servicioSave = $request->get('servicio');
        
        if($servicioSave == 'Defensoriajuridica')
        {
            $servicio = 'Defensoria juridica';
            $storeDataCitas['servicio'] = $servicio;
        }
        else if($servicioSave == 'Derechosdelamujer'){
            $servicio = 'Derechos de la mujer';
            $storeDataCitas['servicio'] = $servicio;
        }

        $CitasDatos = CitasModel::create($storeDataCitas);
        var_dump($servicioSave);
        return redirect('/citas')->with('bien', 'Cita agendada correctamente!');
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
        $CitasDatos = CitasModel::findOrFail($id);
        return view('modulos/servicios.form_citas_edit',compact('CitasDatos'));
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
        $updateDataCitas = $request->validate([
            'estatus',
            'servicio' => 'required|max:255',
            'title' => 'required|max:255',
            'apellido_p' => 'required|max:255',
            'apellido_m' => 'required|max:255',
            'sexo' => 'required|max:255',
            'promotor' => 'required|max:255',
            'correo' => 'required|max:255',
            'num_telefono' => 'required|max:255',
            'tipo_cita' => 'required|max:255',
            'comentarios' => 'required',
            'start'=> 'required',
            'end' => 'required',
            'fecha'=> 'required',
            'hora'=>'required',
        ]);

        CitasModel::whereId($id)->update($updateDataCitas);
        return redirect('/citas')->with('bien', 'Cita actualizada correctamente!');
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
        $CitasDatos = CitasModel::findOrFail($id);
        $CitasDatos->delete();
        return redirect('/citas')->with('success','Cita eliminada correctamente!');
    }

    public function search(Request $request)
    {
        /*$output="";
        $user=User::where('name', 'Like','%'.$request->search.'%')->
        orWhere('email', 'Like','%'.$request->search.'%')->
        get();

        foreach($user as $user)
        {
            $output.= 
            '<tr>
                <td> '.$user->name.'</td>
                <td> '.$user->apellido_p.'</td>
                <td> '.$user->apellido_m.'</td>
            </tr>';
        }*/
        if ($request->ajax()) {
            $output = '';
            $user = CitasModel::where('title', 'LIKE', '%' . $request->search . '%')->get();

            if ($user) {
                foreach ($user as $user) {
                    $output .=
                        '
                        <h5 class="mb-0">'.$user->title.'</h5>
                        ';
                }
                return response()->json($output);
            }
        }
        return view('modulos/servicios.citas_view');
    }
}
