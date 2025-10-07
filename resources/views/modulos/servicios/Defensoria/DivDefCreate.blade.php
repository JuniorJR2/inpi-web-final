@extends('layouts.app')

@section('title', 'Defensoria jurídica - Publicaciones')

@section('content')
<div class="row">
    <div class="col">
        <h2>Crear nueva publicación</h2>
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
</div><br />
@endif
<form method="post" action="{{ route('defensoria_divulgacion.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Datos de la publicación
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="tipo_info" class="form-label">Tipo de informacioó</label>
                        <select class="form-select" aria-label="Default select example" name="tipo_info">
                            <option selected>Seleccione una opción</option>
                            <option value="Convocatoria">Convocatoria</option>
                            <option value="Evento">Evento</option>
                            <option value="Noticia">Noticias</option>
                            <option value="Recordatorio">Recordatorio</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="titulo_info">Titulo de la publicación</label>
                        <input type="text" class="form-control" name="titulo_info" placeholder="Ingrese el titulo" />
                    </div>
                    <div class="form-group">
                        <label for="descripcion_info">Descripción de la publicación</label>
                        <input type="text" class="form-control" name="descripcion_info" placeholder="Ingrese la descripción" />
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Ubicacion y fecha
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="ubicacion_info">Ubicación de encuentro</label>
                        <input type="text" class="form-control" name="ubicacion_info" placeholder="Ingrese la ubicación del evento" />
                    </div>
                    <div class="form-group">
                        <label for="hora_info" class="form-label">Hora de encuentro: </label>
                        <input class="form-control" type="time" name="hora_info">
                    </div>
                    <div class="form-group">
                        <label for="fecha_info" class="form-label">Fecha de encuentro: </label>
                        <input class="form-control" type="text" name="fecha_info" placeholder="Ej:. Lunes 04 de Enero del 2022">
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
                <div class="col" style="text-align: center;">
                    <div class="form-group">
                        <label>
                            <div class="col">
                                <div class="row">
                                <label class="mb-1">Subir Imagen</label>

                                </div>
                                <div class="row">
                                <img class="img-placeholder" id="imgAsSave" style="max-height:300px;" src="{{asset('assets/img/img-placeholder.png')}}">

                                </div>
                            </div>
                            <input type="file" class="form-control" name="imagen_info" id="imagen_info" accept="image/*" style="display:none;" />
                        </label>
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


        </div>

    </div>
    <br>
    <div class="row" style="text-align: center;">
        <div class="col">
            <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Crear nueva publicación</button>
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