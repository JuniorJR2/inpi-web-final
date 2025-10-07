@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col">
        <h2>Slider - Editar</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a href="{{ url()->previous() }}" class=" btn btn-return rounded-pill py-2 px-4"><img
                src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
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

<form action="{{ route('Slider.update',$VarDivSld->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row card">
        <div class="card-header">Editar slider</div>
        <div class="col-12">
            <div class="row g-2">
                <div class="col-sm-6">
                    <label for="modulo_sld" class="form-label">Modulo</label>
                    <select class="form-select" aria-label="Default select example" name="modulo_sld">
                        <option selected>{{ $VarDivSld->modulo_sld }}</option>
                        <option value="Derechos de la mujer">Derechos de la Mujer Indigina y Afroamericana</option>
                        <option value="Fomento Economico">Fomento Economico y medio Ambiente</option>
                        <option value="Manifestaciones Culturales">Manifestaciones Culturales</option>
                        <option value="Medicina Tradicional">Medicina Tradicional</option>
                        <option value="Defensoria Juridica">Defensoria Juridica</option>
                        <option value="PAEI">PAEI</option>
                    </select>
                </div>
                <div class="col-sm">
                    <label for="titulo_sld" class="form-label">Titulo</label>
                    <input value="{{ $VarDivSld->titulo_sld }}" type="title" class="form-control" name="titulo_sld"
                        placeholder="Inserte titulo">
                </div>
            </div>


            <div class="row g-2">
                <!---IMAGENES SI ACCEPTA-->
                <div class="form-group col-sm-6">
                    <label class="uppercase md:text-sm text-xs text-gray-500 text-light font-semibold mb-1">Subir
                        Imagen</label>
                    <div class='flex items-center justify-center w-full'>
                        <label
                            class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                            <div class='flex flex-col items-center justify-center pt-7'>
                                <a>
                                    <img id="imgGuardadaSld" style="max-height:250px;"
                                        src="/DivulgacionImg/SliderImg/{{$VarDivSld->img_sld }}">
                                </a>
                                <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>
                                    Seleccione la imagen</p>
                            </div>
                            <input type="file" class="form-control" name="img_sld" id="img_sld" accept="image/*"
                                style="display:none;" />
                        </label>
                    </div>
                    @error('img_sld')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
                <!--FIN IMAGEN-->
                <div class="col-sm">
                    <label for="texto_sld" class="form-label">Descripción</label>
                    <textarea style="height: 300px;" class="form-control" name="texto_sld" rows="9"
                        placeholder="Inserte descripcion de la informacion">{{ $VarDivSld->texto_sld }}</textarea>
                </div>
            </div>

            <div align="center" class="mb-3">
                <button type="submit" class="btn btn-confirm rounded-pill"><img
                        src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
            </div>
        </div>
    </div>
</form>

<!--SSScrippt dee imagen-->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script>
$(document).ready(function(e) {
    $('#img_sld').change(function() {
        let reader = new FileReader();
        reader.onload = (e) => {
            $('#imgGuardadaSld').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });
});
</script>

@endsection