@extends('layouts.app')

@section('content')
<!-- Formulario para Divulgaciom editar-->
<div class="row">
    <div class="col">
        <h2>Servicio de Medicina Tradicional</h2>
    </div>
    <div class="col" style="text-align: right;">
        @can('medicina-list')
        <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('ContenidoMedicina.create')}}"><img src="{{asset('assets/img/add.png')}}" class="icons">Divulgar información</a>
        @endcan
        <a href="{{ url()->previous() }}" class=" btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<form action="{{ route('ContenidoMedicina.update',$VarDivMed->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row card">
        <div class="card-header">Ingrese los datos a publicar</div>
        <div class="col-12">

            <div class="mb-3">
                <label for="modulo_cont" class="form-label">Modulo</label>
                <select class="form-select" aria-label="Default select example" name="modulo_cont">
                    <option selected>{{ $VarDivMed->modulo_cont }}</option>
                    <option value="Derechos de la Mujer">Derechos de la Mujer</option>
                    <option value="Fomento Economico">Fomento Economico</option>
                    <option value="Proyectos Culturales">Proyectos Culturales</option>
                    <option value="Medicina Tradicional">Medicina Tradicional</option>
                    <option value="Defensoria Juridica">Defensoria Juridica</option>
                    <option value="PROBIPI">PROBIPI</option>
                </select>
            </div>
            <div class="row g-2">
                <div class="col-sm-6">
                    <label for="tipo_cont" class="form-label">Tipo de informacion</label>
                    <select class="form-select" aria-label="Default select example" name="tipo_cont">
                        <option selected>{{ $VarDivMed->tipo_cont }}</option>
                        <option value="Convocatoria">Convocatoria</option>
                        <option value="Evento">Evento</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Noticias">Nota</option>
                    </select>
                </div>
                <div class="col-sm">
                    <label for="titulo_cont" class="form-label">Titulo</label>
                    <input value="{{ $VarDivMed->titulo_cont }}" type="title" class="form-control" name="titulo_cont" placeholder="Inserte titulo">
                </div>
            </div>
            <div class="mb-3">
                <label for="descripcion_cont" class="form-label">Descripción</label>
                <textarea class="form-control" name="descripcion_cont" rows="3" placeholder="Inserte descripcion de la informacion">{{ $VarDivMed->descripcion_cont }}</textarea>
            </div>
            <div class="row g-2">
                <!--documento-->
                <div class="col-sm-6">
                    <label for="doc_cont" class="form-label">Subir archivo *(pdf)</label>
                    <input value="{{$VarDivMed->doc_cont}}" class="form-control" type="file" accept="application/pdf" name="doc_cont" id="doc_cont">{{ $VarDivMed->doc_cont }}</input>
                    @error('doc_cont')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
                <!---fin documento -->

                <!---video-->
                <div class="col-sm">
                    <label for="vid_cont" class="form-label">Subir video</label>
                    <input class="form-control" type="file" name="vid_cont" id="vid_scont" accept="video/*">
                </div>
                <!---fin video-->
            </div>
            <br>
            <div class="row g-2">
                <!---IMAGENES SI ACCEPTA-->

                <div class="form-group col-sm-6">
                    <label class="uppercase md:text-sm text-xs text-gray-500 font-semibold mb-1">Subir
                        Imagen</label>
                    <div class='flex items-center justify-center w-full'>
                        <label class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                            <div class='flex flex-col items-center justify-center pt-7'>
                                <a>
                                    <img id="imgSaveMed" style="max-height:250px;" src="/DivulgacionImg/MedicinaImg/{{$VarDivMed->img_cont}}">
                                </a>
                                <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider text-muted'>
                                    Seleccione la imagen</p>
                            </div>

                            <input type="file" class="form-control" name="img_cont" id="img_cont" accept="image/*" style="display:none;" />
                        </label>
                    </div>
                </div>
                @error('img_cont')
                <div class="alert alert-danger"><small>{{ $message }}</small></div>
                @enderror
                <!--FIN IMAGEN-->
                <!--Fecha y hora-->
                <div class="col-sm">
                    <div class="">
                        <label for="hora_cont" class="form-label">Hora: </label>
                        <input value="{{$VarDivMed->hora_cont}}" class="form-control" type="time" name="hora_cont">
                    </div>
                    <div class="">
                        <label for="fecha_cont" class="form-label">Fecha: </label>
                        <input value="{{$VarDivMed->fecha_cont}}" class="form-control" type="date" name="fecha_cont" value="2022-07-22" min="2022-01-01">
                    </div>
                </div>
                <!--FIN Fecha y hora-->
            </div>
            <br>
            <!--Botones-->
            <div align="center" class="mb-3">
                <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Guardar</button>

            </div>
        </div>
    </div>
</form>

</div>

<!--SSScrippt dee imagen-->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script>
    $(document).ready(function(e) {
        $('#img_cont').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#imgSaveMed').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>

@endsection