@extends('layouts.base')

@section('title', 'Vista - Citas')
<!DOCTYPE html>
<html lang="es">

<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

@section('content')

<body>

    <div class="col" style="text-align: right;">
        <a href="{{url('search')}}" role="button" class="btn btn-return btn-light py-2 px-4"
            style="background-color: #dbd7d7;"><img src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
    </div>


    <!--Las Citas del usuario-->
    
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="container-xxl py-5">
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Tus Citas</h4>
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
                <br>
                <div class="row">
                    @foreach($CitasDatos as $rp)
                    @if($rp->correo == Auth::user()->email)
                    @if($rp->servicio == 'Derechos de la mujer')
                    
                    <div class="col-sm-4">
                        <div class="card p-3 mb-4">
                            <div class="row mt-2">
                                <div class="col-md-2">
                                    <div class="user-info">
                                        <div class="user-info__img">
                                            <img src="https://citas.ebajacalifornia.gob.mx/Content/img/calendar.png"
                                                alt="User Img" style="width:40px; height:40px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="user-info__basic">
                                        <h5 class="mb-0">{{$rp->title}} {{$rp->apellido_p}}
                                            {{$rp->apellido_m}}</h5>
                                        <h6 class="card-subtitle text-muted mb-0">{{$rp->sexo}}</h6>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="dropdown open" style="padding-right: 16px;">
                                        <a href="#!" class="px-2" id="triggerId1" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false" style="padding-right: 16px;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="triggerId1">
                                            @can('derechos-edit')
                                            <a class="dropdown-item text-primary"
                                                href="{{ route('citas.edit', $rp->id) }}"><img
                                                    src="{{asset('assets/img/pen.png')}}" class="icons"
                                                    style="width: 16px; height:16px; filter: invert(30%) sepia(97%) saturate(5344%) hue-rotate(215deg) brightness(106%) contrast(100%);">
                                                Editar</a>
                                            @endcan
                                            
                                            <form action=" {{ route('citas.destroy', $rp->id) }}" method="POST"
                                                style="display: inline-block" id="formBorrar" class="formBorrar">
                                                @csrf
                                                @method('DELETE','')
                                                <button class="dropdown-item text-danger" type=" submit"><i
                                                        class="fa fa-trash mr-1"></i> Cancelar cita</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <p class="	mb-0">Servicio:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->servicio}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <p class="	mb-0">Tipo de cita:</p>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <h6 class="mb-0">{{$rp->tipo_cita}}</h6>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <p class="	mb-0" style="padding-top: 4px;">Promotor:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->promotor}}</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center ">
                                        <i class="far fa-envelope text-danger"></i>
                                        <p class="	mb-0">Correo electrónico:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="mailto:{{$rp->correo}}" class="link">{{$rp->correo}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center ">

                                        <img src="{{asset('assets/img/icon_phone.png')}}"
                                            style="width:15px; height:15px; filter: invert(18%) sepia(69%) saturate(2812%) hue-rotate(326deg) brightness(86%) contrast(94%);">
                                        <p class="	mb-0">Telefono:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="tel:{{$rp->num_telefono}}" class="link">{{$rp->num_telefono}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="	mb-0">Comentario:</p>
                                    <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                        placeholder="{{$rp->comentarios}}"></textarea>
                                </div>

                            </div>
                            <br>

                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <h6 class="card-subtitle text-muted mb-0">Fecha y hora:</h6>
                                    <h5 class="mb-0">{{$rp->fecha}} -- {{$rp->hora}}
                                        <small class="ml-1"></small>
                                    </h5>
                                </div>
                                
                                <h6 class="text-primary font-weight-bold">Finalizada</h6>
                            </div>
                        </div>
                    </div>

                    @elseif($rp->servicio == 'Defensoria juridica')
                   
                    <div class="col-sm-4">
                        <div class="card p-3 mb-4">
                            <div class="row mt-2">
                                <div class="col-md-2">
                                    <div class="user-info">
                                        <div class="user-info__img">
                                            <img src="https://citas.ebajacalifornia.gob.mx/Content/img/calendar.png"
                                                alt="User Img" style="width:40px; height:40px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="user-info__basic">
                                        <h5 class="mb-0">{{$rp->title}} {{$rp->apellido_p}}
                                            {{$rp->apellido_m}}</h5>
                                        <h6 class="card-subtitle text-muted mb-0">{{$rp->sexo}}</h6>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="dropdown open" style="padding-right: 16px;">
                                        <a href="#!" class="px-2" id="triggerId1" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false" style="padding-right: 16px;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="triggerId1">
                                            @can('defensoria-edit')
                                            <a class="dropdown-item text-primary"
                                                href="{{ route('citas.edit', $rp->id) }}"><img
                                                    src="{{asset('assets/img/pen.png')}}" class="icons"
                                                    style="width: 16px; height:16px; filter: invert(30%) sepia(97%) saturate(5344%) hue-rotate(215deg) brightness(106%) contrast(100%);">
                                                Editar</a>
                                            @endcan
                                            
                                            <form action=" {{ route('citas.destroy', $rp->id) }}" method="POST"
                                                style="display: inline-block" id="formBorrar" class="formBorrar">
                                                @csrf
                                                @method('DELETE','')
                                                <button class="dropdown-item text-danger" type=" submit"><i
                                                        class="fa fa-trash mr-1"></i> Cancelar cita</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <p class="	mb-0">Servicio:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->servicio}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <p class="	mb-0">Tipo de cita:</p>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <h6 class="mb-0">{{$rp->tipo_cita}}</h6>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <p class="	mb-0" style="padding-top: 4px;">Promotor:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->promotor}}</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center ">
                                        <i class="far fa-envelope text-danger"></i>
                                        <p class="	mb-0">Correo electrónico:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="mailto:{{$rp->correo}}" class="link">{{$rp->correo}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center ">

                                        <img src="{{asset('assets/img/icon_phone.png')}}"
                                            style="width:15px; height:15px; filter: invert(18%) sepia(69%) saturate(2812%) hue-rotate(326deg) brightness(86%) contrast(94%);">
                                        <p class="	mb-0">Telefono:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="tel:{{$rp->num_telefono}}" class="link">{{$rp->num_telefono}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="	mb-0">Comentario:</p>
                                    <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                        placeholder="{{$rp->comentarios}}"></textarea>
                                </div>

                            </div>
                            <br>

                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <h6 class="card-subtitle text-muted mb-0">Fecha y hora:</h6>
                                    <h5 class="mb-0">{{$rp->fecha}} -- {{$rp->hora}}
                                        <small class="ml-1"></small>
                                    </h5>
                                </div>
                                
                                <h6 class="text-primary font-weight-bold">Finalizada</h6>
                            </div>
                        </div>
                    </div>

                    @endif
                    @endif
                    @if(@Auth::user()->hasRole(['PromotorDerechos', 'Admin']))
                    @if($rp->servicio == 'Derechos de la mujer')
                    <div class="col-sm-4">
                        <div class="card p-3 mb-4">
                            <div class="row mt-2">
                                <div class="col-md-2">
                                    <div class="user-info">
                                        <div class="user-info__img">
                                            <img src="https://citas.ebajacalifornia.gob.mx/Content/img/calendar.png"
                                                alt="User Img" style="width:40px; height:40px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="user-info__basic">
                                        <h5 class="mb-0">{{$rp->title}} {{$rp->apellido_p}}
                                            {{$rp->apellido_m}}</h5>
                                        <h6 class="card-subtitle text-muted mb-0">{{$rp->sexo}}</h6>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="dropdown open" style="padding-right: 16px;">
                                        <a href="#!" class="px-2" id="triggerId1" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false" style="padding-right: 16px;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="triggerId1">
                                            @can('derechos-edit')
                                            <a class="dropdown-item text-primary"
                                                href="{{ route('citas.edit', $rp->id) }}"><img
                                                    src="{{asset('assets/img/pen.png')}}" class="icons"
                                                    style="width: 16px; height:16px; filter: invert(30%) sepia(97%) saturate(5344%) hue-rotate(215deg) brightness(106%) contrast(100%);">
                                                Editar</a>
                                            @endcan
                                           
                                            <form action=" {{ route('citas.destroy', $rp->id) }}" method="POST"
                                                style="display: inline-block" id="formBorrar" class="formBorrar">
                                                @csrf
                                                @method('DELETE','')
                                                <button class="dropdown-item text-danger" type=" submit"><i
                                                        class="fa fa-trash mr-1"></i> Cancelar cita</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <p class="	mb-0">Servicio:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->servicio}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <p class="	mb-0">Tipo de cita:</p>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <h6 class="mb-0">{{$rp->tipo_cita}}</h6>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <p class="	mb-0" style="padding-top: 4px;">Promotor:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->promotor}}</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center ">
                                        <i class="far fa-envelope text-danger"></i>
                                        <p class="	mb-0">Correo electrónico:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="mailto:{{$rp->correo}}" class="link">{{$rp->correo}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center ">

                                        <img src="{{asset('assets/img/icon_phone.png')}}"
                                            style="width:15px; height:15px; filter: invert(18%) sepia(69%) saturate(2812%) hue-rotate(326deg) brightness(86%) contrast(94%);">
                                        <p class="	mb-0">Telefono:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="tel:{{$rp->num_telefono}}" class="link">{{$rp->num_telefono}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="	mb-0">Comentario:</p>
                                    <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                        placeholder="{{$rp->comentarios}}"></textarea>
                                </div>

                            </div>
                            <br>

                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <h6 class="card-subtitle text-muted mb-0">Fecha y hora:</h6>
                                    <h5 class="mb-0">{{$rp->fecha}} -- {{$rp->hora}}
                                        <small class="ml-1"></small>
                                    </h5>
                                </div>
                               
                                <h6 class="text-primary font-weight-bold">Finalizada</h6>
                            </div>
                        </div>
                    </div>

                    @endif
                    @endif
                    @if(@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
                    @if($rp->servicio == 'Defensoria juridica')
                   
                    <div class="col-sm-4">
                        <div class="card p-3 mb-4">
                            <div class="row mt-2">
                                <div class="col-md-2">
                                    <div class="user-info">
                                        <div class="user-info__img">
                                            <img src="https://citas.ebajacalifornia.gob.mx/Content/img/calendar.png"
                                                alt="User Img" style="width:40px; height:40px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="user-info__basic">
                                        <h5 class="mb-0">{{$rp->title}} {{$rp->apellido_p}}
                                            {{$rp->apellido_m}}</h5>
                                        <h6 class="card-subtitle text-muted mb-0">{{$rp->sexo}}</h6>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="dropdown open" style="padding-right: 16px;">
                                        <a href="#!" class="px-2" id="triggerId1" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false" style="padding-right: 16px;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="triggerId1">
                                            @can('defensoria-edit')
                                            <a class="dropdown-item text-primary"
                                                href="{{ route('citas.edit', $rp->id) }}"><img
                                                    src="{{asset('assets/img/pen.png')}}" class="icons"
                                                    style="width: 16px; height:16px; filter: invert(30%) sepia(97%) saturate(5344%) hue-rotate(215deg) brightness(106%) contrast(100%);">
                                                Editar</a>
                                            @endcan
                                            
                                            <form action=" {{ route('citas.destroy', $rp->id) }}" method="POST"
                                                style="display: inline-block" id="formBorrar" class="formBorrar">
                                                @csrf
                                                @method('DELETE','')
                                                <button class="dropdown-item text-danger" type=" submit"><i
                                                        class="fa fa-trash mr-1"></i> Cancelar cita</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <p class="	mb-0">Servicio:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->servicio}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <p class="	mb-0">Tipo de cita:</p>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <h6 class="mb-0">{{$rp->tipo_cita}}</h6>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <p class="	mb-0" style="padding-top: 4px;">Promotor:</p>
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <h6 class="mb-0">{{$rp->promotor}}</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr style="margin: 8px;">
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center ">
                                        <i class="far fa-envelope text-danger"></i>
                                        <p class="	mb-0">Correo electrónico:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="mailto:{{$rp->correo}}" class="link">{{$rp->correo}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center ">

                                        <img src="{{asset('assets/img/icon_phone.png')}}"
                                            style="width:15px; height:15px; filter: invert(18%) sepia(69%) saturate(2812%) hue-rotate(326deg) brightness(86%) contrast(94%);">
                                        <p class="	mb-0">Telefono:</p>
                                    </div>
                                    <div class="d-flex align-items-center ">

                                        <div class="">
                                            <a href="tel:{{$rp->num_telefono}}" class="link">{{$rp->num_telefono}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="	mb-0">Comentario:</p>
                                    <textarea name="comentarios" id="comentarios" rows="4" class="form-control"
                                        placeholder="{{$rp->comentarios}}"></textarea>
                                </div>

                            </div>
                            <br>

                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <h6 class="card-subtitle text-muted mb-0">Fecha y hora:</h6>
                                    <h5 class="mb-0">{{$rp->fecha}} -- {{$rp->hora}}
                                        <small class="ml-1"></small>
                                    </h5>
                                </div>
                             
                                <h6 class="text-primary font-weight-bold">Finalizada</h6>
                            </div>
                        </div>
                    </div>

                    @endif
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- FIN de citas del usuario-->

    <!--<div class="row">
        <div class="col">
            <div class="search">
                <input type="search" name="search" id="search"
                    placeholder="Busca algun usuario a traves de su nombre o correo" class="form-control">
            </div>
        </div>
    </div>
    <br>

    <div class="col-sm-4">
        <div class="card p-3 mb-4" id="Content2">
            <div class="row mt-2">
                <div class="col-md-9">
                    <div class="user-info__basic">


                    </div>
                </div>
            </div>
        </div>
    </div>-->

    

   <!-- <script type="text/javascript">
    var SITEURL = "{{ url('/') }}";
   
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        
        $('#search').on('keyup', function() {
            var $value = $(this).val();
           
            $.ajax({

                url:SITEURL+"/search",
                
                data: {
                    'search': $value
                },
                type: 'GET',

                success: function(data) {
                    
                    $('#Content2').html(data);
                }
            });

        });
    });
    </script>-->

    <script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (function() {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.formBorrar')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault()
                    event.stopPropagation()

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
                            this.submit();
                            Swal.fire(
                                'Eliminado!',
                                'Tu cita ha sido cancelada.',
                                'success'
                            )
                        }
                    })

                }, false)
            })
    })()
    </script>




    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>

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
        width: 100%;
        align-self: center;
    }

    .card-header {
        font-size: x-large;
        background-color: #0b231e;
        color: white;
        width: 100%;
    }

    /*-----fin card-----*/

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
</body>

</html>
@endsection