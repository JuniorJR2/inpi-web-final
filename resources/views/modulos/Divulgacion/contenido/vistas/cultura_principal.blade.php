@extends('layouts.app')

@section('content')
<style>
    .push-top {
        margin-top: 50px;
    }
</style>
<br><br>

<div class="row">
    <div class="col">
        <h2>Publicaciones - Manifestaciones Culturales</h2>
    </div>
    <div class="col" style="text-align: right;">
        @can('culturales-list')
        <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('ContenidoCultura.create')}}"><img
                src="{{asset('assets/img/add.png')}}" class="icons">Divulgar información</a>
        @endcan
        <a href="{{ route('login') }}"" class=" btn btn-return rounded-pill py-2 px-4"><img
                src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
<div class="container-lg">
    <div class="push-top">
        @if (session()->get('success'))
        <div class="alert alert-success">
            {{ session()->get('success') }}
        </div><br />
        @endif
        <table class="table" style="font-size: 60%; word-break: keep-all;">
            <thead>
                <tr class="">
                    <th style="display:none;">ID</th>
                    <th style="width:8%;">Modulo</th>
                    <th style="width:8%;">Tipo</th>
                    <th style="width:10%;">Titulo</th>
                    <th style="width:10%;">Descripción</th>
                    <th style="width:8%;">Imagen Principal</th>
                    <th style="width:8%">Documento</th>
                    <th style="width:8%">Fecha</th>
                    <th style="width:8%">Hora</th>
                    <th style="width:8%">Fecha Inicio</th>
                    <th style="width:8%">Hora Terminación</th>
                    <th style="width:8%">Imagenes de Proyecto </th>
                    <th class="text-center" style="width: 8%;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($VarDivCult as $divcultMostrar)
                @if($divcultMostrar->modulo_cont == 'Manifestaciones Culturales')
                <tr>
                    <td style="display:none;">{{ $divcultMostrar->id }}</td>
                    <td style="width:15px">{{ $divcultMostrar->modulo_cont }}</td>
                    <td style="width:15px">{{ $divcultMostrar->tipo_cont  }}</td>
                    <td style="width:15px">{{ $divcultMostrar->titulo_cont  }}</td>
                    <td style="width:15px">{{ $divcultMostrar->descripcion_cont }}</td>
                    <td style="width:35px">
                        <img src="/DivulgacionImg/CulturaImg/{{ $divcultMostrar->img_cont }}" width="100" height="100">
                    </td>
                    <td style="width:35px">
                    <a href="DocumentosDivulgacion/CulturaDoc/{{$divcultMostrar->doc_cont}}" target="blank_" class="btn btn-show rounded-pill py-1 px-2">Archivo</a>
                    </td>
                    @if($divcultMostrar->tipo_cont != "Proyecto")
                    <td style="width:35px">{{ $divcultMostrar->fecha_cont }}</td>
                    <td style="width:35px">{{ $divcultMostrar->hora_cont }}</td>
                    <td style="width:35px" align="center">---</td>
                    <td style="width:35px" align="center">---</td>
                    <td style="width:35px" align="center">---</td>
                    @else
                    <td style="width:35px" align="center">---</td>
                    <td style="width:35px" align="center">---</td>
                    <td style="width:35px">{{ $divcultMostrar->fecha_inicio }}</td>
                    <td style="width:35px">{{ $divcultMostrar->fecha_fin }}</td>
                    <td style="width:35px" align="center">
                    <a method="post" href="{{ route('ContenidoCultura.show', $divcultMostrar->id) }}" class="btn btn-show rounded-pill px-2 py-1">Ver Imagenes</a>
                    </td>
                    @endif
                    <td class="text-center">
                        @can('culturales-edit')
                        <a href="{{ route('ContenidoCultura.edit', $divcultMostrar->id) }}"
                            class="btn btn-edit rounded-pill py-1 px-2">Editar</a>
                        @endcan

                        @can('culturales-delete')
                        <form class="formBorrar" id="formBorrar"
                            action="{{route('ContenidoCultura.destroy', $divcultMostrar->id)}}" method="post"
                            style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <br>
                            <button class="btn btn-delete rounded-pill py-1 px-2" type="submit">Borrar</button>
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