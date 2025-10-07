@extends('layouts.app')

@section('content')
<!-- Formulario para Divulgaciom editar-->
<div class="row">
    <div class="col">
        <h2>Manifestaciones culturales - Editar</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a class="btn btn-return rounded-pill py-2 px-4" href="{{ url('ContenidoCultura') }}"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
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

<form action="{{ route('ContenidoCultura.update',$VarDivCult->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row card">
        <div class="card-header">Ingrese los datos a publicar</div>
        <div class="col-12">

            <div class="mb-3">
                <label for="modulo_cont" class="form-label">Modulo</label>
                <select class="form-select" aria-label="Default select example" name="modulo_cont">
                    <option selected>{{ $VarDivCult->modulo_cont }}</option>
                    <option value="Manifestaciones Culturales">Manifestaciones Culturales</option>

                </select>
            </div>
            <div class="row g-2">
                <div class="col-sm-6">
                    <label for="tipo_cont" class="form-label">Tipo de informacion</label>
                    <select id="tiposelect" class="form-select" aria-label="Default select example" name="tipo_cont">
                        @if($VarDivCult->tipo_cont == "Convocatoria")
                        <option selected value="Convocatoria">Convocatoria</option>
                        <option value="Evento">Evento</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Notas">Notas</option>
                        <option value="Proyecto">Proyecto</option>
                        @elseif($VarDivCult->tipo_cont == "Evento")
                        <option selected value="Evento">Evento</option>
                        <option value="Convocatoria">Convocatoria</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Notas">Notas</option>
                        <option value="Proyecto">Proyecto</option>
                        @elseif($VarDivCult->tipo_cont == "Noticias")
                        <option selected value="Noticias">Noticias</option>
                        <option value="Convocatoria">Convocatoria</option>
                        <option value="Evento">Evento</option>
                        <option value="Notas">Notas</option>
                        <option value="Proyecto">Proyecto</option>
                        @elseif($VarDivCult->tipo_cont == "Notas")
                        <option selected value="Notas">Notas</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Convocatoria">Convocatoria</option>
                        <option value="Evento">Evento</option>
                        <option value="Proyecto">Proyecto</option>
                        @else
                        <option selected value="Proyecto">Proyecto</option>
                        <option value="Convocatoria">Convocatoria</option>
                        <option value="Evento">Evento</option>
                        <option value="Noticias">Noticias</option>
                        <option value="Notas">Notas</option>
                        @endif
                    </select>
                </div>
                <div class="col-sm">
                    <label for="titulo_cont" class="form-label">Titulo</label>
                    <input value="{{ $VarDivCult->titulo_cont }}" type="title" class="form-control" name="titulo_cont" placeholder="Inserte titulo">
                </div>
            </div>
            <div class="mb-3">
                <label for="descripcion_cont" class="form-label">Descripción</label>
                <textarea class="form-control" name="descripcion_cont" rows="3" placeholder="Inserte descripcion de la informacion">{{ $VarDivCult->descripcion_cont }}</textarea>
            </div>
            <div class="row g-2">
                <!--documento-->
                <div class="col-sm-6">
                    <label for="doc_cont" class="form-label">Subir archivo *(pdf)</label>
                    <input value="{{$VarDivCult->doc_cont}}" class="form-control" type="file" accept="application/pdf" name="doc_cont" id="doc_cont">{{ $VarDivCult->doc_cont }}</input>
                    @error('doc_cont')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
                <!---fin documento -->

                <!---muchas imagenes-->
                <div class="col-sm">
                    <label for="imagen" class="form-label">Subir Imagenes *</label>
                    <input id="bigImg" class="form-control" type="file" name="imagen[]" placeholder="Elegir imagenes" accept="image/*" multiple disabled>
                </div>
                @error('imagen')
                <div class="alert alert-danger"><small>{{ $message }}</small></div>
                @enderror
                <br>
                <!---fin muchasimagenes-->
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
                                    <img id="imgSaveCult" style="max-height:250px;" src="/DivulgacionImg/CulturaImg/{{$VarDivCult->img_cont}}">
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
                        <input id="hora" value="{{$VarDivCult->hora_cont}}" class="form-control" type="time" name="hora_cont" disabled>
                    </div>
                    <div class="">
                        <label for="fecha_cont" class="form-label">Fecha: </label>
                        <input id="fecha" value="{{$VarDivCult->fecha_cont}}" class="form-control" type="date" name="fecha_cont" min="2022-01-01" disabled>
                    </div>
                </div>
                <!--FIN Fecha y hora-->
            </div>

            <!--fecha inicio-fin -->
            <div class="row g-2">
                <div class="col-sm-6">
                    <label for="fecha_inicio" class="form-label">Fecha de Inicio: </label>
                    <input id="fechaInicio" value="{{$VarDivCult->fecha_inicio}}" class="form-control" type="date" name="fecha_inicio" min="2022-01-01" disabled>
                </div>
                <div class="col-sm">
                    <label for="fecha_fin" class="form-label">Fecha de Terminación: </label>
                    <input id="fechaFin" value="{{$VarDivCult->fecha_fin}}" class="form-control" type="date" name="fecha_fin" min="2022-01-01" disabled>
                </div>
            </div>
            <!--FIN fecha inicio-fin -->

            <br>
            <!--Botones-->
            <div class="row">
                <div  class="col" style="text-align: center;">
                <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Guardar cambios</button>
            </div>
            </div>
            <br>
        </div>
    </div>
    </div>
