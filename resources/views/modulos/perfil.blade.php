@extends('layouts.base')

@section('title', 'Inicio')


@section('content')
<script src="js/md5.min.js"></script>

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

<div class="container rounded bg-white mt-5 mb-5">
    <div class="row" style="padding:0px;">
        <div class="col-md-3 border-right" style="padding-top:0px">
            <div class="d-flex flex-column align-items-center text-center  "
                style="padding-top:16px; padding-right:16px; padding-left:16px; ">
                <header class="panel-heading">
                    <div class="panel-heading-main">
                        <h3>Imagen de perfil</h3>
                    </div>
                    <div class="panel-heading-utility"></div>
                </header>

                <span class="font-weight-bold"
                    style="padding-top: 10px;"><strong>{{ Auth::user()->name }}</strong></span>
                <span class="text-black-50">{{Auth::user()->getRoleNames()}}</span>
                <form action="{{ route('perfil.update', Auth::user()->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!---IMAGENES SI ACCEPTA-->
                    <div class="form-group col-sm-6">

                        <div class='flex items-center justify-center w-full'>
                            <label
                                class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                                <div class='flex flex-col items-center justify-center '>
                                    <a>
                                        <img id="guardarAvatar" class="rounded-circle "
                                            style="margin-top:0px; width: 150px; height: 150px;"
                                            src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}">
                                    </a>
                                    <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>
                                        Seleccione la imagen</p>
                                </div>
                                <input type="file" class="form-control" name="avatar" id="avatar" accept="image/*"
                                    style="display:none;" />
                            </label>
                        </div>
                        @error('avatar')
                        <div class="alert alert-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>
                    <!--FIN IMAGEN-->

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Guardar</button>


                    </div>
                </form>
            </div>
            <hr>
            <ul class="navbar-nav mr-auto">
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" style="color: black;">
                        <img src="{{asset('assets/img/iconseguimiento.png')}}"
                            style=" margin-right:28px; width: 16.5px; height: 16.5px; filter: invert(42%) sepia(88%) saturate(1781%) hue-rotate(201deg) brightness(99%) contrast(93%);">

                        Seguimiento

                    </a>
                    <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                        <a href="{{ url('/modulos/derechos') }}" class="dropdown-item">Derechos de la mujer indigena y
                            afromexicana</a>
                        <a href="{{ url('/modulos/fomento') }}" class="dropdown-item">Fomento económico y medio
                            ambiente</a>
                        <a href="{{ url('/cultura') }}" class="dropdown-item">Manifestaciones culturales</a>
                        <a href="{{ url('/medicina') }}" class="dropdown-item">Medicina tradicional</a>
                        <a href="{{ route('defensoria_div_public.index') }}" class="dropdown-item">Defensoria
                            jurídica</a>
                        <a href="{{ url('/modulos/probipi') }}" class="dropdown-item">PAEI</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('citas.index') }}" style="color: black; padding: 0px;">

                        <img src="{{asset('assets/img/iconocita.png')}}"
                            style="margin-right:28px;  width: 16.5px; height: 16.5px; filter: invert(42%) sepia(88%) saturate(1781%) hue-rotate(201deg) brightness(99%) contrast(93%);">
                        Citas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#" style="color: black;">
                        <img src="{{asset('assets/img/iconnotificacion.png')}}"
                            style="  width: 16.5px; height: 16.5px; filter: invert(42%) sepia(88%) saturate(1781%) hue-rotate(201deg) brightness(99%) contrast(93%);">
                        <span class="badge badge-success" style="color:red; padding: 4.2px 4.8px">22</span>
                        Notificaciones
                    </a>
                </li>
                <li class="nav-item">

                    <a class="nav-link" href="{{url('/chat')}}" style="color: black; padding: 0px;">

                        <img src="{{asset('assets/img/iconmensaje.png')}}"
                            style="  width: 16.5px; height: 16.5px; filter: invert(42%) sepia(88%) saturate(1781%) hue-rotate(201deg) brightness(99%) contrast(93%);">
                        <span class="badge badge-success" style="color:red; padding: 4.2px 4.8px">11</span>
                        Mensajes
                    </a>
                </li>
            </ul>
        </div>

        <div class="col-md-5 border-right" style="padding:0px 16px">
            <div class="p-3 " style="padding:0px 16px">
                <header class="panel-heading">
                    <div class="panel-heading-main">
                        <h3>Información </h3>
                    </div>
                    <div class="panel-heading-utility"></div>
                </header>
                <form method="post" action="{{ route('perfil.update', Auth::user()->id) }}" class="formConfirmarCambios"
                    id="formConfirmarCambios">
                    @csrf
                    @method('PUT')
                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Nombre</label>
                            <input id="name" type="text" class="form-control" name="name" placeholder="Ingresa nombre"
                                value="{{ Auth::user()->name }}" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6"><label class="labels">Apellido paterno</label>
                            <input id="apellido_p" type="text" class="form-control" name="apellido_p"
                                placeholder="Ingresa apellido paterno" value="{{ Auth::user()->apellido_p}}" required>
                        </div>
                        <div class="col-md-6"><label class="labels">Apellido materno</label>
                            <input type="text" class="form-control" name="apellido_m" id="apellido_m"
                                value="{{ Auth::user()->apellido_m }}" placeholder="Ingresa apellido materno" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Correo electrónico</label>
                            <input class="form-control @error('email') is-invalid @enderror" name="email" id="email"
                                placeholder="Ingresa tu correo electrónico" value="{{ Auth::user()->email}}" required>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-md-12"><label class="labels">Numero de telefono</label>
                            <input type="text" class="form-control" name="numero_t" id="numero_t"
                                placeholder="Ingresa tu numero de telefono" value="{{ Auth::user()->numero_t}}"
                                required>
                        </div>
                        <div class="col-md-12"><label class="labels">Curp</label>
                            <input type="text" class="form-control" name="curp" id="curp" placeholder="Ingresa tu curp"
                                value="{{ Auth::user()->curp}}" required>
                        </div>
                        @can('dashboard')
                        <div class="col-md-12"><label class="labels">Dirección</label>
                            <input type="text" class="form-control" name="direccion" id="direccion"
                                placeholder="Ingresa tu direccion" value="{{ Auth::user()->direccion}}" required>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6"><label class="labels">RFC</label>
                                <input type="text" class="form-control" placeholder="Ingresa tu rfc" name="rfc" id="rfc"
                                    value="{{ Auth::user()->rfc}}" required>
                            </div>
                            <div class="col-md-6"><label class="labels">Cargo</label>
                                <input type="text" class="form-control" placeholder="Ingresa tu cargo" name="cargo"
                                    id="cargo" value="{{ Auth::user()->cargo}}" required>
                            </div>
                        </div>
                        @endcan
                    </div>
                    <br>
                    <div class="col-lg-12">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Confirmar cambios</button>
                        </div>
                    </div>

                </form>
                <br>

                <header class="panel-heading">
                    <div class="panel-heading-main">
                        <h3>Contraseña</h3>
                    </div>
                    <div class="panel-heading-utility"></div>
                </header>

                <form method="post" action="{{ route('perfil.update', Auth::user()->id) }}" class="formCambiarContraseña"
                    style="padding-top:0px;">
                    @csrf
                    @method('PUT')
                    <!--Inputs ocultos para funcionalidad-->
                    <div class="row mb-3" style="padding-top: 0px;">
                        <div class="col-md-6" style="padding-top: 0px;">
                            <input id="email" type="email" class="form-control " name="email"
                                value="{{ Auth::user()->email }}" style="display:none; padding-top: 0px;">

                            <input type="password" class="form-control" name="" autocomplete="current-password" id=""
                                style="display:none; padding-top: 0px;">
                        </div>
                    </div>
                    <!--FIN Inputs ocultos para funcionalidad-->

                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Contraseña actual</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" required autocomplete="current-password" id="password"
                                placeholder="Ingresa tu contraseña actual" value="">
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror

                            <!--
                            <input name="" type="text" class="form-control " id="oldPasswordFake"
                                placeholder="Ingresa tu contraseña actual" value="{{Auth::user()->password}}" required>

                            <input name="" type="text" class="form-control " id="oldPasswordFake2" placeholder=""
                                value="">
                            -->

                        </div>
                    </div>


                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Nueva contraseña</label>
                            <input type="password" name="NuevaContraseña"
                                class="form-control @error('NuevaContraseña') is-invalid @enderror"
                                placeholder="(Al menos 8 caracteres)" required>

                            @error('NuevaContraseña')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Confirmar contraseña</label>
                            <input name="ConfirmarContraseña" type="password" class="form-control"
                                placeholder="(Al menos 8 caracteres)" required>
                        </div>
                    </div>

                    <br>
                    <div class="col-lg-12">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Cambiar contraseña</button>
                        </div>
                    </div>
                </form>
                <!--
                {!! Form::model(Auth::user()->password, ['method' => 'PATCH','route' => ['perfil.update',
                Auth::user()->id]]) !!}
                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12">

                        <div class="card ">
                            <div class="card-body ">
                                <div class="row">

                                    <div class="col">
                                        <div class="col-xs-12 col-sm-12 col-md-12">
                                            <div class="form-group">
                                                <strong>Contraseña:</strong>
                                                {!! Form::password('password', array('placeholder' =>
                                                'Contraseña','class' => 'form-control')) !!}
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-12 col-md-12">
                                            <div class="form-group">
                                                <strong>Confirmar contraseña:</strong>
                                                {!! Form::password('confirm-password', array('placeholder' => 'Confirmar
                                                contraseña','class' => 'form-control')) !!}
                                            </div>
                                        </div>

                                    </div>

                                </div>




                            </div>
                        </div>
                    </div>

                </div>
                <br>
                <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <button type="submit" class=" btn btn-confirm rounded-pill py-2 px-4"><img
                            src="{{asset('assets/img/confirm.png')}}" class="icons">Confirmar cambios</button>
                </div>
            </div>
                {!! Form::close() !!}
-->
            </div>
        </div>
        <div class="col-md-4 border-right">
            <div class="p-3">

                <div id="emails-subs-panel">
                    <div class="panel panel-default">
                        <header class="panel-heading">
                            <div class="panel-heading-main">
                                <h3>Funciones de tu correo </h3>
                            </div>
                            <div class="panel-heading-utility"></div>
                        </header>
                        <main class="panel-body  section-email-subs">
                            <div style="padding-top: 7px;">
                                <p style="text-align: justify;"><label><input type="checkbox"
                                            checked=""><strong>Ayuda!</strong></label> Te permite
                                    ingresar al sitio web y poder recibir los servicios que tenemos para ofrecerte.</p>
                                <p style="text-align: justify;"><label><input type="checkbox"
                                            checked=""><strong>Notificaciones!</strong></label> Recibe
                                    notificaciones y noticias sobre nuestros servicios o novedades que tengamos que
                                    informarte.</p>
                                <p style="text-align: justify;"><label><input type="checkbox" checked=""><strong>
                                            seguimiento!</strong></label> Te permite
                                    llevar un seguimieto con algunos de los servicios del INPI.</p>
                            </div>
                        </main>
                    </div>
                </div>
                <br>
                <div id="elit-accounts-panel-delete-account">
                    <div class="panel panel-danger">
                        <header class="panel-heading">
                            <div class="panel-heading-main">
                                <h3>Borrar cuenta</h3>
                            </div>
                            <div class="panel-heading-utility"></div>
                        </header>
                        <main class="panel-body">
                            <p style="text-align: justify;">Puedes borrar tu cuenta en cualquier momento que lo desees.
                                Si haces esto:<br>
                            <ul>
                                <li style="text-align: justify;">Tu perfil sera eliminado completamente.</li>
                                <li style="text-align: justify;">Si tienes citas pendientes registradas, todas seran
                                    canceladas.</li>
                                <li style="text-align: justify;">Cualquier seguimiento que tengas en nuestros servicios
                                    sera cancelado.</li>
                                <li style="text-align: justify;">Tus conversaciones en el chat seran eliminadas.</li>
                            </ul>
                            </p>
                        </main>

                        <div class="">

                            <form class="formBorrar" id="formBorrar"
                                action="{{ route('perfil.destroy', Auth::user()->id) }}" method="post"
                                style="display: inline-block">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger " type="submit"
                                    style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">Borrar</button>
                            </form>
                            <!--
                                {!! Form::open(['method' => 'DELETE','route' => ['perfil.destroy',
                                Auth::user()->id],'style'=>'display:inline']) !!}
                                {!! Form::submit('Borrar', ['class' => 'btn btn-delete rounded-pill py-2 px-4 ']) !!}
                                {!! Form::close() !!}
                                -->

                        </div>

                    </div>
                </div>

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
                                    title: '¿Estas seguro?',
                                    text: "Esta acción no se puede deshacer",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    cancelButtonText: 'No, cancelar',
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Si, borrar'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.submit();
                                        Swal.fire(
                                            'Eliminado!',
                                            'Tu registro ha sido eliminado.',
                                            'success'
                                        )
                                    }
                                })

                            }, false)
                        })
                })()
                </script>

                <script>
                // Example starter JavaScript for disabling form submissions if there are invalid fields
                (function() {
                    'use strict'

                    // Fetch all the forms we want to apply custom Bootstrap validation styles to
                    var forms = document.querySelectorAll('.formConfirmarCambios')

                    // Loop over them and prevent submission
                    Array.prototype.slice.call(forms)
                        .forEach(function(form) {
                            form.addEventListener('submit', function(event) {
                                event.preventDefault()
                                event.stopPropagation()

                                Swal.fire({
                                    title: '¿Estas seguro?',
                                    text: "Esta acción puede afectar algunos de los servicios que estes recibiendo actualmente por el INPI",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    cancelButtonText: 'No, cancelar',
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Si, cambiar contraseña'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.submit();

                                    }
                                })

                            }, false)
                        })
                })()
                </script>


                <script>
                // Example starter JavaScript for disabling form submissions if there are invalid fields
                (function() {
                    'use strict'

                    // Fetch all the forms we want to apply custom Bootstrap validation styles to
                    var forms = document.querySelectorAll('.formCambiarContraseña')

                    // Loop over them and prevent submission
                    Array.prototype.slice.call(forms)
                        .forEach(function(form) {
                            form.addEventListener('submit', function(event) {
                                event.preventDefault()
                                event.stopPropagation()

                                Swal.fire({
                                    title: '¿Estas seguro?',
                                    text: "Recuerda aprenderte tu nueva contraseña",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    cancelButtonText: 'No, cancelar',
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Si, confirmar cambios'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.submit();

                                    }
                                })

                            }, false)
                        })
                })()
                </script>

            </div>
        </div>
    </div>
