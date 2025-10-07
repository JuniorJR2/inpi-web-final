@extends('layouts.app')
@section('title', 'Mostrar usuario')
@section('content')
<div class="row">
    <div class="col">
        <h2>Información del usuario</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4 " href="{{ route('users.index') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
<div class="row">
    <div class="col-6">
        <div class="card " style="height: 100%;">
            <div class="card-header">Información personal</div>
            <div class="card-body ">
                <div class="row">
                    <div class="col">
                        <h5>Imagen de perfil:</h5>
                        <img class="profile-image" src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}">
                    </div>
                    <div class="col">
                        <strong>Nombre: </strong><br>
                        <div class="info-pill">{{ $user->name }}</div>
                        <strong>Apellido paterno: </strong><br>
                        <div class="info-pill">{{ $user->apellido_p }}</div>
                        <strong>Apellido materno: </strong><br>
                        <div class="info-pill">{{ $user->apellido_m }}</div>
                        <strong>Curp: </strong><br>
                        <div class="info-pill">{{ $user->curp }}</div>
                        <strong>RFC:</strong><br>
                        <div class="info-pill">{{ $user->rfc }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="col">
            <div class="card">
                <div class="card-header">Contacto</div>
                <div class="card-body ">
                    <strong>Correo electrónico:</strong><br>
                    <div class="info-pill">{{ $user->email }}</div>
                    <strong>Número de teléfono:</strong><br>
                    <div class="info-pill">{{ $user->numero_t }}</div>
                    <strong>Dirección:</strong><br>
                    <div class="info-pill">{{ $user->direccion }}</div>
                </div>
            </div>
        </div>
        <br>

        <div class="col">
            <div class="card ">
                <div class="card-header">Cargo de trabajo</div>
                <div class="card-body ">
                    <strong>Cargo: <br></strong>
                    <div class="info-pill">{{ $user->cargo }}</div>
                    <strong>Rol: <br></strong>
                    @if(!empty($user->getRoleNames()))
                    @foreach($user->getRoleNames() as $v)
                    <span class="badge rounded-pill bg-dark">{{ $v }}</span>
                    @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>



@endsection