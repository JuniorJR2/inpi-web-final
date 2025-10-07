@extends('layouts.base')

@section('content')
<br>
<!--Vista de la  Divulgacion-->
<div class="container-fluid container-sm" align="center">
    <h2 class="section-title bg-white text-start text-primary pe-3">Información del Proyecto</h2>
    <br>
    @if($UsuarioVerDiv->modulo_cont == 'Manifestaciones Culturales' && $UsuarioVerDiv->tipo_cont == 'Proyecto')
    <div class="card border-5 mb-3" style="max-width: 1000px;">
        <br>
        <div class="row g-0">
            <div class="col-md-4">
                <img width="200px" height="200px" src="/DivulgacionImg/CulturaImg/{{ $UsuarioVerDiv->img_cont }}"
                    alt="Archivo">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="mb-2 text-muted">{{$UsuarioVerDiv->tipo_cont}}</h5>
                    <h2 class="card-title">{{$UsuarioVerDiv->titulo_cont}}</h2>
                    <p class="card-text-break fs-4">{{$UsuarioVerDiv->descripcion_cont}}</p>
                </div>
            </div>
        </div>
        <br>
    </div>
    <br>
    <h4 class="section-title bg-white text-start pe-3">Mas imagenes</h4>
    <br>
    @foreach ($imagenesCultura as $imgInfo)

    <div class="row">
        <div class="col-sm-6 col-md-4">
            <ul>
                <a class="ligthbox">
                    <img width="250px" height="250px"
                        src="/DivulgacionImg/CulturaImg/CultProyectoImg/{{ $imgInfo->imagen }}" alt="Imagenes">
                </a>
            </ul>
        </div>
    </div>
    @endforeach
    @endif

</div>

@endsection