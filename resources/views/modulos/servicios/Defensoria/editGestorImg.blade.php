@extends('layouts.app')

@section('title', 'Defensoria jurídica - Editar Imagenes')

@section('content')
<div class="row">
    <div class="col">
        <h2>Editar imagen del caso</h2>
    </div>
    <div class="col" style="text-align: right;">
        <a href="{{ route('defensoria_casos.show', $gestorImg->caso_id) }}" class="btn btn-return rounded-pill py-2 px-4"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>
</div>
@if (session()->get('success'))
<div class="alert alert-success">
    {{ session()->get('success') }}
</div>
@endif
<form method="post" action="{{ route('defensoria_gestorImg.update', $gestorImg->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col" style="text-align: center;">
                    <div class="form-group">
                        <label style="display:none;" for="path">PATH</label>
                        <input style="display:none;" type="text" class="form-control" name="path" value="{{ $gestorImg->path }}" />
                    </div>
                    <div class="form-group">
                        <label style="display:none;" for="caso_id">Caso</label>
                        <input style="display:none;" type="text" class="form-control" name="caso_id" value="{{ $gestorImg->caso_id }}" />
                    </div>
                    <div class="form-group">
                        <img src="/Defensoria/DefImgs/{{ $gestorImg->imagen }}" id="imgAsSave" style="max-height:300px;">
                    </div>
                    <div class="form-group">
                        <label class="uppercase md:text-sm text-xs text-gray-500 font-semibold mb-1">Subir
                            Imagen</label>

                    </div>
                </div>
                <div class="col" style="text-align: center;">
                    <div class='flex items-center justify-center w-full'>
                        <label class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                            <div class='flex flex-col items-center justify-center pt-7'>
                                <svg class="w-10 h-10 text-purple-400 group-hover:text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>
                                    Seleccione la imagen</p>
                            </div>
                            <input type="file" class="form-control" name="imagen" id="imagen" accept="image/*" style="display:none;" />
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @error('imagen')
    <div class="alert alert-danger"><small>{{ $message }}</small></div>
    @enderror
    <br>
    <div class="row">
        <div class="col" style="text-align: center;">
            <button type="submit" class="btn btn-confirm rounded-pill"><img src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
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