</form>



<!--SSScrippt dee imagen-->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<!--desctivar campos segun la seleccion-->
<script>
    $(function() {
        var combo = document.getElementById("tiposelect").value;
        //var selected = combo.options[combo.selectedIndex].text;
        if (combo == "Proyecto") {
            var Vhora = document.getElementById("hora");
            var Vfecha = document.getElementById("fecha");
            Vhora.value = "--:-- -.-";
            Vfecha.value = "--/--/----";
            $("#hora").prop("disabled", true);
            $("#fecha").prop("disabled", true);
            $("#fechaInicio").prop("disabled", false);
            $("#fechaFin").prop("disabled", false);
            $("#bigImg").prop("disabled", false);
        } else {
            var Vinicio = document.getElementById("fechaInicio");
            var Vfin = document.getElementById("fechaFin");
            Vinicio.value = "--/--/----";
            Vfin.value = "--/--/----";
            $("#hora").prop("disabled", false);
            $("#fecha").prop("disabled", false);
            $("#fechaInicio").prop("disabled", true);
            $("#fechaFin").prop("disabled", true);
            $("#bigImg").prop("disabled", true);
            var Vimg = document.getElementById("bigImg");
            Vimg.value = "";
        };

        $("#tiposelect").change(function() {
            if ($(this).val() == "Proyecto") {
                var Vhora = document.getElementById("hora");
                var Vfecha = document.getElementById("fecha");
                Vhora.value = "--:-- -.-";
                Vfecha.value = "--/--/----";
                $("#hora").prop("disabled", true);
                $("#fecha").prop("disabled", true);
                $("#fechaInicio").prop("disabled", false);
                $("#fechaFin").prop("disabled", false);
                $("#bigImg").prop("disabled", false);
            } else {
                var Vinicio = document.getElementById("fechaInicio");
                var Vfin = document.getElementById("fechaFin");
                var Vimg = document.getElementById("bigImg");
                $("#hora").prop("disabled", false);
                $("#fecha").prop("disabled", false);
                Vinicio.value = "--/--/----";
                Vfin.value = "--/--/----";
                $("#fechaInicio").prop("disabled", true);
                $("#fechaFin").prop("disabled", true);
                $("#bigImg").prop("disabled", true);
                Vimg.value = "";

            }
        });
    });
</script>
<!--Fin desactivar campos-->

<script>
    $(document).ready(function(e) {
        $('#img_cont').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#imgSaveCult').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>

@endsection