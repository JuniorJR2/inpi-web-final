@extends('layouts.base')

@section('content')
<br>
<!--CONTENIDO DE LA DIFUSION -->
<div class="container-fluid">
    <h2 class="section-title bg-white text-start text-primary pe-3">Información del Modulo</h2>
    <!--Vista de la  Divulgacion-->
    <div>

        <div class="container" style="margin-top:50px;" align="center">
            <div class="row">
                <!--card 01 -->
                @foreach ($UsuarioVerDiv as $rellenar_p)
                @if($rellenar_p->modulo_cont == 'Medicina Tradicional')
                <div class="col-sm-4">
                    <div class="card" ">
                        <img style="max-height:400px; " src="/DivulgacionImg/MedicinaImg/{{ $rellenar_p->img_cont }}" class="card-img-top" alt="Archivo">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">{{$rellenar_p->tipo_cont}}</h6>
                            <h5 class="card-title">{{$rellenar_p->titulo_cont}}</h5>
                            <p class="card-text">{{$rellenar_p->descripcion_cont}}</p>
                            <p class="card-text" style="display:none;">{{$rellenar_p->id}}</p>

                            <!--Sino hay pdf no muestre el boton-->
                            @if($rellenar_p->doc_cont != '')
                            <a href="DocumentosDivulgacion/MedicinaDoc/{{$rellenar_p->doc_cont}}" target="blank_" class="btn btn-warning">VER ARCHIVO</a>
                            @else
                            <a style="display:none;" href="DocumentosDivulgacion/MedicinaDoc/{{$rellenar_p->doc_cont}}" target="blank_" class="btn btn-warning">VER ARCHIVO</a>
                            @endif

                            @can('medicina-edit')
                            <a href="{{route('ContenidoMedicina.edit', $rellenar_p->id)}}"
                                class="btn btn-primary btn-sm"">Edit</a>
                            @endcan

                            @can('medicina-delete')
                             <form class="formBorrar" id="formBorrar" action=" {{route('ContenidoMedicina.destroy', $rellenar_p->id)}}" method="post"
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

                 @can('medicina-list')
                <!-- Service Start -->
                <div class="container-xxl py-5">
                    <div class="container">
                        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s"
                            style="max-width: 600px;">
                            <h6 class="section-title bg-white text-center text-primary px-3">Actividades</h6>
                            <h1 class="display-6 mb-4">Seleccione lo que quiere hacer...</h1>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('ContenidoMedicina.create')}}">
                                    <img class="img-fluid rounded mb-4" src="{{asset('assets/img/seguimientos.png')}}"
                                        alt="">
                                    <h4 class="mb-0">Divulgar Informacion</h4>
                                </a>
                            </div>
        
                        </div>
                    </div>
                </div>
                <!-- Service End -->
                @endcan

            </div>
        </div>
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