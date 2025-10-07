@extends('layouts.app')

@section('title', 'Defensoria Juridica - Publicaciones')

@section('content')

<div class="row">
    <div class="col">
        <h2>Historial de Publicaciones</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a role="button" class="btn btn-return rounded-pill py-2 px-4" href="/modulos/defensoria/dashboard"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>

<div>
    
</div>

<div class="push-top">
    @if (session()->get('success'))
    <div class="alert alert-success">
        {{ session()->get('success') }}
    </div><br />
    @endif
    <table class="table">
        <thead>
            <tr>
                <th style="display:none;">ID</td>
                <th style="width:15px">Tipo</td>
                <th style="width:15px">Titulo</td>
                <th style="width:15px">Descripción</td>
                <th style="width:25px">Ubicación</td>
                <th style="width:35px">Hora</td>
                <th style="width:35px">Fecha</td>
                <th style="width:35px">Imagen</td>
                <th style="width:35px">Documento</td>
                <th style="width:50px" class="text-center">Acción</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($DivulDef as $divdefMostrar)
            <tr>
                <td style="display:none;">{{ $divdefMostrar->id }}</td>
                <td style="width:15px">{{ $divdefMostrar->tipo_info }}</td>
                <td style="width:15px">{{ $divdefMostrar->titulo_info }}</td>
                <td style="width:15px">{{ $divdefMostrar->descripcion_info }}</td>
                <td style="width:25px">{{ $divdefMostrar->ubicacion_info }}</td>
                <td style="width:35px">{{ $divdefMostrar->hora_info }}</td>
                <td style="width:35px">{{ $divdefMostrar->fecha_info }}</td>
                <td style="width:35px">
                    <img src="Defensoria/DefDivImg/{{ $divdefMostrar->imagen_info }}" width="100" height="100">
                </td>
                <td style="width:35px" style="text-align: center;">
                    <a href="Defensoria/ArchivosDef/{{ $divdefMostrar->archivo_info }}" target="blank_" class="btn btn-show rounded-pill" >Ver archivo</a>
                </td>
                <td style="width:100px" class="text-center">
                    <a href="{{ route('defensoria_divulgacion.edit', $divdefMostrar->id) }}" class="btn btn-edit rounded-pill py-1 px-3">Editar</a>
                    <form class="formBorrar" id="formBorrar" action="{{ route('defensoria_divulgacion.destroy', $divdefMostrar->id) }}" method="post" style="display: inline-block">
                        @csrf
                        @method('DELETE')
                        <br>
                        <button class="btn btn-delete rounded-pill py-1 px-3" type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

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

@endsection