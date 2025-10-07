@extends('layouts.base')

@section('title', 'Agendar cita')

@section('content')
<div class="col" style="text-align: right;">
    <a href="javascript: history.go(-1)" role="button" class="btn btn-return btn-light py-2 px-4"
        style="background-color: #dbd7d7;"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
</div>
@if ($message = Session::get('bien'))
<div class="alert alert-success">
    <p>{{($message)}}</p>

</div>
@endif

@if (count($errors) > 0)
<div class="alert alert-danger">
    <strong>Error!</strong> Hubo algunos problemas con los datos.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="container-xxl">
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Edita tu cita</h4>
            </div>
        </div>
    </div>
</div>
</div>

<form method="post" action="{{ route('citas.update',$CitasDatos->id) }}" class="formActualizar"
    style="padding-left:115px;">
    @csrf
    @method('PUT')
    <div class="card">
        <div class="card-header">Edite la información de su cita</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Nombre<span class="text-danger">*</span></label>
                        <input value="{{ $CitasDatos->title }}" name="title" id="title" type="text" class="form-control"
                            placeholder="Nombre :">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="apellido_p" class="form-label">Apellido paterno<span
                                class="text-danger">*</span></label>
                        <input value="{{ $CitasDatos->apellido_p }}" name="apellido_p" id="apellido_p" type="text"
                            class="form-control" placeholder="Apellido paterno :">
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="apellido_m" class="form-label">Apellido materno<span
                                class="text-danger">*</span></label>
                        <input value="{{ $CitasDatos->apellido_m }}" name="apellido_m" id="apellido_m" type="text"
                            class="form-control" placeholder="Apellido materno :">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="sexo" class="form-label">Sexo</label>
                        <select class="form-select department-name select2input select2-hidden-accessible" tabindex="-1"
                            aria-hidden="true" name="sexo" id="sexo">

                            <option selected value="{{ $CitasDatos->sexo }}">{{ $CitasDatos->sexo }}</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Masculino">Masculino</option>
                        </select>
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="servicio" class="form-label">Departamento</label>
                        <select class="form-select department-name select2input select2-hidden-accessible"
                            data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="servicio" id="servicio">
                            <option selected value="{{ $CitasDatos->servicio }}">{{ $CitasDatos->servicio }}</option>
                            <option value="Derechos de la mujer" data-select2-id="select2-data-3-allk">Derechos de la
                                mujer</option>
                            <option value="Defensoria juridica">Defensoria jurídica</option>
                        </select>
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="promotor" class="form-label">Promotor</label>
                        <select class="form-select doctor-name select2input select2-hidden-accessible"
                            data-select2-id="select2-data-4-cg92" tabindex="-1" aria-hidden="true" name="promotor" id="promotor">
                            <option selected value="{{ $CitasDatos->promotor}}">{{ $CitasDatos->promotor }}</option>
                            <option value="Crisosto Hernandez" data-select2-id="select2-data-6-jpma">Crisosto Hernandez
                            </option>
                            <option value="Yeli Delfina">Yeli Delfina</option>

                        </select>
                    </div>
                </div>
                <!--end col-->
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="apellido_m" class="form-label">Fecha y hora actual:<span
                                class="text-danger">*</span></label>
                        <input name="start" type="text" maxlength="15" class="flatpickr flatpickr-input form-control"
                            id="start2" disabled placeholder="{{ $CitasDatos->start }}">
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="start" class="form-label"> Fecha y hora: </label>
                        <input name="start" type="datetime-local" maxlength="15"
                            class="flatpickr flatpickr-input form-control" id="start"
                            onblur="document.getElementById('end').value=this.value" required>
                        <input name="end" type="datetime-local" maxlength="15"
                            class="flatpickr flatpickr-input form-control" id="end" style="display: none;" required>
                        </script>
                    </div>
                </div>
                <!--end col-->



                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="tipo_cita" class="form-label">Tipo de cita</label>
                        <select class="form-select department-name select2input select2-hidden-accessible"
                            data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="tipo_cita" id="tipo_cita">
                            <option selected value="{{ $CitasDatos->tipo_cita}}">{{ $CitasDatos->tipo_cita }}</option>
                            <option value="Presencial" data-select2-id="select2-data-3-allk">Presencial</option>
                            <option value="Virtual">Virtual</option>
                        </select>
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="correo" class="form-label">Tu correo electronico <span
                                class="text-danger">*</span></label>
                        <input name="correo" id="correo" type="email" class="form-control"
                            placeholder="Tu correo electronico:" value="{{ $CitasDatos->correo }}">
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="num_telefono" class="form-label">Numero de telefono <span
                                class="text-danger">*</span></label>
                        <input name="num_telefono" id="num_telefono" type="tel" class="form-control"
                            placeholder="Numero de telefono:" value="{{ $CitasDatos->num_telefono }}">
                    </div>
                </div>
                <!--end col-->

                <div class="col-lg-12">
                    <div class="mb-3">
                        <label for="comentarios" class="form-label">Comentarios <span
                                class="text-danger">*</span></label>
                        <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                            placeholder="Comentarios:">{{ $CitasDatos->comentarios }}</textarea>
                    </div>
                </div>
                <!--end col-->

            </div>


            <br>
            <!--Botones-->
            <div align="center" class="mb-6">
                <button type="submit" class="btn-lg btn-confirm ">Editar cita</button>
            </div>
        </div>
    </div>
    </div>
