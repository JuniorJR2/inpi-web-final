@extends('layouts.app')
@section('title', 'Crear rol')
@section('content')
<div class="row">
    <div class="col">
        <h2>Crear Nuevo Rol</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4" href="{{ route('roles.index') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if (count($errors) > 0)
<div class="alert alert-danger">
    <strong>Whoops!</strong> Hubo algunos problemas con los datos.<br>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
{!! Form::open(array('route' => 'roles.store','method'=>'POST')) !!}
<div class="row card">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Nombre:</strong>
            {!! Form::text('name', null, array('placeholder' => 'Nombre','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Permisos:</strong>
            <br />
            <div class="row">
                @foreach($permission as $value)
                <div class="col-3">
                    <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                        {{ $value->name }}</label>
                    <br />
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-confirm rounded-pill px-4 py-2"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Crear nuevo rol</button>

    </div>
    <br>
</div>
{!! Form::close() !!}

@endsection