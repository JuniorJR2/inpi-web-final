@extends('layouts.app')

@section('title', 'Defensoria jurídica - Gestionar imagenes')

@section('content')
<div class="row">
    <div class="col">
        <h2>Imagenes del caso</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a href="{{route('defensoria_casos.index')}}" class="btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if (session()->get('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div><br />
            @endif

            <table class="table">
                <thead>
                    <tr class="table-dark">
                        <th style="display:none;">ID</th>
                        <th style="width:80%">Nombre de la Imagen</th>
                        <th style="display:none;">Id del Caso</th>
                        <th style="width:20%">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datallImg as $imgInfo)
                        <tr>
                            <td style="display:none;">{{ $imgInfo->id }}</td>
                            <td align="center">
                                <img src="/Defensoria/DefImgs/{{ $imgInfo->imagen }}" width="200" height="200">
                                <p>{{ $imgInfo->imagen }}</p>
                            </td>
                            <td style="display:none;">{{ $imgInfo->caso_id }}</td>
                            <td style="width:100px" class="text-center">
                                <a href="{{ route('defensoria_gestorImg.edit', $imgInfo->id)}}"
                                    class="btn btn-edit rounded-pill"><img src="{{asset('assets/img/pen.png')}}" class="icons">Cambiar</a>
                                <form class="formBorrar" id="formBorrar"
                                    action="{{ route('defensoria_gestorImg.destroy', $imgInfo->id) }}" method="post"
                                    style="display: inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <br>
                                    <button class="btn btn-delete rounded-pill" type="submit"><img src="{{asset('assets/img/trash.png')}}" class="icons">Borrar</button>
                                </form>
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