</div>
</div>
</div>

<!--SSScrippt dee imagen-->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script>
$(document).ready(function(e) {
    $('#avatar').change(function() {
        let reader = new FileReader();
        reader.onload = (e) => {
            $('#guardarAvatar').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!--
<style>
    .panel-default>.panel-heading {
        color: #282828;
        background-color: #fff;
        border-top-color: #282828;
        border-bottom-color: #088488;
    }

    .panel-heading {
        flex: 1 1 auto;
        display: flex;
        padding: 10px 0 0 0;
        border-top: 4px solid #282828;
        border-bottom: 1px solid #bdbebe;
    }

    .panel-heading .panel-heading-main {
        display: flex;
        flex-flow: row wrap;
        justify-content: space-between;
        flex: 1;
    }

    .panel-danger {
        border-color: #ff7f7e;
    }

    .panel {
        margin-bottom: 20px;
        background-color: #fff;
        border: 1px solid #bdbebe;
        -webkit-box-shadow: 0 4px 7px 0 #b3bebe;
        box-shadow: 0 4px 7px 0 #b3bebe;
    }

    .panel-body {
        padding: 10px 10px;
    }

    .panel-footer {
        padding: 10px 0 0;
        background-color: #f5f5f5;
        border-top: 1px solid #bdbebe;
        border-bottom-right-radius: 3px;
        border-bottom-left-radius: 3px;
    }

    .panel-heading,
    .panel-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
    }

    .panel-footer .panel-footer-actions {
        margin: -10px 10px 10px auto;
        padding-left: 10px;
    }

    .pull-right {
        float: right !important;
    }

    .btn-danger {
        color: #282828;
        background-color: #ff7f7e;
    }

    .btn [class^="icon-"]:first-child {
        margin-right: 5px;
    }

    .btn [class^="icon-"] {
        display: inline-block;
        margin: 0;
        font-weight: 600;
    }

    [class^="icon-"],
    [class*=" icon-"],
    [class*=" glyphicon-"] {
        font-family: 'icomoon' !important;
        speak: none;
        font-style: normal;
        font-weight: normal;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
</style>
-->
@endsection