@extends('layouts.base')

@section('content')
<br>
<!--CONTENIDO DE LA DIFUSION -->
<div class="container-fluid">
    
    
    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="img-border">
                        <img class="img-fluid" src="{{ asset('assets/img/cultura.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h6 class="section-title bg-white text-start text-primary pe-3">Acerca del departamento</h6>
                        <h1 class="display-6 mb-4">¿Qué hacemos en el departamento <span class="text-primary">Manifestaciones Culturares?</span>?</h1>
                        <p align="justify">En este departamento brindamos el seguimiento de proyectos solicitados por la comunidad chontal,
                             ademas de realizar eventos en donde los pueblos indigenas puedan presentar sus obras y artesanias.
                        </p>
                        <div class="d-flex align-items-center mb-4 pb-2">
                            <img class="flex-shrink-0 rounded-circle" src="{{ asset('assets/img/defensoria.jpg') }}"
                                alt="" style="width: 50px; height: 50px;">
                            <div class="ps-4">
                                <h6>Nombre del promotor</h6>
                                <small>Cargo dentro del INPI</small>
                            </div>
                        </div>
                        <a href="/modulos/defensoria/sabermas" class="btn text-white rounded-pill py-3 px-5"
                            style="background-color: #a11f41">Saber más...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <h2 class="section-title bg-white text-start text-primary pe-3">Información del Modulo</h2>
    <!--Vista de la  Divulgacion-->
    <div>

        <div class="container" style="margin-top:50px;" align="center">
            <div class="row">
                <!--card 01 -->
                @foreach ($orden1 as $rellenar_p)
                @if($rellenar_p->modulo_cont == 'Manifestaciones Culturales' && $rellenar_p->tipo_cont != 'Proyecto')
                <div class="col-sm-4">
                    <div class="card" ">
                        <img width="250" height="250" src="/DivulgacionImg/CulturaImg/{{ $rellenar_p->img_cont }}"
                        class="card-img-top" alt="Archivo">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">{{$rellenar_p->tipo_cont}}</h6>
                            <h5 class="card-title">{{$rellenar_p->titulo_cont}}</h5>
                            <p class="card-text">{{$rellenar_p->descripcion_cont}}</p>
                            <p class="card-text" style="display:none;">{{$rellenar_p->id}}</p>

                            <!--Sino hay pdf no muestre el boton-->
                            @if($rellenar_p->doc_cont != '')
                            <a href="DocumentosDivulgacion/CulturaDoc/{{$rellenar_p->doc_cont}}" target="blank_"
                                class="btn btn-warning">VER ARCHIVO</a>
                            @else
                            <a style="display:none;" href="DocumentosDivulgacion/CulturaDoc/{{$rellenar_p->doc_cont}}"
                                target="blank_" class="btn btn-warning">VER ARCHIVO</a>
                            @endif

                            @can('culturales-edit')
                            <a href="{{route('ContenidoCultura.edit', $rellenar_p->id)}}" class="btn btn-primary btn-sm"">Edit</a>
                            @endcan

                            @can('culturales-delete')
                             <form class=" formBorrar" id="formBorrar"
                                action=" {{route('ContenidoCultura.destroy', $rellenar_p->id)}}" method="post"
                                style="display: inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                                @endcan
                        </div>
                    </div>
                </div>
                <br>
                @endif
                @endforeach
                <!-- end card -->


            </div>
        </div>

        <!--Seccion de proyectos-->

        <div class="container-fluid" align="center">
            <div class="row justify-content-center">
                <div class="container-xxl py-5">
                    <div class="container">
                        <h4 class="section-title bg-white text-start pe-3">Proyectos</h4>
                        <br>

                        <div class="row g-2">
                            @foreach ($UsuarioVerDiv as $rellenar_proyecto)
                            @if($rellenar_proyecto->modulo_cont == 'Manifestaciones Culturales' &&
                            $rellenar_proyecto->tipo_cont == 'Proyecto')
                            <!--Divulgacion, seccion de eventos-->

                            <div class="col-sm-6">
                                <div class="card">
                                    <img width=" 250" height="300"
                                        src="/DivulgacionImg/CulturaImg/{{ $rellenar_proyecto->img_cont }}"
                                        class="card-img-top" alt="Archivo">
                                    <div class="card-body">
                                        <h5 class="card-title">{{$rellenar_proyecto->titulo_cont}}</h5>
                                        <p class="card-text">{{$rellenar_proyecto->descripcion_cont}}</p>
                                        <h6 class="card-subtitle mb-2 text-muted">Inicio:
                                            {{$rellenar_proyecto->fecha_inicio}} - Fin:{{$rellenar_proyecto->fecha_fin}}
                                        </h6>
                                        <a href="{{url('/cultura_proyecto', $rellenar_proyecto->id)}}" class="btn btn-warning">Leer más</a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <!-- fin Divulgacion, seccion de eventos-->
                            @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Fin seccion de proyectos-->
    </div>
</div>

<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.formBorrar')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault()
                event.stopPropagation()

                Swal.fire({
                    title: '¿Desea eliminar esta publicacion?',
                    text: "Esta acción no se puede deshacer",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'No, cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, eliminar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                        Swal.fire(
                            'Eliminado!',
                            'Tu publicacion se ha sido eliminado.',
                            'success'
                        )
                    }
                })

            }, false)
        })
})()
</script>
@endsection