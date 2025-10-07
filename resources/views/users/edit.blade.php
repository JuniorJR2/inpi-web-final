@extends('layouts.app')
@section('title', 'Editar usuarios')
@section('content')
<div class="row">
    <div class="col">
        <h2>Editar información del usuario</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4" href="{{ route('users.index') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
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
{!! Form::model($user, ['class' => 'formActualizar', 'method' => 'PATCH','route' => ['users.update', $user->id]]) !!}
<div class="row card">
    <div class="card-header">Datos personales</div>
    <div class="row">
        <div class="col">
            <div class="form-group">
                <strong>Nombre:</strong>
                {!! Form::text('name', null, array('placeholder' => 'Nombre','class' => 'form-control')) !!}
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <strong>Apellido paterno:</strong>
                {!! Form::text('apellido_p', null, array('placeholder' => 'Apellido paterno','class' => 'form-control')) !!}
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <strong>Apellido materno:</strong>
                {!! Form::text('apellido_m', null, array('placeholder' => 'Apellido materno','class' => 'form-control')) !!}
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="form-group">
                <strong>Curp:</strong>
                {!! Form::text('curp', null, array('placeholder' => 'Curp','class' => 'form-control')) !!}
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <strong>RFC:</strong>
                {!! Form::text('rfc', null, array('placeholder' => 'RFC','class' => 'form-control')) !!}
            </div>
        </div>
    </div>
    <br>
</div>
<br>
<div class="row">
    <div class="col">
        <div class="row card">
            <div class="card-header">Datos de la cuenta</div>
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <strong>Contraseña:</strong>
                        {!! Form::password('password', array('placeholder' => 'Contraseña','class' => 'form-control')) !!}
                    </div>
                    <div class="form-group">
                        <strong>Confirmar contraseña:</strong>
                        {!! Form::password('confirm-password', array('placeholder' => 'Confirmar contraseña','class' => 'form-control')) !!}
                    </div>
                    <div class="form-group">
                        <strong>Cargo:</strong>
                        {!! Form::text('cargo', null, array('placeholder' => 'Cargo','class' => 'form-control')) !!}
                    </div>
                    <div class="form-group">
                        <strong>Rol:</strong>
                        <div>
                            {!! Form::select('roles[]', $roles,$userRole, array('class' => 'form-box','')) !!}
                        </div>
                    </div>
                    <br>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="row card" style="height: 100%;">
            <div class="card-header">Datos de la cuenta</div>
            <div class="col">
                <div class="col">
                    <div class="form-group">
                        <strong>Correo electrónico:</strong>
                        {!! Form::text('email', null, array('placeholder' => 'Correo electrónico','class' => 'form-control')) !!}
                    </div>
                    <div class="form-group">
                        <strong>Número de teléfono:</strong>
                        {!! Form::text('numero_t', null, array('placeholder' => 'Numero de telefono','class' => 'form-control')) !!}
                    </div>
                    <div class="form-group">
                        <strong>Dirección:</strong>
                        {!! Form::text('direccion', null, array('placeholder' => 'Direccion','class' => 'form-control')) !!}
                    </div>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>

<br>
<br>
<div class="text-center">
    <button type="submit" class=" btn btn-confirm rounded-pill py-2 px-4"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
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
                    text: "Esta acción puede causar problemas al usuario",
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