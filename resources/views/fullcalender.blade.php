@extends('layouts.app')
@section('title', 'Citas')
<!DOCTYPE html>
<html lang="es">

<head>
    <!--FULLCALENDER LIBS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <!-- for Bootstrap 5 -->
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css' rel='stylesheet'>

    <!--LIBS FULLCALENDAR LOCACLS
<link href='{{ asset('assets/lib/fullcalendar/main.css') }}' rel='stylesheet' />
<script src='{{ asset('assets/lib/fullcalendar/main.js') }}'></script>
<script src='{{ asset('assets/js/theme-chooser.js') }}'></script>-->

    <link href="https://code.jquery.com/ui/1.13.2/themes/redmond/jquery-ui.css" rel="stylesheet">

</head>
@section('content')

<body>
    <div class="container">
        <div id='calendar'></div>
    </div>
    <!--Formulario citasRegistro-->
    <div class="modal" tabindex="-1" id="citasRegistro">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar cita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="closeC"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Nombre<span class="text-danger">*</span></label>
                                <input name="title" id="title" type="text" class="form-control" placeholder="Nombre :"
                                    required>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_p" class="form-label">Apellido paterno<span
                                        class="text-danger">*</span></label>
                                <input name="apellido_p" id="apellido_p" type="text" class="form-control"
                                    placeholder="Apellido paterno :" required>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_m" class="form-label">Apellido materno<span
                                        class="text-danger">*</span></label>
                                <input name="apellido_m" id="apellido_m" type="text" class="form-control"
                                    placeholder="Apellido materno :" required>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sexo" class="form-label">Sexo</label>
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="sexo"
                                    id="sexo" required>
                                    <option selected>Seleccione una opción</option>
                                    <option value="Femenino" data-select2-id="select2-data-3-allk">Femenino</option>
                                    <option value="Masculino">Masculino</option>
                                </select>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="servicio" class="form-label">Departamento</label>
                                <input class="form-control" name="servicio" id="servicio" type="text" required disabled>
                                
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="promotor" class="form-label">Promotor</label>
                                <input class="form-control" name="promotor" id="promotor" type="text" required disabled>
                                
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start" class="form-label"> Fecha y hora: </label>
                                <input name="start" type="text" maxlength="15"
                                    class="flatpickr flatpickr-input form-control" id="start" disabled>
                                <!--<input name="end" type="text" maxlength="15"
                                                                                                                        class="flatpickr flatpickr-input form-control" id="end">-->
                                <!--<input name="time" type="time" maxlength="15"
                                    class="flatpickr flatpickr-input form-control" id="time">-->
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="time"
                                    id="time" required>
                                    <option selected>Seleccione una opción</option>
                                    <option value="08:00">08:00 - 09:00 a.m.</option>
                                    <option value="09:00">09:00 - 10:00 a.m.</option>
                                    <option value="10:00">10:00 - 11:00 a.m.</option>
                                    <option value="11:00">11:00 - 12:00 a.m.</option>
                                    <option value="12:00">12:00 - 13:00 p.m.</option>
                                    <option value="13:00">13:00 - 14:00 p.m.</option>
                                    <option value="14:00">14:00 - 15:00 p.m.</option>
                                    <option value="15:00">15:00 - 16:00 p.m.</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo_cita" class="form-label">Tipo de cita</label>
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                    name="tipo_cita" id="tipo_cita" required>
                                    <option selected>Seleccione una opción</option>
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
                                    placeholder="Tu correo electronico:" required>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="num_telefono" class="form-label">Numero de telefono <span
                                        class="text-danger">*</span></label>
                                <input name="num_telefono" id="num_telefono" type="tel" class="form-control"
                                    placeholder="Numero de telefono:" required>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="comentarios" class="form-label">Comentarios <span
                                        class="text-danger">*</span></label>
                                <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                    placeholder="Comentarios:" required></textarea>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cerrarBtn">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveBtn">Guardar cambios</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin formulario citasRegistro-->

    <!--Formulario citasEdit-->
    <div class="modal" tabindex="-1" id="citasEdit">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Información de cita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="closeU"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Nombre<span class="text-danger">*</span></label>
                                <input name="title" id="title2" type="text" class="form-control">
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_p" class="form-label">Apellido paterno<span
                                        class="text-danger">*</span></label>
                                <input name="apellido_p" id="apellido_p2" type="text" class="form-control"
                                    placeholder="Apellido paterno :">
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_m" class="form-label">Apellido materno<span
                                        class="text-danger">*</span></label>
                                <input name="apellido_m" id="apellido_m2" type="text" class="form-control"
                                    placeholder="Apellido materno :">
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sexo" class="form-label">Sexo</label>
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="sexo"
                                    id="sexo2">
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
                                <input class="form-control" name="servicio" id="servicio2" type="text" required disabled>
                                <!--
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                    name="servicio" id="servicio2" disabled>
                                    <option selected>Seleccione una opción</option>
                                    <option value="Derechos de la mujer" data-select2-id="select2-data-3-allk">Derechos
                                        de
                                        la mujer</option>
                                    <option value="Defensoria juridica">Defensoria jurídica</option>
                                </select>-->
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="promotor" class="form-label">Promotor</label>
                                <input class="form-control" name="promotor" id="promotor2" type="text" required disabled>
                                <!--<select class="form-select doctor-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-4-cg92" tabindex="-1" aria-hidden="true"
                                    name="promotor" id="promotor2" disabled>
                                    <option selected>Seleccione una opción</option>
                                    <option value="Crisosto Hernandez" data-select2-id="select2-data-6-jpma">Crisosto
                                        Hernandez</option>
                                    <option value="Yeli Delfina">Yeli Delfina</option>
                                </select>-->
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tipo_cita" class="form-label">Tipo de cita</label>
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true"
                                    name="tipo_cita" id="tipo_cita2">
                                    <option selected>Seleccione una opción</option>
                                    <option value="Presencial" data-select2-id="select2-data-3-allk">Presencial</option>
                                    <option value="Virtual">Virtual</option>
                                </select>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="apellido_m" class="form-label">Fecha y hora actual:<span
                                        class="text-danger">*</span></label>
                                <input name="start" type="text" maxlength="15"
                                    class="flatpickr flatpickr-input form-control" id="start2" disabled>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="start" class="form-label"> Fecha nueva: </label>
                                <input name="start" type="date" maxlength="15"
                                    class="flatpickr flatpickr-input form-control" id="start3"
                                    onblur="document.getElementById('end3').value=this.value">
                                <input name="end" type="datetime-local" maxlength="15"
                                    class="flatpickr flatpickr-input form-control" id="end3" style="display:none">
                                </script>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="start" class="form-label"> Hora nueva: </label>
                                <select class="form-select department-name select2input select2-hidden-accessible"
                                    data-select2-id="select2-data-1-cg5j" tabindex="-1" aria-hidden="true" name="time"
                                    id="time2" required>
                                    <option selected>Seleccione hora</option>
                                    <option value="08:00">08:00 - 09:00 a.m.</option>
                                    <option value="09:00">09:00 - 10:00 a.m.</option>
                                    <option value="10:00">10:00 - 11:00 a.m.</option>
                                    <option value="11:00">11:00 - 12:00 a.m.</option>
                                    <option value="12:00">12:00 - 13:00 p.m.</option>
                                    <option value="13:00">13:00 - 14:00 p.m.</option>
                                    <option value="14:00">14:00 - 15:00 p.m.</option>
                                    <option value="15:00">15:00 - 16:00 p.m.</option>
                                </select>
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="correo" class="form-label">Tu correo electronico <span
                                        class="text-danger">*</span></label>
                                <input name="correo" id="correo2" type="email" class="form-control"
                                    placeholder="Tu correo electronico:">
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="num_telefono" class="form-label">Numero de telefono <span
                                        class="text-danger">*</span></label>
                                <input name="num_telefono" id="num_telefono2" type="tel" class="form-control"
                                    placeholder="Numero de telefono:">
                            </div>
                        </div>
                        <!--end col-->

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="comentarios" class="form-label">Comentarios <span
                                        class="text-danger">*</span></label>
                                <textarea name="comentarios" id="comentarios2" rows="4" class="form-control"
                                    placeholder="Comentarios:"></textarea>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cerrarBtn2">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveBtn2">Guardar cambios</button>
                    <button type="button" class="btn btn-danger" id="cancelBtn2">Cancelar cita</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin formulario citasEdit-->

    <script src='fullcalendar/fullcalendar.js'></script>
    <script src='fullcalendar/lang-all.js'></script>

    <script type="text/javascript">
    $(document).ready(function() {

        /*------------------------------------------
        --------------------------------------------
        Get Site URL
        --------------------------------------------
        --------------------------------------------*/
        var SITEURL = "{{ url('/') }}";
        var sitiourl = (location.href);
        if (sitiourl == "http://127.0.0.1:8000/fullcalender/Derechos%20de%20la%20mujer") {
            var serv = "Derechos de la mujer";
        } else if (sitiourl == "http://127.0.0.1:8000/fullcalender/Defensoria%20juridica") {
            var serv = "Defensoria juridica";
        }
        /*------------------------------------------
        --------------------------------------------
        CSRF Token Setup
        --------------------------------------------
        --------------------------------------------*/

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        /*------------------------------------------
        --------------------------------------------
        FullCalender JS Code
        --------------------------------------------
        --------------------------------------------*/

        var calendar = $('#calendar').fullCalendar({
            //themeSystem: themeSystem,
            //eventLimit: true,
            //dayMaxEventRows: 1,
            //dayMaxEvents: 1,

            minTime: '08:00:00',
            maxTime: '16:00:00',
            themeSystem: 'jquery-ui',
            weekNumbers: true,
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo',
                'Junio',
                'Julio', 'Agosto',
                'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul',
                'Ago', 'Sep', 'Oct',
                'Nov', 'Dic'
            ],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles',
                'Jueves',
                'Viernes', 'Sábado'
            ],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie',
                'Sáb'
            ],

            events: sitiourl,
            displayEventTime: false,
            defaultView: 'month',
            locale: "es",
            allDayText: 'todo el dia',

            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Dia',

            },

            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },

            eventRender: function(event, element, view) {
                if (event.allDay === 'true') {
                    event.allDay = true;
                } else {
                    event.allDay = false;
                }
            },
            selectable: true,
            selectHelper: true,
            select: function(start, end, allDay) {
                
                if(serv === "Derechos de la mujer"){
                    $("#servicio").val("Derechos de la mujer");
                    $("#sexo").val("Femenino");
                    document.getElementById('sexo').disabled = true;
                    $("#promotor").val("Yeli Delfina");
                }else if(serv === "Defensoria juridica"){
                    $("#servicio").val("Defensoria juridica");
                    $("#promotor").val("Crisosto Hernandez");
                    $("#tipo_cita").val("Presencial");
                    document.getElementById('tipo_cita').disabled = true;    
                }

                var date = $.fullCalendar.formatDate(start, "YYYY-MM-DD");

                $.ajax({
                    url: SITEURL +
                        "/fullcalenderAjax",
                    data: {
                        date: date,
                        serv: serv,
                        type: 'edit'
                    },
                    type: "POST",
                    success: function(
                        data) {

                        if (data === '{"citas":5}') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Woooops!...',
                                text: 'Se ha alcanzado el numero de citas limites para este día',
                                showConfirmButton: true,
                            })
                        } else {
                            $('#citasRegistro').modal('toggle');
                            $('#start').val($.fullCalendar.formatDate(start,
                                "DD/MM/YYYY"));

                            $('#cerrarBtn').click(function() {
                                $('#citasRegistro').modal('hide');
                                $("#citasRegistro").find(
                                    "input,textarea").val("");
                                $("#citasRegistro").find("select").val(
                                    "Seleccione una opción");
                                $("#citasRegistro input[type='checkbox']")
                                    .prop(
                                        'checked', false)
                                    .change();
                            });

                            $('#closeC').click(function() {
                                $('#citasRegistro').modal('hide');
                                $("#citasRegistro").find(
                                    "input,textarea").val("");
                                $("#citasRegistro").find("select").val(
                                    "Seleccione una opción");
                                $("#citasRegistro input[type='checkbox']")
                                    .prop(
                                        'checked', false)
                                    .change();
                            });

                            $('#saveBtn').click(function() {
                                var title = $('#title').val();
                                var apellido_p = $('#apellido_p').val();
                                var apellido_m = $('#apellido_m').val();
                                var sexo = $('#sexo').val();
                                var servicio = $('#servicio').val();
                                var promotor = $('#promotor').val();
                                var fecha = date;
                                var hora=$('#time').val();

                                //funcion para sumar 1 hora a la fecha start
                                const z =  new Date(date+'T'+$('#time').val());
                                const padL = (nr, len = 2, chr = `0`) => `${nr}`.padStart(2, chr);
                                var zz=`${padL(z.getHours() + 1)}`+':00';
                                //funcion para sumar 1 hora a la fecha start
                              
                                var tipo_cita = $('#tipo_cita').val();
                                var correo = $('#correo').val();
                                var num_telefono = $('#num_telefono').val();
                                var comentarios = $('#comentarios').val();
                                var start = date+'T'+hora;
                                var end = date+'T'+zz;
                                                               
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
                                    start === '' || end === '' || fecha === '' || hora === '' || hora === 'Seleccione una opción' || tipo_cita ===
                                    '' ||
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
                                    
                                    $.ajax({
                                        url: SITEURL +
                                            "/fullcalenderAjax",
                                        data: {
                                            e: date+'T'+hora,
                                            serv: serv,
                                            type: 'edit2'
                                        },
                                        type: "POST",
                                        success: function(
                                            data) {
                                            
                                            if (data ===
                                                '{"citas":1}') {
                                                Swal.fire({
                                                    icon: 'warning',
                                                    title: 'Woooops!...',
                                                    text: 'La hora seleccionada no esta disponible',
                                                    showConfirmButton: true,
                                                })

                                            } else {
                                                
                                                $.ajax({
                                                    url: SITEURL +
                                                        "/fullcalenderAjax",
                                                    data: {
                                                        title: title,
                                                        start: start,
                                                        end:end,
                                                        fecha: fecha,
                                                        hora: hora,
                                                        apellido_p: apellido_p,
                                                        apellido_m: apellido_m,
                                                        sexo: sexo,
                                                        servicio: servicio,
                                                        promotor: promotor,
                                                        tipo_cita: tipo_cita,
                                                        correo: correo,
                                                        num_telefono: num_telefono,
                                                        comentarios: comentarios,
                                                        type: 'add'
                                                    },
                                                    type: "POST",
                                                    success: function(
                                                        data
                                                    ) {
                                                        Swal.fire({
                                                            icon: 'success',
                                                            title: 'Bien...',
                                                            text: 'Cita creada correctamente!',
                                                            showConfirmButton: true,
                                                        })

                                                        $('#citasRegistro')
                                                            .modal(
                                                                'hide'
                                                            );
                                                        $("#citasRegistro")
                                                            .find(
                                                                "input,textarea"
                                                            )
                                                            .val(
                                                                ""
                                                            );
                                                        $("#citasRegistro")
                                                            .find(
                                                                "select"
                                                            )
                                                            .val(
                                                                "Seleccione una opción"
                                                            );
                                                        $("#citasRegistro input[type='checkbox']")
                                                            .prop(
                                                                'checked',
                                                                false
                                                            )
                                                            .change();
                                                        calendar
                                                            .fullCalendar(
                                                                'renderEvent', {
                                                                    id: data
                                                                        .id,
                                                                    title: title,
                                                                    start: start,
                                                                    end: end,
                                                                    hora: hora,
                                                                    apellido_p: apellido_p,
                                                                    apellido_m: apellido_m,
                                                                    sexo: sexo,
                                                                    servicio: servicio,
                                                                    promotor: promotor,
                                                                    tipo_cita: tipo_cita,
                                                                    correo: correo,
                                                                    num_telefono: num_telefono,
                                                                    comentarios: comentarios,
                                                                    allDay: allDay,

                                                                },
                                                                true
                                                            );

                                                        calendar
                                                            .fullCalendar(
                                                                'unselect'
                                                            );
                                                    }
                                                });
                                            }
                                        }
                                    });
                                }
                            });
                        }
                    }
                });
            },
            /*eventDrop: function(event, delta) {
                var start = $.fullCalendar.formatDate(event.start,
                    "Y-MM-DD HH:m:s");
                var end = $.fullCalendar.formatDate(event.end,
                    "Y-MM-DD HH:m:s");

                $.ajax({
                    url: SITEURL + '/fullcalenderAjax',
                    data: {
                        title: event.title,
                        start: start,
                        end: end,
                        id: event.id,
                        type: 'update'
                    },
                    type: "POST",
                    success: function(response) {
                        displayMessage(
                            "Event Updated Successfully"
                        );
                    }
                });
            },*/

            eventClick: function(event, start, end, allDay) {
                if(serv === "Derechos de la mujer"){
                    $("#servicio2").val("Derechos de la mujer");
                    $("#sexo2").val("Femenino");
                    document.getElementById('sexo2').disabled = true;
                    $("#promotor2").val("Yeli Delfina");
                }else if(serv === "Defensoria juridica"){
                    $("#servicio2").val("Defensoria juridica");
                    $("#promotor2").val("Crisosto Hernandez");
                    $("#tipo_cita2").val("Presencial");
                    document.getElementById('tipo_cita2').disabled = true;    
                }

                $('#citasEdit').modal('toggle');

                $('#cerrarBtn2').click(function() {
                    $('#citasEdit').modal('hide');
                    $("#citasEdit").find("input,textarea")
                        .val("");
                    $("#citasEdit").find("select").val(
                        "Seleccione una opción");
                    $("#citasEdit input[type='checkbox']")
                        .prop(
                            'checked', false).change();
                });

                $('#closeU').click(function() {
                    $('#citasEdit').modal('hide');
                    $("#citasEdit").find("input,textarea")
                        .val("");
                    $("#citasEdit").find("select").val(
                        "Seleccione una opción");
                    $("#citasEdit input[type='checkbox']")
                        .prop(
                            'checked', false).change();
                });

                $('#title2').val(event.title);
                $('#start2').val($.fullCalendar.formatDate(event.start, "DD/MM/YYYY") + " - " + event.hora);
                $('#end2').val(event.end);
                $('#apellido_p2').val(event.apellido_p);
                $('#apellido_m2').val(event.apellido_m);
                $('#sexo2').val(event.sexo);
                $('#servicio2').val(event.servicio);
                $('#promotor2').val(event.promotor);
                $('#tipo_cita2').val(event.tipo_cita);
                $('#correo2').val(event.correo);
                $('#num_telefono2').val(event.num_telefono);
                $('#comentarios2').val(event.comentarios);
                $("#time2").val("Seleccione hora");

                $('#saveBtn2').click(function() {

                    var title = $('#title2').val();
                    var apellido_p = $('#apellido_p2').val();
                    var apellido_m = $('#apellido_m2').val();
                    var sexo = $('#sexo2').val();
                    var servicio = $('#servicio2').val();
                    var promotor = $('#promotor2').val();
                    var fecha = $('#start3').val();                  
                    var hora = $('#time2').val();
                    //funcion para sumar 1 hora a la fecha start
                    const x =  new Date(fecha+'T'+$('#time2').val());
                    const padL = (nr, len = 2, chr = `0`) => `${nr}`.padStart(2, chr);
                    var xx=`${padL(x.getHours() + 1)}`+':00';
                    
                    //funcion para sumar 1 hora a la fecha start
                   
                    var tipo_cita = $('#tipo_cita2').val();
                    var correo = $('#correo2').val();
                    var num_telefono = $('#num_telefono2').val();
                    var comentarios = $('#comentarios2').val();
                    var start = fecha + "T" + hora;
                    var end = fecha + "T" + xx;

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
                        start === '' || end ==='' || fecha === '' || hora === '' || hora === 'Seleccione una opción' || 
                        tipo_cita === '' ||
                        tipo_cita ===
                        'Seleccione una opción' ||
                        correo === '' || num_telefono ===
                        '' ||
                        comentarios === '' || $('#start3').val() === '' || $('#time2')
                        .val() === '' || $('#time2').val() === 'Seleccione hora') {
                        Swal.fire({
                            icon: 'error',
                            title: 'error...',
                            text: 'Rellene los campos faltantes!',
                            showConfirmButton: true,
                        })
                    } else {

                        $.ajax({
                            url: SITEURL + '/fullcalenderAjax',
                            data: {
                                fecha: fecha,
                                id:event.id,
                                serv: serv,
                                type: 'edit3'
                            },
                            type: "POST",
                            success: function(data) {

                                if (data === '{"citas":5}') {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Woooops!...',
                                        text: 'Se ha alcanzado el numero de citas limites para este día',
                                        showConfirmButton: true,
                                    })
                                } else {

                                    $.ajax({
                                        url: SITEURL +
                                            '/fullcalenderAjax',
                                        data: {
                                            start: start,
                                            id:event.id,
                                            serv: serv,
                                            type: 'edit4'
                                        },
                                        type: "POST",
                                        success: function(data) {

                                            if (data ==='{"citas":1}') {
                                                Swal.fire({
                                                    icon: 'warning',
                                                    title: 'Woooops!...',
                                                    text: 'La hora seleccionada no esta disponible',
                                                    showConfirmButton: true,
                                                })
                                            } else {
                                                $.ajax({
                                                    url: SITEURL +
                                                        "/fullcalenderAjax",
                                                    data: {
                                                        title: title,
                                                        start: start,
                                                        end: end,
                                                        fecha: fecha,
                                                        hora: hora,
                                                        id: event
                                                            .id,
                                                        apellido_p: apellido_p,
                                                        apellido_m: apellido_m,
                                                        sexo: sexo,
                                                        servicio: servicio,
                                                        promotor: promotor,
                                                        tipo_cita: tipo_cita,
                                                        correo: correo,
                                                        num_telefono: num_telefono,
                                                        comentarios: comentarios,
                                                        type: 'update'
                                                    },
                                                    type: "POST",
                                                    success: function(
                                                        data
                                                        ) {
                                                        calendar
                                                            .fullCalendar(
                                                                'removeEvents',
                                                                event
                                                                .id
                                                            );
                                                        Swal.fire({
                                                            icon: 'success',
                                                            title: 'Bien...',
                                                            text: 'Cita actualizada correctamente!',
                                                            showConfirmButton: true,
                                                        })
                                                        $('#citasEdit')
                                                            .modal(
                                                                'hide'
                                                                );
                                                        $("#citasEdit")
                                                            .find(
                                                                "input,textarea"
                                                                )
                                                            .val(
                                                                ""
                                                                );
                                                        $("#citasEdit")
                                                            .find(
                                                                "select"
                                                                )
                                                            .val(
                                                                "Seleccione una opción"
                                                                );
                                                        $("#citasEdit input[type='checkbox']")
                                                            .prop(
                                                                'checked',
                                                                false
                                                                )
                                                            .change();
                                                        $(event)
                                                            .show(
                                                                'hide'
                                                                );
                                                        calendar
                                                            .fullCalendar(
                                                                'renderEvent', {
                                                                    id: event
                                                                        .id,
                                                                    title: title,
                                                                    start: start,
                                                                    end: end,
                                                                    fecha: fecha,
                                                                    hora: hora,
                                                                    apellido_p: apellido_p,
                                                                    apellido_m: apellido_m,
                                                                    sexo: sexo,
                                                                    servicio: servicio,
                                                                    promotor: promotor,
                                                                    tipo_cita: tipo_cita,
                                                                    correo: correo,
                                                                    num_telefono: num_telefono,
                                                                    comentarios: comentarios,
                                                                    allDay: allDay,

                                                                },
                                                                true
                                                            );

                                                        calendar
                                                            .fullCalendar(
                                                                'unselect'
                                                            );
                                                    }
                                                });
                                            }

                                        }
                                    });
                                }

                            }
                        });
                    }
                });

                $('#cancelBtn2').click(function() {
                    Swal.fire({
                        title: '¿Estas seguro que quieres cancelar tu cita?',
                        text: "Esta acción no se puede deshacer",
                        icon: 'warning',
                        showCancelButton: true,
                        cancelButtonText: 'No, cancelar',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.ajax({
                                type: "POST",
                                url: SITEURL +
                                    '/fullcalenderAjax',
                                data: {
                                    id: event
                                        .id,
                                    type: 'delete'
                                },
                                success: function(
                                    response
                                ) {
                                    calendar
                                        .fullCalendar(
                                            'removeEvents',
                                            event
                                            .id
                                        );
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Bien...',
                                        text: 'La cita ha sido cancelada correctamente!',
                                        showConfirmButton: true,
                                    })
                                    $('#citasEdit')
                                        .modal(
                                            'hide'
                                        );
                                }
                            })


                        }
                    });
                });
                /*var deleteMsg = confirm("Do you really want to delete?");
                if (deleteMsg) {
                    $.ajax({
                        type: "POST",
                        url: SITEURL + '/fullcalenderAjax',
                        data: {
                            id: event.id,
                            type: 'delete'
                        },
                        success: function(response) {
                            calendar.fullCalendar('removeEvents', event.id);
                            displayMessage("Event Deleted Successfully");
                        }
                    });
                }*/
            },

            selectAllow: function(event) {
                return moment(event.start).utcOffset(false).isSame(
                    moment(event
                        .end)
                    .subtract(1,
                        'second').utcOffset(false), 'day');
            },
        });
        $("#citasRegistro").on("hidden.bs.modal", function() {
            $('#saveBtn').unbind();
        });

        $("#citasEdit").on("hidden.bs.modal", function() {
            $('#saveBtn2').unbind();
        });

        /*------------------------------------------
            --------------------------------------------
            Toastr Success Code
            --------------------------------------------
            --------------------------------------------*/
        function displayMessage(message) {
            toastr.success(message, 'Event');
        }
    });
    </script>

    <!--<script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar;

            initThemeChooser({

                init: function(themeSystem) {

                    /*------------------------------------------
                    --------------------------------------------
                    Get Site URL
                    --------------------------------------------
                    --------------------------------------------*/
                    var SITEURL = "{{ url('/') }}";
                    var sitiourl = (location.href);
                    /*------------------------------------------
                    --------------------------------------------
                    CSRF Token Setup
                    --------------------------------------------
                    --------------------------------------------*/

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    /*------------------------------------------
                    --------------------------------------------
                    FullCalender JS Code
                    --------------------------------------------
                    --------------------------------------------*/

                    calendar = new FullCalendar.Calendar(calendarEl, {
                        themeSystem: themeSystem,
                        buttonText: {
                            today: 'Hoy',
                            month: 'Mes',
                            week: 'Semana',
                            day: 'Dia',

                        },
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                        },
                        events: sitiourl,
                        displayEventTime: false,
                        defaultView: 'month',
                        locale: "es",
                        allDayText: 'todo el dia',
                        initialDate: '2020-09-12',
                        weekNumbers: true,
                        navLinks: true, // can click day/week names to navigate views
                        editable: true,
                        selectable: true,
                        nowIndicator: true,
                        dayMaxEvents: true, // allow "more" link when too many events


                        //CODIGO DEL CALENDARIO TERMINADO
                        /* //////////////////////////////
                        ////////////////////////////////*/

                        eventRender: function(event, element, view) {
                            if (event.allDay === 'true') {
                                event.allDay = true;
                            } else {
                                event.allDay = false;
                            }
                        },
                        selectable: true,
                        selectHelper: true,
                        select: function(start, end, allDay) {
                            /document.getElementById('start').value = event.dateStr;/
                            $('#citasRegistro').modal('toggle');
                            $('#start').val($.fullCalendar.formatDate(start,
                                "YYYY-MM-DD"));

                            $('#cerrarBtn').click(function() {
                                $('#citasRegistro').modal('hide');
                                $("#citasRegistro").find(
                                    "input,textarea").val("");
                                $("#citasRegistro").find("select").val(
                                    "Seleccione una opción");
                                $("#citasRegistro input[type='checkbox']")
                                    .prop(
                                        'checked', false)
                                    .change();
                            });

                            $('#saveBtn').click(function() {
                                var title = $('#title').val();
                                var apellido_p = $('#apellido_p').val();
                                var apellido_m = $('#apellido_m').val();
                                var sexo = $('#sexo').val();
                                var servicio = $('#servicio').val();
                                var promotor = $('#promotor').val();
                                var start = $('#start').val();
                                //var end = $('#end').val();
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
                                    $.ajax({
                                        url: SITEURL +
                                            "/fullcalenderAjax",
                                        data: {
                                            time: time,
                                            title: title,
                                            start: start,

                                            apellido_p: apellido_p,
                                            apellido_m: apellido_m,
                                            sexo: sexo,
                                            servicio: servicio,
                                            promotor: promotor,
                                            tipo_cita: tipo_cita,
                                            correo: correo,
                                            num_telefono: num_telefono,
                                            comentarios: comentarios,
                                            type: 'add'
                                        },
                                        type: "POST",
                                        success: function(
                                            data) {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Bien...',
                                                text: 'Cita creada correctamente!',
                                                showConfirmButton: true,
                                            })

                                            $('#citasRegistro')
                                                .modal(
                                                    'hide');
                                            $("#citasRegistro")
                                                .find(
                                                    "input,textarea"
                                                )
                                                .val(
                                                    "");
                                            $("#citasRegistro")
                                                .find(
                                                    "select"
                                                ).val(
                                                    "Seleccione una opción"
                                                );
                                            $("#citasRegistro input[type='checkbox']")
                                                .prop(
                                                    'checked',
                                                    false)
                                                .change();
                                            calendar
                                                .fullCalendar(
                                                    'renderEvent', {
                                                        id: data
                                                            .id,
                                                        title: title,
                                                        start: start,
                                                        end: end,
                                                        apellido_p: apellido_p,
                                                        apellido_m: apellido_m,
                                                        sexo: sexo,
                                                        servicio: servicio,
                                                        promotor: promotor,
                                                        tipo_cita: tipo_cita,
                                                        correo: correo,
                                                        num_telefono: num_telefono,
                                                        comentarios: comentarios,
                                                        allDay: allDay,

                                                    }, true
                                                );

                                            calendar
                                                .fullCalendar(
                                                    'unselect'
                                                );
                                        }
                                    });
                                }
                            });


                        },

                        /*////////////////////////////////
                        ////////////////////////////// */
                        //CODIGO DEL CALENDARIO TERMINADO


                    });
                    calendar.render();
                },

                change: function(themeSystem) {
                    calendar.setOption('themeSystem', themeSystem);
                }

            });

        });
    </script>-->


    <div id='top' style='display:none'>
        <div class='left' style='display:none'>
            <div id='theme-system-selector' class='selector' style='display:none'>
                Theme System:
                <select>
                    <option value='bootstrap5' selected>Bootstrap 5</option>
                    <option value='bootstrap'>Bootstrap 4</option>
                    <option value='standard'>unthemed</option>
                </select>
            </div>

            <div data-theme-system="bootstrap,bootstrap5" class='selector' style='display:none'>
                Theme Name:
                <select>
                    <option value='litera'>Litera</option>
                </select>
            </div>

            <span id='loading' style='display:none'>loading theme...</span>

        </div>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
@endsection