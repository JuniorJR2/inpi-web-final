@extends('layouts.app')

@section('title', 'Defensoria jurídica - Dashboard')

@section('content')
<div class="row">
    <div class="col">
        <h2>Servicios de Defensoría Juridica</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4 " href="{{ route('login') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Servicio</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td scope="row">1</td>
            <td>Casos y Seguimiento</td>
            <td>
                <div>
                    @if (@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
                    <div class="row" style="text-align: center;">
                        <div class="col">
                            <a role="button" class="btn btn-confirm rounded-pill" href="{{ route('defensoria_seguimiento.create') }}"><img src="{{asset('assets/img/add.png')}}" class="icons">Agregar caso</a>
                        </div>
                        <div class="col">
                            <a role="button" class="btn btn-show rounded-pill" href="{{ route('defensoria_casos.index') }}"><img src="{{asset('assets/img/show.png')}}" class="icons">Ver Casos</a>
                        </div>
                    </div>
                    @endif
                </div>
            </td>
        </tr>
        <tr>
            <td scope="row">2</td>
            <td>Publicaciones</td>
            <td>
                @if (@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
                <div class="row" style="text-align: center;">
                    <div class="col">
                        <a role="button" class="btn btn-confirm rounded-pill" href="{{ route('defensoria_divulgacion.create') }}"><img src="{{asset('assets/img/add.png')}}" class="icons">Agregar Publicación</a>
                    </div>
                    <div class="col">
                        <a role="button" class="btn btn-show rounded-pill" href="{{ route('defensoria_divulgacion.index') }}"><img src="{{asset('assets/img/show.png')}}" class="icons">Ver publicaciones</a>
                    </div>
                </div>
                @endif
            </td>
        </tr>
        <tr>
            <td scope="row">3</td>
            <td>Citas</td>
            <td>
                @if (@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
                <div class="row" style="text-align: center;">
                    <div class="col">
                        <a role="button" class="btn btn-confirm rounded-pill" href="{{ route('auto_citas.index') }}"><img src="{{asset('assets/img/add.png')}}" class="icons">Agendar cita</a>
                    </div>
                    <div class="col">
                        <a role="button" class="btn btn-show rounded-pill" href="{{url('/fullcalender/Defensoria juridica')}}"><img src="{{asset('assets/img/show.png')}}" class="icons">Ver citas</a>
                    </div>
                </div>
                @endif
            </td>
        </tr>
    </tbody>
</table>


@endsection