</form>

<!--FORMULARIO DE CITAS-->
<!--
<section class="formulariocitas">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow rounded overflow-hidden">
                    <ul class="nav nav-pills nav-justified flex-column flex-sm-row rounded-0 shadow overflow-hidden bg-light mb-0"
                        id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link rounded-0 active" id="clinic-booking" data-bs-toggle="pill"
                                href="#pills-clinic" role="tab" aria-controls="pills-clinic" aria-selected="false">
                                <div class="text-center pt-1 pb-1">
                                    <h4 class="title fw-normal mb-0">CREA TU CITA</h4>
                                </div>
                            </a>
                            
                        </li>
                        
                    </ul>

                    <div class="tab-content p-4" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-clinic" role="tabpanel"
                            aria-labelledby="clinic-booking">

                            <form method="post" action="{{ route('citas.update',$CitasDatos->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nombre" class="form-label">Nombre<span
                                                    class="text-danger">*</span></label>
                                            <input value="{{ $CitasDatos->title }}" name="nombre" id="nombre"
                                                type="text" class="form-control">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="apellido_p" class="form-label">Apellido paterno<span
                                                    class="text-danger">*</span></label>
                                            <input name="apellido_p" id="apellido_p" type="text" class="form-control"
                                                value="{{ $CitasDatos->apellido_p }}">
                                        </div>
                                    </div>
                                   

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="apellido_m" class="form-label">Apellido materno<span
                                                    class="text-danger">*</span></label>
                                            <input name="apellido_m" id="apellido_m" type="text" class="form-control"
                                                value="{{ $CitasDatos->apellido_m }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sexo" class="form-label">Sexo</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="sexo" value="">

                                                <option selected value="{{ $CitasDatos->sexo }}">{{ $CitasDatos->sexo }}
                                                </option>
                                                <option value="Femenino" data-select2-id="select2-data-3-allk">Mujer
                                                </option>
                                                <option value="Masculino">Hombre</option>
                                            </select>
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="servicio" class="form-label">Departamento</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="servicio">
                                                <option selected value="{{ $CitasDatos->servicio }}">
                                                    {{ $CitasDatos->servicio }}</option>
                                                <option value="Derechos de la mujer"
                                                    data-select2-id="select2-data-3-allk">Derechos de la mujer</option>
                                                <option value="Defensoria juridica">Defensoria jurídica</option>
                                            </select>
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="promotor" class="form-label">Promotor</label>
                                            <select
                                                class="form-select doctor-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-4-cg92" tabindex="-1" aria-hidden="true"
                                                name="promotor">
                                                <option selected value="{{ $CitasDatos->promotor }}">
                                                    {{ $CitasDatos->promotor }}</option>
                                                <option value="Crisosto Hernandez"
                                                    data-select2-id="select2-data-6-jpma">Crisosto Hernandez</option>
                                                <option value="Yeli Delfina">Yeli Delfina</option>

                                            </select>
                                        </div>
                                    </div>
                                   

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="fecha" class="form-label"> Fecha: </label>
                                            <input name="fecha" type="date"
                                                class="flatpickr flatpickr-input form-control" id="fecha"
                                                value="{{ $CitasDatos->fecha }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="hora" class="form-label" for="input-time">Hora: </label>
                                            <input name="hora" type="time" class="form-control timepicker" id="hora"
                                                value="{{ $CitasDatos->hora }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="tipo_cita" class="form-label">Tipo de cita</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="tipo_cita">
                                                <option value="{{ $CitasDatos->tipo_cita }}">
                                                    {{ $CitasDatos->tipo_cita }}</option>
                                                <option value="Presencial" data-select2-id="select2-data-3-allk">
                                                    Presencial
                                                </option>
                                                <option value="Virtual">Virtual</option>
                                            </select><span class="select2 select2-container select2-container--default"
                                                dir="ltr" data-select2-id="select2-data-2-gcry"
                                                style="width: 332px;"><span class="selection"><span
                                                        class="select2-selection select2-selection--single"
                                                        role="combobox" aria-haspopup="true" aria-expanded="false"
                                                        tabindex="0" aria-disabled="false"
                                                        aria-labelledby="select2-g025-container"><span
                                                            class="select2-selection__rendered"
                                                            id="select2-g025-container" role="textbox"
                                                            aria-readonly="true" title="Eye Care"></span><span
                                                            class="select2-selection__arrow" role="presentation"><b
                                                                role="presentation"></b></span></span></span><span
                                                    class="dropdown-wrapper" aria-hidden="true"></span></span>
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="correo" class="form-label">Tu correo electronico <span
                                                    class="text-danger">*</span></label>
                                            <input name="correo" id="correo" type="email" class="form-control"
                                                value="{{ $CitasDatos->correo }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="num_telefono" class="form-label">Numero de telefono <span
                                                    class="text-danger">*</span></label>
                                            <input name="num_telefono" id="num_telefono" type="tel" class="form-control"
                                                value="{{ $CitasDatos->num_telefono }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="comentarios" class="form-label">Comentarios <span
                                                    class="text-danger">*</span></label>
                                            <textarea name="comentarios" id="comentarios" rows="4"
                                                class="form-control">{{ $CitasDatos->comentarios }}</textarea>
                                        </div>
                                    </div>
                                    

                                    <div class="col-lg-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">Agendar cita</button>
                                        </div>
                                    </div>
                                    
                                </div>
                                
                            </form>
                        </div>
                    </div>
                   
