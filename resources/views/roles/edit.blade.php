@extends('layouts.app')
@section('title', 'Editar rol')
@section('content')
<div class="row">
    <div class="col">
        <h2>Editar Rol</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4" href="{{ route('roles.index') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if (count($errors) > 0)
<div class="alert alert-danger">
    <strong>Whoops!</strong> Hubo algunos problemas con los datos.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
{!! Form::model($role, ['class' => 'formActualizar', 'method' => 'PATCH','route' => ['roles.update', $role->id]]) !!}
<div class="row card">
    <div class="col">
        <div class="form-group">
            <strong>Nombre:</strong>
            {!! Form::text('name', null, array('placeholder' => 'Nombre','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col">
        <div class="form-group">
            <strong>Permisos:</strong>
            <br />
            <div class="row">

                @foreach($permission as $value)
                <div class="col-3">
                    <label>{{ Form::checkbox('permission[]', $value->id, in_array($value->id, $rolePermissions) ? true : false, array('class' => 'name')) }}
                        {{ $value->name }}</label>
                </div>
                <br />
                @endforeach

            </div>

        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-confirm rounded-pill py-2 px-4"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
    </div>
    <br>
</div>
{!! Form::close() !!}

<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.formActualizar')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault()
                event.stopPropagation()

                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Esta acción puede restringir al rol de ciertas acciones en el sitio web",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'No, cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, confirmar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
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