<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CitasModel;
use Illuminate\Support\Facades\DB;
use LengthException;

class AutoCitasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $Ide = DB::table('citas_models')->orderBy('id', 'desc')->first();
        $Fecha = $Ide->fecha;
        $Hora = $Ide->hora;
        //var_dump("var dump hora", $Hora);
        //var_dump("var dump fecha", $Fecha);

        $Citas = DB::select('select fecha from citas_models where fecha=?', [$Ide->fecha]);
        //var_dump($Citas);
        $Count = 0;
        foreach ($Citas as $num) {
            $Count++;
        }
        //var_dump('contador de citas->', $Count);

        if ($Count == 1 || $Count == 2 || $Count == 3 || $Count == 4) {
            $separacion = explode("-", $Fecha);
            $year = $separacion[0];
            $month = $separacion[1];
            $day = $separacion[2];

            $separacion2 = explode(":", $Hora);
            $hour = $separacion2[0];
            $min = $separacion2[1];

            $sumHour = $hour + 1;

            if ($day == 31) {
                $newDay = '01';
                $month = $month + 1;
                //var_dump($newDay);
            } else {
                $newDay = $day;
                //var_dump("xs", $newDay);
            }

            if ($month == 12 && $newDay == 31) {
                $year = $year + 1;
                //var_dump("soy el final del año: ", $year);
            }

            $newDate = $year . '-' . $month . '-' . $newDay;
            if ($sumHour > 9) {
                $newHour = $sumHour . ':' . $min;
            } else {
                $newHour = '0' . $sumHour . ':' . $min;
            }


            $newCitaStart = $newDate . 'T' . $newHour;
            if ($newHour > 9) {
                $sumHour = $hour + 2;
                $newHourEnd = $sumHour . ':' . $min;
            } else {
                $sumHour = $hour + 2;
                if ($sumHour > 9) {
                    $newHourEnd = $sumHour . ':' . $min;
                } else {
                    $newHourEnd = '0' . $sumHour . ':' . $min;
                }
            }
            $newCitaEnd = $newDate . 'T' . $newHourEnd;
            //var_dump("new day: ", $newCitaStart);
        } else if ($Count == 5) {
            $separacion = explode("-", $Fecha);
            $year = $separacion[0];
            $month = $separacion[1];
            $day = $separacion[2];

            $newDay = $day + 1;

            $newDate = $year . '-' . $month . '-' . $newDay;
            $newHour = "08:00";
            $newHourEnd = "09:00";

            $newCitaStart = $newDate . 'T' . $newHour;

            $newCitaEnd = $newDate . 'T' . $newHourEnd;
            //var_dump("new day: ", $newCitaStart);
        }

        return view('modulos/servicios.form_citas', compact('newCitaStart', 'newCitaEnd', 'newDate', 'newHour'));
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
    public function update(Request $request, $id)
    {
        //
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
    }
}