</section>
-->

<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.formActualizar')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault()
                event.stopPropagation()

                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Su información es muy importante para nosotros",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'No, cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, borrar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var title = $('#title').val();
                        var apellido_p = $('#apellido_p').val();
                        var apellido_m = $('#apellido_m').val();
                        var sexo = $('#sexo').val();
                        var servicio = $('#servicio').val();
                        var promotor = $('#promotor').val();
                        var start = $('#start').val();
                        var end = $('#end').val();
                        var tipo_cita = $('#tipo_cita').val();
                        var correo = $('#correo').val();
                        var num_telefono = $('#num_telefono')
                            .val();
                        var comentarios = $('#comentarios')
                            .val();
                        var time = $('#time').val();
                        if (title === '' || apellido_p === '' ||
                            apellido_m === '' || sexo ===
                            '' || sexo ===
                            'Seleccione una opción' ||
                            servicio === '' ||
                            servicio ===
                            'Seleccione una opción' ||
                            promotor === '' ||
                            promotor ===
                            'Seleccione una opción' ||
                            start === '' || time ===
                            '' || tipo_cita === '' ||
                            tipo_cita ===
                            'Seleccione una opción' ||
                            correo === '' || num_telefono ===
                            '' ||
                            comentarios === '') {
                            Swal.fire({
                                icon: 'error',
                                title: 'error...',
                                text: 'Rellene los campos faltantes!',
                                showConfirmButton: true,
                            })

                        } else {
                            this.submit();
                        }
                    }
                })

            }, false)
        })
})()
</script>

<style>
.icons {
    width: 24px;
    height: 20px;
    padding-right: 4px;
}

/*-----card-----*/
.card {
    border-style: solid;
    border-color: #000;
    border-width: 1px;
    box-shadow: 10px 10px rgba(0, 0, 0, 0.5);
    width: 70%;
    align-self: center;
}

.card-header {
    font-size: x-large;
    background-color: #0b231e;
    color: white;
    width: 100%;
}

/*-----fin card-----*/

.form-control {
    background-color: #c9c9c9;
    color: rgb(0, 0, 0);
    border-color: #000;
    border-style: solid;
    border-width: 1px;
}

.form-control:focus {
    background-color: #ffffff;
    color: rgb(0, 0, 0);
    border-color: transparent;
    box-shadow: 0 0 0 0.1rem rgb(158, 166, 177);
}

.form-control::placeholder {
    color: rgba(104, 104, 104, 0.589);
}

.form-box {
    padding: 19px 18px;
    border-radius: 0;
    width: 100%;
    overflow: scroll;
}

select:checked {
    background-color: #c7a50c;
}

.form-group label {
    color: rgb(0, 0, 0);
    margin-bottom: 10px;
}

.form-control {
    padding: 19px 18px;
    border-radius: 0;
    height: 50px;
}


.custom-file-input {
    cursor: pointer;
}

.custom-file-label {
    border-radius: 0;
}

/*-----btn-----*/

.btn-confirm {
    background-color: #248a26;
    color: white;
}

.btn-confirm:hover {
    background-color: white;
    border-color: #248a26;
    color: #248a26;
    border-width: 1px;
    border-style: solid;
}



.btn:focus {
    background-color: rgb(216, 216, 216);
    color: #000;
}

/*-----fin btn-----*/
</style>
@endsection