@extends('layouts.app')

@section('title', 'Defensoria jurídica - Registrar')

@section('content')

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.7.2/dropzone.min.css" integrity="sha512-3g+prZHHfmnvE1HBLwUnVuunaPOob7dpksI7/v6UnF/rnKGwHf/GdEq9K7iEN7qTtW+S0iivTcGpeTBqqB04wA==" crossorigin="anonymous" />
@endsection
<div class="row">
    <div class="col">
        <h2>Crear nuevo caso</h2>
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
<form method="post" action="{{ route('defensoria_seguimiento.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Nombre del cliente
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombreClien">Nombre</label>
                        <input type="text" class="form-control" name="nombreClien" placeholder="Ingrese el nombre" />
                    </div>
                    <div class="form-group">
                        <label for="apellidoP_Clien">Apellido paterno</label>
                        <input type="text" class="form-control" name="apellidoP_Clien" placeholder="Apellido Paterno" />
                    </div>
                    <div class="form-group">
                        <label for="apellidoM_Clien">Apellido materno</label>
                        <input type="text" class="form-control" name="apellidoM_Clien" placeholder="Apellido Materno" />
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
                        <input type="text" class="form-control" name="telefono_Clien" placeholder="Número de telefono" />
                    </div>
                    <div class="form-group">
                        <label for="correo_Clien">Correo electronico</label>
                        <input type="text" class="form-control" name="correo_Clien" placeholder="Dirección de correo electronico" />
                    </div>
                    <div class="form-group">
                        <label for="direccion_Clien">Dirección</label>
                        <input type="text" class="form-control" name="direccion_Clien" placeholder="Domicilio del cliente" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="card">
        <div class="card-header">
            Datos del caso
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <input type="text" class="form-control" name="descripcion" placeholder="Descripción del caso" />
                    </div>
                    <div class="form-group">
                        <img id="imgAsSave" style="max-height:300px;">
                    </div>

                    <div class="form-group">
                        <label for="imagen" class="form-label">Subir imagen *(png, jpeg)</label>
                        <input class="form-control" type="file" name="imagen[]" placeholder="Elegir imagenes" accept="image/*" multiple>
                    </div>
                    @error('imagen')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                    <br>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="estatus">Estatus</label>
                        <input type="text" class="form-control" name="estatus" placeholder="Situación del caso" />
                    </div>
                    <div class="form-group">
                        <label for="archivo_caso" class="form-label">Subir archivo *(pdf, docx)</label>
                        <input class="form-control" type="file" accept="application/pdf" name="archivo_caso" id="archivo_caso">
                    </div>
                    @error('archivo_caso')
                    <div class="alert alert-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>
            </div>
            <div class="row" style="text-align: center;">
                <div class="col">
                    <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Crear nuevo caso</button>
                </div>
            </div>
</form>

<!--<label>Subir Imagen</label>
            <form method="post" action="{{ route('defensoria_seguimiento.store') }}" class="dropzone"
                id="my-awesome-dropzone">
                <input type="file" class="form-control" name="imagen" id="imagen" accept="image/*" />
            </form>-->

@error('imagen')
<div class="alert alert-danger"><small>{{ $message }}</small></div>
@enderror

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

</div>
</div>

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.7.2/min/dropzone.min.js"></script>

<script>
    Dropzone.options.myAwesomeDropzone = {
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        dictDefaultMessage: "Arrastre una imagen al recuadro para subirlo",
        acceptedFiles: "image/*",
        maxFilesize: 2,
        maxFiles: 4,
        paramName: 'imagen',
    };
</script>
@endsection

@endsection