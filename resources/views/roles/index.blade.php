@extends('layouts.app')
@section('title', 'Roles')
@section('content')
<div class="row">
    <div class="col">
        <h2>Administración De Roles</h2>
    </div>
    <div class="col" style="text-align: right;">
        @can('role-create')
        <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('roles.create') }}"><img src="{{asset('assets/img/add.png')}}" class="icons"> Crear nuevo rol</a>
        @endcan
        <a class="btn btn-return rounded-pill py-2 px-4 " href="{{ route('login') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div> 
@if ($message = Session::get('bien'))
<div class="alert alert-success">
    <p>{{($message)}}</p>
</div>
@endif
<table class="table">
    <tr class="table-head">
        <th style="width: 5%;">No</th>
        <th>Nombre</th>
        <th width="40%">Acción</th>
    </tr>

    @foreach ($roles as $key => $role)
    <tr class="table-body">
        <td>{{ ++$i }}</td>
        <td>{{ $role->name }}</td>
        <td style="text-align: center;">
            <a class="btn btn-show  rounded-pill py-2 px-4" href="{{ route('roles.show',$role->id) }}"><img src="{{asset('assets/img/show.png')}}" class="icons">Mostrar</a>
            @can('role-edit')

            <a class="btn btn-edit rounded-pill py-2 px-4" href="{{ route('roles.edit',$role->id) }}"><img src="{{asset('assets/img/pen.png')}}" class="icons">Editar</a>
            @endcan

            @can('role-delete')
            {!! Form::open(['method' => 'DELETE','route' => ['roles.destroy', $role->id], 'style'=>'display:inline', 'class'=>'formBorrar']) !!}
            {!! Form::submit('Borrar', ['class' => 'btn btn-delete rounded-pill py-2 px-4']) !!}
            {!! Form::close() !!}
            @endcan
        </td>
    </tr>

    @endforeach
</table>
{!! $roles->render() !!}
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
                    title: '¿Estas seguro?',
                    text: "Esta acción no se puede deshacer",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'No, cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, borrar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                        Swal.fire(
                            'Eliminado!',
                            'El usuario ha sido eliminado.',
                            'success'
                        )
                    }
                })

            }, false)
        })
})()
</script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection