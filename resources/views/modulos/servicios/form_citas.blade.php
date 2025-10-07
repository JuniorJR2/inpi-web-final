@extends('layouts.base')

@section('title', 'Agendar cita')

@section('content')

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

<div class="col" style="text-align: right;">
    <a href="javascript: history.go(-1)" role="button" class="btn btn-return btn-light py-2 px-4" style="background-color: #dbd7d7;"><img
            src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    <a href="{{ route('citas.index') }}" role="button" class="btn btn-return btn-light py-2 px-4" style="background-color: #dbd7d7;"><img
            src="{{asset('assets/img/iconocita.png')}}" style=" margin-right:4px;  width: 18.5px; height: 18.5px; ">Ver citas</a>
    
</div>
<!-- ======= Services Section ======= -->
<section id="services" class="services">
    <div class="container">

        <div class="section-title">
            <br>
            <h2>Informacion para registrar tu cita</h2>
            <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
                consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat
                sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="icon-box iconbox-blue" style="background-color:#e4eced;">
                    <div class="icon">
                        <svg width="100" height="100" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="none" stroke-width="0"
                                d="M300,521.0016835830174C376.1290562159157,517.8887921683347,466.0731472004068,529.7835943286574,510.70327084640275,468.03025145048787C554.3714126377745,407.6079735673963,508.03601936045806,328.9844924480964,491.2728898941984,256.3432110539036C474.5976632858925,184.082847569629,479.9380746630129,96.60480741107993,416.23090153303,58.64404602377083C348.86323505073057,18.502131276798302,261.93793281208167,40.57373210992963,193.5410806939664,78.93577620505333C130.42746243093433,114.334589627462,98.30271207620316,179.96522072025542,76.75703585869454,249.04625023123273C51.97151888228291,328.5150500222984,13.704378332031375,421.85034740162234,66.52175969318436,486.19268352777647C119.04800174914682,550.1803526380478,217.28368757567262,524.383925680826,300,521.0016835830174">
                            </path>
                        </svg>
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <h4><a href="">Reglas a considerar</a></h4>
                    <ul>
                        <li style="text-align: justify;">
                            Genera tu cita con un dia minimo de anticipacion.</li>
                        <li style="text-align: justify;">
                            En el caso que no puedas asistir siempre cancela tu cita con tiempo, esto ayuda a que otras
                            personas
                            puedan ocupar tu lugar.</li>
                        <li style="text-align: justify;">
                            Se recomienda registrar una cita para una sesion virtual solo si su caso o problematica es
                            de una
                            importancia mas ligera.</li>
                        <li style="text-align: justify;">
                            El servicio que ofrece la psicologa encargada tiene un costo de....</li>

                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in"
                data-aos-delay="200">
                <div class="icon-box iconbox-teal " style="background-color:#e4eced;">
                    <div class="icon">
                        <svg width="100" height="100" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="none" stroke-width="0" fill="#f5f5f5"
                                d="M300,582.0697525312426C382.5290701553225,586.8405444964366,449.9789794690241,525.3245884688669,502.5850820975895,461.55621195738473C556.606425686781,396.0723002908107,615.8543463187945,314.28637112970534,586.6730223649479,234.56875336149918C558.9533121215079,158.8439757836574,454.9685369536778,164.00468322053177,381.49747125262974,130.76875717737553C312.15926192815925,99.40240125094834,248.97055460311594,18.661163978235184,179.8680185752513,50.54337015887873C110.5421016452524,82.52863877960104,119.82277516462835,180.83849132639028,109.12597500060166,256.43424936330496C100.08760227029461,320.3096726198365,92.17705696193138,384.0621239912766,124.79988738764834,439.7174275375508C164.83382741302287,508.01625554203684,220.96474134820875,577.5009287672846,300,582.0697525312426">
                            </path>
                        </svg>
                        <i class="bi bi-person"></i>
                    </div>
                    <h4><a href="">Sesion presencial</a></h4>
                    <ol>
                        <li style="text-align: justify;"><b>Registra</b>&nbsp;tu cita con anticipacion en el sitio web o
                            acudiendo a las
                            instalaciones del INPI.
                        </li>
                        <li style="text-align: justify;"><b>Llena</b>&nbsp;los datos solicitados por el formulario:
                            "Crea tu cita" en caso de que
                            desees
                            registrar tu cita mediante el sitio web.</li>
                        <li style="text-align: justify;"><b>Confirma</b>&nbsp;el registro de tu cita en tu correo
                            electrónico, ya que se te habra
                            enviado un
                            mensaje con la confirmacion.</li>
                        <li style="text-align: justify;"><b>Acude</b>&nbsp; a las instalaciones del INPI el dia de tu
                            cita 5 o 10 minutos antes
                            de tu
                            hora
                            registrada.</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in"
                data-aos-delay="300">
                <div class="icon-box iconbox-pink" style="background-color:#e4eced;">
                    <div class="icon">
                        <svg width="100" height="100" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="none" stroke-width="0" fill="#f5f5f5"
                                d="M300,541.5067337569781C382.14930387511276,545.0595476570109,479.8736841581634,548.3450877840088,526.4010558755058,480.5488172755941C571.5218469581645,414.80211281144784,517.5187510058486,332.0715597781072,496.52539010469104,255.14436215662573C477.37192572678356,184.95920475031193,473.57363656557914,105.61284051026155,413.0603344069578,65.22779650032875C343.27470386102294,18.654635553484475,251.2091493199835,5.337323636656869,175.0934190732945,40.62881213300186C97.87086631185822,76.43348514350839,51.98124368387456,156.15599469081315,36.44837278890362,239.84606092416172C21.716077023791087,319.22268207091537,43.775223500013084,401.1760424656574,96.891909868211,461.97329694683043C147.22146801428983,519.5804099606455,223.5754009179313,538.201503339737,300,541.5067337569781">
                            </path>
                        </svg>
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h4 class="title"><a href="">Sesion virtual</a></h4>
                    <ol>
                        <li style="text-align: justify;"><b>Registra</b>&nbsp;tu cita con anticipacion en el sitio web o
                            acudiendo a las
                            instalaciones del INPI.
                        </li>
                        <li style="text-align: justify;"><b>Llena</b>&nbsp;los datos solicitados por el formulario:
                            "Crea tu cita" en caso de que
                            desees
                            registrar tu cita mediante el sitio web.</li>
                        <li style="text-align: justify;"><b>Confirma</b>&nbsp;el registro de tu cita en tu correo
                            electrónico, ya que se te habra
                            enviado un
                            mensaje con la confirmacion.</li>
                        <li style="text-align: justify;"><b>Ingresa</b>&nbsp; al chat del servicio en el cual hiciste la
                            cita, el dia y hora
                            registrados. La
                            promotora te atendera siguiendo los protocolos para este tipo de sesiones.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section><!-- End Services Section -->

     
    <!-- End Featured Services Section -->
    <br>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="container-xxl">
                <div class="container">
                    <h4 class="section-title bg-white text-start pe-3">Crea tu cita</h4>
                </div>
            </div>
        </div>
    </div>
    </div>

    <form class="formCrearCitas" action="{{ route('citas.store') }}" method="POST" enctype="multipart/form-data"
        style="padding-left:115px;">
        @csrf

        <div class="card">
            <div class="card-header">Ingrese la información de su cita</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Nombre<span class="text-danger">*</span></label>
                            <input value="{{ auth()->user()->name }}" name="title" id="title" type="text"
                                class="form-control" placeholder="Nombre :">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="apellido_p" class="form-label">Apellido paterno<span
                                    class="text-danger">*</span></label>
                            <input value="{{ auth()->user()->apellido_p }}" name="apellido_p" id="apellido_p"
                                type="text" class="form-control" placeholder="Apellido paterno :">
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="apellido_m" class="form-label">Apellido materno<span
                                    class="text-danger">*</span></label>
                            <input value="{{ auth()->user()->apellido_m }}" name="apellido_m" id="apellido_m"
                                type="text" class="form-control" placeholder="Apellido materno :">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select class="form-select department-name select2input select2-hidden-accessible"
                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="sexo"
                                id="sexo">
                                <option selected>Seleccione una opción</option>
                                <option value="Femenino" data-select2-id="select2-data-3-allk">Femenino</option>
                                <option value="Masculino">Masculino</option>
                            </select>
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="servicio" class="form-label">Departamento</label>
                            <select class="form-select department-name select2input select2-hidden-accessible"
                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="servicio"
                                id="servicio">
                                <option value="SO">Seleccione una opción</option>
                                <option value="Defensoriajuridica">Defensoria jurídica</option>
                                <option value="Derechosdelamujer">Derechos de la mujer</option>
                            </select>
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="promotor" class="form-label">Promotor</label>
                            <select class="form-select doctor-name select2input select2-hidden-accessible"
                                data-select2-id="select2-data-4-cg92" tabindex="-1" aria-hidden="true" name="promotor"
                                id="promotor">
                                <option data-option="SO">Promotor encargado</option>
                                <option data-option="Defensoriajuridica" value="Crisosto Hernandez">Crisosto Hernandez</option>
                                <option data-option="Derechosdelamujer" value="Yeli Delfina">Yeli Delfina</option>
                            </select>
                        </div>
                    </div>
                    <!--end col-->
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start" class="form-label"> Fecha y hora: </label>
                            <input name="start" type="text" maxlength="15"
                                class="flatpickr flatpickr-input form-control" id="start" required id="start"
                                value="{{$newCitaStart}}" style="display:none;">
                            <input name="end" type="text" maxlength="15"
                                class="flatpickr flatpickr-input form-control"
                                value="{{$newCitaEnd}}"
                                id="end" style="display:none;">

                                <input name="fecha" type="text" maxlength="15"
                                class="flatpickr flatpickr-input form-control"
                                value="{{$newDate}}"
                                id="fecha">

                                <input name="hora" type="text" maxlength="15"
                                class="flatpickr flatpickr-input form-control"
                                value="{{$newHour}}"
                                id="hora">
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tipo_cita" class="form-label">Tipo de cita</label>
                            <select class="form-select department-name select2input select2-hidden-accessible"
                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="tipo_cita"
                                id="tipo_cita">
                                <option selected>Seleccione una opción</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                            </select>
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="correo" class="form-label">Tu correo electronico <span
                                    class="text-danger">*</span></label>
                            <input value="{{ auth()->user()->email }}" name="correo" id="correo" type="email"
                                class="form-control" placeholder="Tu correo electronico:">
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="num_telefono" class="form-label">Numero de telefono <span
                                    class="text-danger">*</span></label>
                            <input value="{{ auth()->user()->numero_t }}" name="num_telefono" id="num_telefono"
                                type="tel" class="form-control" placeholder="Numero de telefono:">
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="comentarios" class="form-label">Comentarios <span
                                    class="text-danger">*</span></label>
                            <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                placeholder="Breve descripción de por que solicita la cita..."></textarea>
                        </div>
                    </div>
                    <!--end col-->

                </div>


                <br>
                <!--Botones-->
                <div align="center" class="mb-6">
                    <button type="submit" class="btn-lg btn-confirm ">Agendar cita</button>
                </div>


            </div>

        </div>

        </div>

    </form>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script>
        function filter_options() {
            if (typeof $("#servicio").data('options') === "undefined") {
                $("#servicio").data('options', $('#promotor option').clone());
            }
            var id = $("#servicio").val();
            var options = $("#servicio").data('options').filter('[data-option=' + id + ']');
            $('#promotor').html(options);
        }

        $(function() {
            //Ejecutar el filtro la primera vez
            filter_options();

            //actualizar al cambiar el factor
            $("#servicio").change(function() {
                filter_options();
            });

        });
    </script>

<script>
    $(function() {
        $("#servicio").change(function() {
            if ($(this).val() == "Defensoriajuridica") {
                //$("#tipo_cita").prop("disabled", true);
                $("#tipo_cita").val("Presencial");
    
            }
            else{
                $("#tipo_cita").prop("disabled", false); 
                $("#tipo_cita").val("Seleccione una opción");
            }
        });
    });
    </script>

<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.formCrearCitas')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault()
                event.stopPropagation()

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

                }else{
                    this.submit();
                }
                
            }, false)
        })
})()
</script>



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

                            <form method="post" action="{{ route('citas.store') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Nombre<span
                                                    class="text-danger">*</span></label>
                                            <input name="title" id="title" type="text" class="form-control"
                                                placeholder="Nombre :">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="apellido_p" class="form-label">Apellido paterno<span
                                                    class="text-danger">*</span></label>
                                            <input name="apellido_p" id="apellido_p" type="text" class="form-control"
                                                placeholder="Apellido paterno :">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="apellido_m" class="form-label">Apellido materno<span
                                                    class="text-danger">*</span></label>
                                            <input name="apellido_m" id="apellido_m" type="text" class="form-control"
                                                placeholder="Apellido materno :">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sexo" class="form-label">Sexo</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="sexo">
                                                <option value="Femenino" data-select2-id="select2-data-3-allk">Mujer
                                                </option>
                                                <option value="Masculino">Hombre</option>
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
                                            <label for="servicio" class="form-label">Departamento</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="servicio">
                                                <option value="Derechos de la mujer"
                                                    data-select2-id="select2-data-3-allk">
                                                    Derechos de la
                                                    mujer</option>
                                                <option value="Defensoria juridica">Defensoria jurídica</option>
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
                                            <label for="promotor" class="form-label">Promotor</label>
                                            <select
                                                class="form-select doctor-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-4-cg92" tabindex="-1" aria-hidden="true"
                                                name="promotor">
                                                <option value="Crisosto Hernandez"
                                                    data-select2-id="select2-data-6-jpma">Crisosto Hernandez</option>
                                                <option value="Yeli Delfina">Yeli Delfina</option>

                                            </select><span class="select2 select2-container select2-container--default"
                                                dir="ltr" data-select2-id="select2-data-5-2e7m"
                                                style="width: 332px;"><span class="selection"><span
                                                        class="select2-selection select2-selection--single"
                                                        role="combobox" aria-haspopup="true" aria-expanded="false"
                                                        tabindex="0" aria-disabled="false"
                                                        aria-labelledby="select2-0ah5-container"><span
                                                            class="select2-selection__rendered"
                                                            id="select2-0ah5-container" role="textbox"
                                                            aria-readonly="true" title="Dr. Calvin Carlo"></span><span
                                                            class="select2-selection__arrow" role="presentation"><b
                                                                role="presentation"></b></span></span></span><span
                                                    class="dropdown-wrapper" aria-hidden="true"></span></span>
                                        </div>
                                    </div>
                                   

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start" class="form-label"> Fecha y hora: </label>
                                            <input name="start" type="datetime-local" maxlength="15"
                                                class="flatpickr flatpickr-input form-control" id="start"
                                                onblur="document.getElementById('end').value=this.value">
                                            <input name="end" type="datetime-local" maxlength="15"
                                                class="flatpickr flatpickr-input form-control" id="end"
                                                style="display: none;">
                                            </script>
                                        </div>
                                    </div>
                                    


                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tipo_cita" class="form-label">Tipo de cita</label>
                                            <select
                                                class="form-select department-name select2input select2-hidden-accessible"
                                                data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                                name="tipo_cita">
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
                                                placeholder="Tu correo electronico:">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="num_telefono" class="form-label">Numero de telefono <span
                                                    class="text-danger">*</span></label>
                                            <input name="num_telefono" id="num_telefono" type="tel" class="form-control"
                                                placeholder="Numero de telefono:">
                                        </div>
                                    </div>
                                   

                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="comentarios" class="form-label">Comentarios <span
                                                    class="text-danger">*</span></label>
                                            <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                                placeholder="Comentarios:"></textarea>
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