@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col">
        <h2>Servicio de Medicina Tradicional</h2>
    </div>
    <div class="col" style="text-align: right;">
    @can('medicina-list')
        <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('ContenidoMedicina.create')}}"><img src="{{asset('assets/img/add.png')}}" class="icons">Divulgar información</a>
        @endcan
        <a href="{{ url()->previous() }}" class=" btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if (session()->get('success'))
<div class="alert alert-success">
    {{ session()->get('success') }}
</div>
@endif

<div class="container-lg">

    <div class="push-top">

        <table class="table">
            <thead>
                <tr>
                    <th style="display:none;">ID</th>
                    <th style="width:10%">Modulo</th>
                    <th style="width:10%">Tipo</th>
                    <th style="width:10%">Titulo</th>
                    <th style="width:20%">Descripción</th>
                    <th style="width:10%">Imagen</th>
                    <th style="width:10%">Documento</th>
                    <th style="width:10%">Fecha</th>
                    <th style="width:10%">Hora</th>

                    <th style="width:10%" class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($VarDivMed as $divmedMostrar)
                @if($divmedMostrar->modulo_cont == 'Medicina Tradicional')
                <tr>
                    <td style="display:none;">{{ $divmedMostrar->id }}</td>
                    <td >{{ $divmedMostrar->modulo_cont }}</td>
                    <td >{{ $divmedMostrar->tipo_cont  }}</td>
                    <td >{{ $divmedMostrar->titulo_cont  }}</td>
                    <td >{{ $divmedMostrar->descripcion_cont }}</td>
                    <td >
                        <img src="/DivulgacionImg/MedicinaImg/{{ $divmedMostrar->img_cont }}" width="100" height="100">
                    </td>
                    <td>
                        <a href="DocumentosDivulgacion/MedicinaDoc/{{$divmedMostrar->doc_cont}}" target="blank_" class="btn btn-show rounded-pill pxx-2 py-1">Ver archivo</a>
                    </td>
                    <td>{{ $divmedMostrar->fecha_cont }}</td>
                    <td>{{ $divmedMostrar->hora_cont }}</td>

                    <td  class="text-center">
                        @can('medicina-edit')
                        <a href="{{ route('ContenidoMedicina.edit', $divmedMostrar->id) }}" class="btn btn-edit rounded-pill px-2 py-1">Editar</a>
                        @endcan

                        @can('medicina-delete')
                        <form class="formBorrar" id="formBorrar" action="{{route('ContenidoMedicina.destroy', $divmedMostrar->id)}}" method="post" style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <br>
                            <button class="btn btn-delete rounded-pill px-2 py-1" type="submit">Borrar</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endif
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
</div>

@endsection