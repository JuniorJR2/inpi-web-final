@extends('layouts.app')

@section('title', 'Defensoria jurídica - Editar')

@section('content')
<div class="row">
    <div class="col">
        <h2>Editar datos del caso</h2>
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

<form method="post" action="{{ route('defensoria_seguimiento.update', $datall->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Nombre del cliente
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombreClien">Nombre</label>
                        <input type="text" class="form-control" name="nombreClien" value="{{ $datall->nombreClien }}" />
                    </div>
                    <div class="form-group">
                        <label for="apellidoP_Clien">Apellido paterno</label>
                        <input type="text" class="form-control" name="apellidoP_Clien" value="{{ $datall->apellidoP_Clien }}" />
                    </div>
                    <div class="form-group">
                        <label for="apellidoM_Clien">Apellido materno</label>
                        <input type="text" class="form-control" name="apellidoM_Clien" value="{{ $datall->apellidoM_Clien }}" />
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Contacto del cliente
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="telefono_Clien">Teléfono</label>
                        <input type="text" class="form-control" name="telefono_Clien" value="{{ $datall->telefono_Clien }}" />
                    </div>
                    <div class="form-group">
                        <label for="correo_Clien">Correo electrónico</label>
                        <input type="text" class="form-control" name="correo_Clien" value="{{ $datall->correo_Clien }}" />
                    </div>
                    <div class="form-group">
                        <label for="direccion_Clien">Dirección</label>
                        <input type="text" class="form-control" name="direccion_Clien" value="{{ $datall->direccion_Clien }}" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>1
    <div class="card">
        <div class="card-header">
            Datos del caso
        </div>

        <div class="card-body">
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <input type="text" class="form-control" name="descripcion" value="{{ $datall->descripcion }}" />
            </div>
            <div class="form-group">
                <label for="estatus">Estatus</label>
                <input type="text" class="form-control" name="estatus" value="{{ $datall->estatus }}" />
            </div>
            <!--<div class="form-group">
                        <img src="/Defensoria/DefImgs/{{ $datall->imagen }}" id="imgAsSave" style="max-height:300px;">
                    </div>
                    <div class="form-group">
                        <label class="uppercase md:text-sm text-xs text-gray-500 text-light font-semibold mb-1">Subir
                            Imagen</label>
                        <div class='flex items-center justify-center w-full'>
                            <label
                                class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                                <div class='flex flex-col items-center justify-center pt-7'>
                                    <svg class="w-10 h-10 text-purple-400 group-hover:text-purple-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>
                                        Seleccione la imagen</p>
                                </div>
                                <input type="file" class="form-control" name="imagen" id="imagen" accept="image/*"
                                    style="display:none;" />
                            </label>
                        </div>
                    </div>-->
            <br>
            <div class="form-group">
                <input class="form-control" type="file" accept="application/pdf" name="archivo_caso" id="archivo_caso">
                <label for="archivo_caso" class="form-label">Subir archivo *(pdf, docx)</label>
            </div>
            @error('archivo_caso')
            <div class="alert alert-danger"><small>{{ $message }}</small></div>
            @enderror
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
        $('#imagen').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#imgAsSave').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>

@endsection