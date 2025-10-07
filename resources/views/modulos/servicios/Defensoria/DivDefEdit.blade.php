@extends('layouts.app')

@section('title', 'Defensoria jurídica - Publicaciones')

@section('content')
<div class="row">
    <div class="col">
        <h2>Editar publicación</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a href="/modulos/defensoria/dashboard" class="btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="post" action="{{ route('defensoria_divulgacion.update', $DivulDef->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Datos de la publicación
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="tipo_info" class="form-label">Tipo de informacion</label>
                        <select class="form-select" aria-label="Default select example" name="tipo_info">
                            <option selected>{{ $DivulDef->tipo_info }}</option>
                            <option value="Convocatoria">Convocatoria</option>
                            <option value="Evento">Evento</option>
                            <option value="Noticia">Noticias</option>
                            <option value="Recordatorio">Recordatorio</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="titulo_info">Titulo de la publicación</label>
                        <input type="text" class="form-control" name="titulo_info" value="{{ $DivulDef->titulo_info }}" />
                    </div>
                    <div class="form-group">
                        <label for="descripcion_info">Descripción de la publicación</label>
                        <input type="text" class="form-control" name="descripcion_info" value="{{ $DivulDef->descripcion_info }}" />
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card push-top">
                <div class="card-header">
                    Ubicación y fecha
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="ubicacion_info">Ubicación de encuentro</label>
                        <input type="text" class="form-control" name="ubicacion_info" value="{{ $DivulDef->ubicacion_info }}" />
                    </div>
                    <div class="form-group">
                        <label for="hora_info" class="form-label">Hora de encuentro: </label>
                        <input class="form-control" type="time" name="hora_info" value="{{ $DivulDef->hora_info }}">
                    </div>
                    <div class="form-group">
                        <label for="fecha_info" class="form-label">Fecha de encuentro: </label>
                        <input class="form-control" type="text" name="fecha_info" value="{{ $DivulDef->fecha_info }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="card">
        <div class="card-header">
            Archivos adjuntos
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <div class='flex items-center justify-center w-full'>
                            <label class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                                <div class='flex flex-col items-center justify-center pt-7'>
                                    <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>
                                        Seleccione la imagen</p>
                                    <img class="img-placeholder" src="/Defensoria/DefDivImg/{{ $DivulDef->imagen_info }}" id="imgAsSave" style="max-height:300px;">
                                </div>
                                <input type="file" class="form-control" name="imagen_info" id="imagen_info" accept="image/*" style="display:none;" />
                            </label>
                        </div>
                    </div>
                    @error('imagen_info')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="archivo_info" class="form-label">Subir archivo *(pdf, docx)</label>
                        <input class="form-control" type="file" accept="application/pdf" name="archivo_info" id="archivo_info">
                    </div>
                    @error('archivo_info')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
            </div>


            <br>
            <div class="row">
                <div class="col" style="text-align: center;">
                    <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script>
    $(document).ready(function(e) {
        $('#imagen_info').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#imgAsSave').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>
@endsection