@extends('layouts.base')

@section('title', 'Defensoria jurídica')

@section('content')

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="img-border">
                        <img class="img-fluid" src="{{ asset('assets/img/defensoria.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h6 class="section-title bg-white text-start text-primary pe-3">Acerca del departamento</h6>
                        <h1 class="display-6 mb-4">¿Qué hacemos en el departamento <span class="text-primary">Defensoría
                                Jurídica</span>?</h1>
                        <p align="justify">En este departamento brindamos asesorias, y promovemos la voz del pueblo indigena
                            ante las autoridades
                            en lo que son los casos como juicios, nos encargamos de hacer valer su voz en su lengua natal,
                            teniendo siempre como principio el estar con las personas el tiempo necesario para que su caso
                            sea resuelto.
                        </p>
                        <div class="d-flex align-items-center mb-4 pb-2">
                            <img class="flex-shrink-0 rounded-circle" src="{{ asset('assets/img/defensoria.jpg') }}"
                                alt="" style="width: 50px; height: 50px;">
                            <div class="ps-4">
                                @foreach ($user as $datos)
                                    <h6>{{ $datos->name }} {{ $datos->apellido_p }} {{ $datos->apellido_m }}</h6>
                                    <small>Promotor de Defensoría Jurídica</small>
                                @endforeach
                            </div>
                        </div>
                        <a href="/modulos/defensoria/sabermas" class="btn text-white rounded-pill py-3 px-5"
                            style="background-color: #a11f41; display:none;">Saber más...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    @can('defensoria-edit')
        <a href="/modulos/defensoria/dashboard" style="display: none;" class="btn btn-primary">Dashboard</a>
    @endcan

    <!--PUBLICACIONES INICIO-->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row">
                @foreach ($DivulDef as $Public)
                    <div class="col-sm-6">
                        <div class="card">
                            <img src="Defensoria/DefDivImg/{{ $Public->imagen_info }}" class="card-img-top" alt="Archivo"
                                style="width: 100%; height:250px;">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">{{ $Public->tipo_info }}</h6>
                                <h5 class="card-title">{{ $Public->titulo_info }}</h5>
                                <p class="card-text">{{ $Public->descripcion_info }}</p>
                                <h5 class="card-title">Fecha de encuentro:</h5>
                                <p class="card-text">{{ $Public->fecha_info }}</p>
                                <h5 class="card-title">Hora de encuentro:</h5>
                                <p class="card-text">{{ $Public->hora_info }} Hrs</p>
                                <h5 class="card-title">Ubicación de encuentro:</h5>
                                <p class="card-text">{{ $Public->ubicacion_info }}</p>
                                <p class="card-text" style="display: none;">{{ $Public->id }}</p>
                                <a href="Defensoria/ArchivosDef/{{ $Public->archivo_info }}" target="blank_"
                                    class="btn btn-warning btn-sm">Ver archivo</a>

                                @can('defensoria-edit')
                                    <a href="{{ route('defensoria_divulgacion.edit', $Public->id) }}"
                                        class="btn btn-primary btn-sm">Editar</a>
                                @endcan
                                @can('defensoria-delete')
                                    <form action=" {{ route('defensoria_divulgacion.destroy', $Public->id) }}" method="POST"
                                        style="display: inline-block" id="formBorrar" class="formBorrar">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"" type=" submit">Borrar</button>
                                    </form>
                                @endcan

                            </div>
                        </div>
                        <br><br>
                    </div>
                @endforeach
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
                                        title: '¿Desea eliminar este registro?',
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
                                                'Tu registro ha sido eliminado.',
                                                'success'
                                            )
                                        }
                                    })

                                }, false)
                            })
                    })()
                </script>
            </div>
        </div>
    </div>

    <!--PUBLICACIONES FIN-->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h6 class="section-title bg-white text-center text-primary px-3">Actividades</h6>
                <h1 class="display-6 mb-4">Seleccione lo que quiere hacer...</h1>
            </div>
            <div class="row g-4">
                @if (Route::has('login'))
                    @auth
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <a class="service-item d-block rounded text-center h-100 p-4" href="/defensoria_seguimiento">
                                <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/seguimientos.png') }}" alt="">
                                <h4 class="mb-0">Seguimiento</h4>
                            </a>
                        </div>
                    @else
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('login') }}">
                                <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/seguimientos.png') }}" alt="">
                                <h4 class="mb-0">Seguimiento</h4>
                            </a>
                        </div>
                    @endauth
                @endif

                @if (Route::has('login'))
                    @auth
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                            <a class="service-item d-block rounded text-center h-100 p-4"
                                href="{{ route('auto_citas.index') }}">
                                <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/citas.png') }}" alt="">
                                <h4 class="mb-0">Citas</h4>
                            </a>
                        </div>
                    @else
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                            <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('login') }}">
                                <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/citas.png') }}" alt="">
                                <h4 class="mb-0">Citas</h4>
                            </a>
                        </div>
                    @endauth
                @endif

                @if (Route::has('login'))
                    @auth
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                            <a class="service-item d-block rounded text-center h-100 p-4" href="">
                                <img width="170px" heigth="170px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/chat.png') }}" alt="">
                                <h4 class="mb-0">Chat</h4>
                            </a>
                        </div>
                    @else
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                            <a class="service-item d-block rounded text-center h-100 p-4" href="">
                                <img width="170px" heigth="170px" class="img-fluid rounded mb-4"
                                    src="{{ asset('assets/img/chat.png') }}" alt="">
                                <h4 class="mb-0">Chat</h4>
                            </a>
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>
    <!-- Service End -->
@endsection
