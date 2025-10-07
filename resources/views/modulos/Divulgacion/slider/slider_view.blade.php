@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col">
        <h2>Administración de Slider</h2>
    </div>
    <div class="col" style="text-align: right;">
        @can('slider-list')
        <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('Slider.create')}}"><img src="{{asset('assets/img/add.png')}}" class="icons">Crear slider</a>
        @endcan
        <a href="{{ route('login') }}" class=" btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th style="display:none;">ID</th>
            <th style="width:10%">Modulo</th>
            <th style="width:20%">Titulo</th>
            <th style="width:30%">Descripción</th>
            <th style="width:10%">Imagen</th>
            <th style="width:20%">Documento</th>

            <th style="width:10%" class="text-center">Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($VarDivSld as $sldMostrar)
        <tr>
            <td style="display:none;">{{ $sldMostrar->id }}</td>
            <td>{{ $sldMostrar->modulo_sld }}</td>
            <td>{{ $sldMostrar->titulo_sld  }}</td>
            <td>{{ $sldMostrar->texto_sld }}</td>
            <td>
                <img src="/DivulgacionImg/SliderImg/{{ $sldMostrar->img_sld }}" width="100" height="100">
            </td>
            <td style="text-align: center;">
                <a href="DocumentosDivulgacion/SliderDoc/{{$sldMostrar->doc_sld}}" target="blank_" class="btn btn-show rounded-pill px-2 py-1">Ver archivo</a>
            </td>

            <td class="text-center">
                @can('slider-edit')
                <a href="{{ route('Slider.edit', $sldMostrar->id) }}" class="btn btn-edit rounded-pill px-2 py-1">Editar</a>
                @endcan

                @can('slider-delete')
                <form class="formBorrar" id="formBorrar" action="{{route('Slider.destroy', $sldMostrar->id)}}" method="post" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <br>
                    <button class="btn btn-delete rounded-pill px-2 py-1" type="submit">Borrar</button>
                </form>
                @endcan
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
@endsection