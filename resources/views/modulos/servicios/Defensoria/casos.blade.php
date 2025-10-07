@extends('layouts.app')

@section('title', 'Defensoria jurídica - Casos')

@section('content')
<div class="row">
    <div class="col">
        <h2>Historial de Casos</h2>
    </div>

    <!--<div class="row">
        <div class="col">
            <div class="search">
                <input type="search" name="search" id="search"
                    placeholder="Busca algun usuario a traves de su nombre o correo" class="form-control">
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>-->

    <div class="col" style="text-align: right;">
        @if (@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
        <a role="button" class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('defensoria_seguimiento.create') }}"> <img src="{{asset('assets/img/add.png')}}" class="icons">Agregar caso</a>
        @endif
        <a role="button" class="btn btn-return rounded-pill py-2 px-4" href="/modulos/defensoria/dashboard"> <img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
<br>
@if (session()->get('success'))
<div class="alert alert-success">
    {{ session()->get('success') }}
</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th style="display:none;">ID</th>
            <th style="width:10%;">Nombre</th>
            <th style="width:10%;">Apellido Paterno</th>
            <th style="width:10%;">Apellido Materno</th>
            <th style="width:10%;">Teléfono</th>
            <th style="width:10%;">Correo</th>
            <th style="width:10%;">Dirección</th>
            <th style="width:10%;">Descripción</th>
            <th style="width:10%;">Estatus</th>
            <th style="width:10%;">Archivos</th>
                @can('defensoria-edit')
            <th style="width: 10%;">Acción</th>
                @endcan
        </tr>
    </thead>
    <tbody>
        @foreach ($datall as $def_seguimientos)
        <tr style="word-break: break-word;">
            <td style="display:none;">{{ $def_seguimientos->id }}</td>
            <td>{{ $def_seguimientos->nombreClien }}</td>
            <td>{{ $def_seguimientos->apellidoP_Clien }}</td>
            <td>{{ $def_seguimientos->apellidoM_Clien }}</td>
            <td>{{ $def_seguimientos->telefono_Clien }}</td>
            <td >{{ $def_seguimientos->correo_Clien }}</td>
            <td>{{ $def_seguimientos->direccion_Clien }}</td>
            <td>{{ $def_seguimientos->descripcion }}</td>
            <td>{{ $def_seguimientos->estatus }}</td>
            <td style="text-align: center;"><a method="post" href="{{ route('defensoria_casos.show', $def_seguimientos->id) }}" class="btn btn-show rounded-pill py-1 px-3" style="font-size: 65%;">Imagenes</a><br><br>
            <a href="Defensoria/ArchivosCaso/{{ $def_seguimientos->archivo_caso }}" target="blank_" class="btn btn-show rounded-pill py-1 px-3" style="font-size: 80%;">Archivo</a>
            </td>
            @can('defensoria-list')
            <td class="text-center">
                @can('defensoria-edit')
                <a href="{{ route('defensoria_seguimiento.edit', $def_seguimientos->id) }}" class="btn btn-edit rounded-pill py-1 px-3" style="font-size: 100%;">Editar</a>
                @endcan
                @can('defensoria-delete')
                <form class="formBorrar" id="formBorrar" action="{{ route('defensoria_seguimiento.destroy', $def_seguimientos->id) }}" method="post" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <br>
                    <button class="btn btn-delete rounded-pill py-1 px-3" type="submit" style="font-size: 100%;">Borrar</button>
                </form>
                @endcan
            </td>
            @endcan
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