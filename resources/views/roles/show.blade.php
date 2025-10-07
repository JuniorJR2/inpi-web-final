@extends('layouts.app')
@section('title', 'Mostrar rol')
@section('content')
<div class="row">
    <div class="col">
        <h2> Mostrar Rol</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4" href="{{ route('roles.index') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
<div class="row card">
    <div class="col">
        <div class="form-group">
            <strong>Nombre:</strong>
            <div class="info-pill">{{ $role->name }}</div>
        </div>
    </div>
    <div class="col">
        <div class="form-group">
            <strong>Permisos:</strong>
            <div class="row">
                @if(!empty($rolePermissions))
                @foreach($rolePermissions as $v)
                <div class="col-3">
                    <label class="info-pill" style="width: 100%;">{{ $v->name }}</label>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection