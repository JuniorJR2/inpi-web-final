@extends('layouts.app')
@section('title', 'Registro')
@section('content')

<div class="row">
    <div class="col">
        <h2>Registro de nuevo Usuario</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a role="button" class="btn btn-return rounded-pill py-2 px-4" href="{{ url('/home') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>

<form method="POST" action="{{ route('register') }}">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">Datos Personales</div>

                <div class="card-body">
                    @csrf
                    <div class="col">
                        <label for="name">{{ __('Nombre') }}</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="apellido_p">{{ __('Apellido paterno') }}</label>
                        <input id="apellido_p" type="text" class="form-control @error('apellido_p') is-invalid @enderror" name="apellido_p" value="{{ old('apellido_p') }}" required autocomplete="apellido_p">
                        @error('apellido_p')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="apellido_m">{{ __('Apellido materno') }}</label>
                        <input id="apellido_m" type="text" class="form-control @error('apellido_m') is-invalid @enderror" name="apellido_m" value="{{ old('apellido_m') }}" required autocomplete="apellido_m">
                        @error('apellido_m')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="curp">{{ __('Curp') }}</label>
                        <input id="curp" type="text" class="form-control @error('curp') is-invalid @enderror" name="curp" value="{{ old('curp') }}" required autocomplete="curp" autofocus>
                        @error('curp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card">
                <div class="card-header">Datos del usuario</div>
                <div class="card-body">

                    <div class="col">
                        <label for="email">{{ __('Dirección de correo electrónico') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="password">{{ __('Contraseña') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="password-confirm">{{ __('Confirmar contraseña') }}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <div class="col">
                        <label for="numero_t">{{ __('Numero de telefono') }}</label>
                        <input id="numero_t" type="text" class="form-control @error('numero_t') is-invalid @enderror" name="numero_t" value="{{ old('numero_t') }}" required autocomplete="numero_t">
                        @error('numero_t')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <div class="row" style="text-align: center;">
        <div class="col">
            <button type="submit" class="btn btn-confirm rounded-pill py-2 px-4"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar registro</button>
        </div>
    </div>

</form>

@endsection