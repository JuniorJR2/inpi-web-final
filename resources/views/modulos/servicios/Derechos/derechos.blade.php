@extends('layouts.base')

@section('title', 'Derechos de la mujer')

@section('content')

<br>
<!--<section class="py-7" id="activities">-->
<div class="container">
    <div class="row g-0">
        <div class="col-lg-4 order-1"><img class="w-100 mt-5 mt-lg-0" src="{{asset('assets/img/mujerindigena4.jpg')}}"
                height="880" alt="..."></div>
        <div class="col-lg-8">
            <div class="row h-100">
                <div class="col-12"><img class="w-100" src="{{asset('assets/img/mujerindigena3.jpg')}}" width="383"
                        alt="...">
                    <div class="py-4">
                        <h6 class="section-title bg-white text-start text-primary pe-3">Acerca del departamento</h6>
                        <h1 class="display-6 mb-4">Derechos de la mujer indigena y afromexicana en el <span
                                class="text-primary">INPI de Nacajuca</span></h1>
                        <p>El INPI promueve el ejercicio efectivo de los derechos humanos, económicos, culturales; el
                            acceso a la salud y a una vida libre de violencia a las mujeres indígenas y afromexicanas.
                        </p>
                        <div class="d-flex align-items-center mb-4 pb-2">
                            <img class="flex-shrink-0 rounded-circle" src="{{asset('assets/img/mujerindigena2.jpg')}}"
                                alt="" style="width: 50px; height: 50px;">
                            <div class="ps-4">
                                <h6>Yeli Delfina</h6>
                                <small>Promotora</small>
                            </div>
                        </div>
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="">Leer mas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- end of .container-->
<!--</section>-->


<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h6 class="section-title bg-white text-center text-primary px-3">Actividades</h6>
            <h1 class="display-6 mb-4">Seleccione lo que quiere hacer...</h1>
        </div>
        <div class="row g-4">
            @if (Route::has('login'))
            @auth
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="">
                    <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/seguimientos.png')}}" alt="">
                    <h4 class="mb-0">Seguimiento</h4>
                </a>
            </div>
            @else
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('login') }}">
                    <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/seguimientos.png')}}" alt="">
                    <h4 class="mb-0">Seguimiento</h4>
                </a>
            </div>
            @endauth
            @endif

            @if (Route::has('login'))
            @auth
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{route('citas.create')}}">
                    <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/citas.png')}}" alt="">
                    <h4 class="mb-0">Citas</h4>
                </a>
            </div>
            @else
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('login') }}">
                    <img width="200px" heigth="200px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/citas.png')}}" alt="">
                    <h4 class="mb-0">Citas</h4>
                </a>
            </div>
            @endauth
            @endif

            @if (Route::has('login'))
            @auth
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{url('/chat')}}">
                    <img width="170px" heigth="170px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/chat.png')}}" alt="">
                    <h4 class="mb-0">Chat</h4>
                </a>
            </div>
            @else
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ route('login') }}">
                    <img width="170px" heigth="170px" class="img-fluid rounded mb-4"
                        src="{{asset('assets/img/chat.png')}}" alt="">
                    <h4 class="mb-0">Chat</h4>
                </a>
            </div>
            @endauth
            @endif
        </div>
    </div>
</div>
<!-- Service End -->

<!-- Preguntas frecuentes -->
<section class="">
    <div class="container-xxl py-5">
        <div class="row">
            <div class="col-12">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h6 class="section-title bg-white text-center text-primary px-3">PYR</h6>
                    <h1 class="display-6 mb-4">Preguntas más frecuentes</h1>
                    <p class="wow fadeInUp" data-wow-delay=".6s"
                        style="visibility: visible; animation-delay: 0.6s; animation-name: fadeInUp;">En esta sección se
                        busca resolver las dudas mas frecuentes que la gente puede tener con respecto al servicio de
                        derechos de la mujer indigena y afromexicana.</p>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12 col-12">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                <span class="title">¿Principales funciones del servicio?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p><strong>Promueve</strong> el ejercicio efectivo de los derechos de las mujeres
                                    indígenas y afromexicanas, a traves de la <strong>prevención de la violencia de
                                        género y derechos sexuales y reproductivos</strong>,además de <strong>brindar
                                        asesorías y acompañamiento</strong> a situaciones de violación de derechos de
                                    las mujeres.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                <span class="title">¿Cuanto tiempo dura una asesoría con la psicóloga?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry
                                    richardson ad squid. 3 wolf moon officia aute. non cupidatat skateboard dolor
                                    brunch. Foosd truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor,
                                    sunt alqua put a bird on it squid single-origin coffee nulla assumenda
                                    shoreditch et. Nihil anim ke ffiyeh helvetica, craft beer labore wes anderson
                                    cred nesciunt sapiente ea proident.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <span class="title">¿Qué necesito para agendar una cita con la psicóloga?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p><strong>Ingresar</strong> al apartado de citas presionando el boton de
                                    <strong>Citas</strong> para lo cual tienes que haber iniciado sesion en el sitio
                                    web, una vez allí lee atentamente "<strong>INFORMACION PARA REGISTRAR TU
                                        CITA</strong>" y rellena el formulario segun sea tu caso.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <span class="title">¿Cuál es el costo de una asesoría con la psicóloga?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Las asesorias con la psicóloga no tienen <strong>ningun costo</strong>.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <span class="title">¿Cómo hago para registrar un proyecto sobre este servicio?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Debe ser un proyecto sobre el tema de violencia de género o violencia intrafamiliar,
                                    y debe acudir con la solicitud de su proyecto al INPI para su posterior revisión o
                                    contactar con el instituto a través de los números o correo electrónico
                                    correspondiente.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12 xs-margin">
                <div class="accordion" id="accordionExample2">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading11">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                <span class="title">¿Qué tan efectivas son las asesorías virtuales con la psicóloga en
                                    comparacion con las asesorias fisicas?</span><i class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse11" class="accordion-collapse collapse" aria-labelledby="heading11"
                            data-bs-parent="#accordionExample2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam consectetur sit
                                    amet ante nec vulputate. Nulla aliquam, justo auctor consequat tincidunt, arcu
                                    erat mattis lorem.</p>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam consectetur sit
                                    amet ante nec vulputate.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading22">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse22" aria-expanded="false" aria-controls="collapse22">
                                <span class="title">¿Puede un hombre reservar cita con la psicóloga?</span><i
                                    class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse22" class="accordion-collapse collapse" aria-labelledby="heading22"
                            data-bs-parent="#accordionExample2">
                            <div class="accordion-body">
                                <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry
                                    richardson ad squid. 3 wolf moon officia aute. non cupidatat skateboard dolor
                                    brunch. Foosd truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor,
                                    sunt alqua put a bird on it squid single-origin coffee nulla assumenda
                                    shoreditch et. Nihil anim ke ffiyeh helvetica, craft beer labore wes anderson
                                    cred nesciunt sapiente ea proident.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading33">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse33" aria-expanded="false" aria-controls="collapse33">
                                <span class="title">¿Qué tan beneficioso es acudir a una asesoría con la
                                    psicóloga?</span><i class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse33" class="accordion-collapse collapse" aria-labelledby="heading33"
                            data-bs-parent="#accordionExample2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita,
                                    repellendus est nemo cum quibusdam optio, voluptate hic a tempora facere, nihil
                                    non itaque alias similique quas quam odit consequatur.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading44">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse44" aria-expanded="false" aria-controls="collapse44">
                                <span class="title">¿Qué se realiza en una asesoría?</span><i class="lni lni-plus"></i>
                            </button>
                        </h2>
                        <div id="collapse44" class="accordion-collapse collapse" aria-labelledby="heading44"
                            data-bs-parent="#accordionExample2">
                            <div class="accordion-body">
                                <p>Se brinda información y ayuda en cuanto al caso de cada persona y se les dice a qué
                                    instancia debería de recurrir.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FIn de Preguntas frecuentes -->

<br>
<div class="container-fluid">
    <div class=" text-center mb-4 pb-2 ">
        <h2 class="display-6 mb-4">¿Aún sigues con dudas?</h2>
        <p class="para-desc mx-auto text-muted mb-0">Contacta con nosotros mediante los numeros de atencion o el
            correo
            electrónico, te resolveremos cualquier duda que tengas respecto a la institucion.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="row">
                <div class="col-md-6 mt-4 pt-2">
                    <div class="card border-0 text-center d-flex align-items-center justify-content-end">
                        <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                            <i class="fa fa-phone text-danger"></i>
                        </div>

                        <div class="card-body p-0 mt-4">
                            <h5>Numero de telefono</h5>
                            <p class="text-muted">Marca a cualquiera de los numeros siguientes y atenderemos tus
                                dudas
                            </p>
                            <a href="tel:914 337 81 63" class="link">914 337 81 63 </a>
                            <br>
                            <a href="tel:914 104 03 26" class="link">914 104 03 26</a>
                        </div>
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-6 mt-4 pt-2">
                    <div class="card border-0 text-center d-flex align-items-center justify-content-end">
                        <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                            <i class="far fa-envelope text-danger"></i>
                        </div>

                        <div class="card-body p-0 mt-4">
                            <h5>Correo electrónico</h5>
                            <p class="text-muted">Mandas tus dudas y ponte en contacto con nosotros a traves de
                                nuestro
                                correo electrónico
                            </p>
                            <a href="mailto:jbermudez@inpi.gob.mx" class="link">jbermudez@inpi.gob.mx</a>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class="card border-0 text-center d-flex align-items-center justify-content-end">
        <a class="btn btn-primary rounded-pill py-3 px-5 " href="{{ url('servidor/create') }}">Contactanos</a>
    </div>
</div>

<!--Project start-->
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="container-xxl py-5">
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Proyectos</h4>
                <br>
                <!--Divulgacion, seccion de eventos-->
                <div class="row">

                    <div class="col-sm-6">
                        <div class="card">
                            <img width=" 250" height="300"
                                src="https://cloudfront-us-east-1.images.arcpublishing.com/eluniverso/LNXUZOXCAFEL5LHUISAXVOCZPE.jpg"
                                class="card-img-top" alt="Archivo">
                            <div class="card-body">

                                <h5 class="card-title">Proyecto contra violencia de genero</h5>
                                <p class="card-text">Atretevete y denuncia cualquier situación de este tipo que conozcas
                                </p>

                                <a href="#" class="btn btn-warning">Leer más</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card">
                            <img width=" 250" height="300"
                                src="https://rtvc-assets-radionica3.s3.amazonaws.com/s3fs-public/field/image/article/front-cpva.jpg"
                                class="card-img-top" alt="Archivo">
                            <div class="card-body">

                                <h5 class="card-title">Proyecto contra violencia intrafamiliar</h5>
                                <p class="card-text">Atretevete y denuncia cualquier situación de este tipo que conozcas
                                </p>

                                <a href="#" class="btn btn-warning">Leer más</a>
                            </div>
                        </div>
                    </div>
                    <br>

                </div>
                <!-- fin Divulgacion, seccion de eventos-->
            </div>
        </div>
    </div>
</div>
<!-- FIN project start-->

<!--Article start-->
<!--
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="container-xxl py-5">
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Articulos</h4>
                <br>
               
                <div class="row">

                    <div class="col-sm-6">
                        <div class="card">
                            <img width=" 250" height="300" src="https://i.ytimg.com/vi/-7BaLIuOpWY/maxresdefault.jpg"
                                class="card-img-top" alt="Archivo">
                            <div class="card-body">

                                <h5 class="card-title">Tipos de violencia</h5>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas
                                    expedita</p>

                                <a href="#" class="btn btn-warning">Leer más</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card">
                            <img width=" 250" height="300"
                                src="https://genotipia.com/wp-content/uploads/2020/02/Enfermedades-raras-instituciones.png"
                                class="card-img-top" alt="Archivo">
                            <div class="card-body">

                                <h5 class="card-title">Instituciones a las cuales acudir</h5>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas
                                    expedita</p>

                                <a href="#" class="btn btn-warning">Leer más</a>
                            </div>
                        </div>
                    </div>
                    <br>

                </div>
              
            </div>
        </div>
    </div>
</div> 
-->
<!-- FIN Article start-->

<!-- Project Start -->

<div class="container-xxl py-5">
    <div class="container">
        <div>
            <h4 class="section-title bg-white text-start pe-3">Últimos articulos</h4>

        </div>

        <br>
        <div class="owl-carousel project-carousel wow fadeInUp" data-wow-delay="0.2s">
            <div class="project-item border rounded h-100 p-4" data-dot="01">
                <div class="position-relative mb-4">
                    <img class="img-fluid rounded" style="width:250px;height:200px;"
                        src="https://i.ytimg.com/vi/-7BaLIuOpWY/maxresdefault.jpg" class="card-img-top">
                    <a href="#" data-lightbox="project"><i class="fa fa-eye fa-2x"></i></a>
                </div>
                <h6>Tipos de violencia</h6>
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita</span>
                <a href="#"></a>
            </div>
            <div class="project-item border rounded h-100 p-4" data-dot="02">
                <div class="position-relative mb-4">
                    <img class="img-fluid rounded" style="width:250px;height:200px;"
                        src="https://genotipia.com/wp-content/uploads/2020/02/Enfermedades-raras-instituciones.png"
                        alt="">
                    <a href="{{ asset('assets/img/project-2.jpg') }}" data-lightbox="project"><i
                            class="fa fa-eye fa-2x"></i></a>
                </div>
                <h6>Instituciones a las cuales acudir</h6>
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita</span>
                <a href="#"></a>
            </div>
            <div class="project-item border rounded h-100 p-4" data-dot="03">
                <div class="position-relative mb-4">
                    <img class="img-fluid rounded" style="width:250px;height:200px;"
                        src="https://www.gob.mx/cms/uploads/article/main_image/78462/empoderamiento-mujeres.jpg" alt="">
                    <a href="{{ asset('assets/img/project-2.jpg') }}" data-lightbox="project"><i
                            class="fa fa-eye fa-2x"></i></a>
                </div>
                <h6>Titulo 3</h6>
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita</span>
                <a href="#"></a>
            </div>
            <div class="project-item border rounded h-100 p-4" data-dot="04">
                <div class="position-relative mb-4">
                    <img class="img-fluid rounded" style="width:250px;height:200px;"
                        src="https://www.elviejotopo.com/wp-content/uploads/2019/03/womenday1.jpg" alt="">
                    <a href="{{ asset('assets/img/project-4.jpg') }}" data-lightbox="project"><i
                            class="fa fa-eye fa-2x"></i></a>
                </div>
                <h6>Titulo 4</h6>
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita</span>
                <a href="#"></a>
            </div>
            <div class="project-item border rounded h-100 p-4" data-dot="05">
                <div class="position-relative mb-4">
                    <img class="img-fluid rounded" style="width:250px;height:200px;"
                        src="https://pruebagratisdevih.co/wp-content/uploads/2022/03/2022_iwd_fb_cover_esp.png" alt="">
                    <a href="{{ asset('assets/img/project-5.jpg') }}" data-lightbox="project"><i
                            class="fa fa-eye fa-2x"></i></a>
                </div>
                <h6>Titulo 5</h6>
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas expedita</span>
                <a href="#"></a>
            </div>

        </div>
        <br>
        <div class="card border-0 text-center d-flex align-items-center justify-content-end">
            <a class="btn btn-primary rounded-pill py-3 px-5 " href="#">Ver más...</a>
        </div>

    </div>
</div>

<!-- Project End -->

<!--PUBLICACIONES RECIENTES-->
<!--
<div class="container-fluid">
<div class="row" > 
    <div class="marquee-padding">
        <div class="post-list main-post-list">
        <div class="marque-float-left">
        <div class="right_arrow"></div>
        <div class="titulo-pub">
        <small>Publicaciones Recientes</small>
        </div>
        </div>
        <div>
        <div class="container-marque">
        <div id="headlines">
        <div class="marquee">
        <div class="marque-news">
        <button class="btn btn-primary btn-xs active btn-new" type="button">Nuevo</button>
        <div class="date-marque"><i class="far fa-calendar-alt"></i><small>2022-07-07 12:04:00 -0500</small>
        </div>
        <div class="format-paragraph">
        <a href="/inpi/articulos/se-construye-historico-plan-de-justicia-del-pueblo-seri-para-garantizar-su-bienestar-comun" title="Se con">
        Se construye histórico Plan de Justicia del Pueblo Seri para garantizar su bienestar común.
        </a>
        </div>
        </div>
        <div class="marque-news">
        <button class="btn btn-primary btn-xs active btn-new" type="button">Nuevo</button>
        <div class="date-marque"><i class="far fa-calendar-alt"></i><small>2022-07-05 11:08:00 -0500</small>
        </div>
        <div class="format-paragraph">
        <a href="/inpi/articulos/norte-y-sur-tradiciones-de-los-tepehuanos-historias-que-te-acercan-a-conocer-estos-dos-pueblos-del-norte-de-mexico" title="Norte ">
        Norte y Sur: Tradiciones de los Tepehuanos. Historias que te acercan a conocer estos dos pueblos del norte de México.
        </a>
        </div>
        </div>
        <div class="marque-news">
        <button class="btn btn-primary btn-xs active btn-new" type="button">Nuevo</button>
        <div class="date-marque"><i class="far fa-calendar-alt"></i><small>2022-07-04 09:32:00 -0500</small>
        </div>
        <div class="format-paragraph">
        <a href="/inpi/articulos/inpi-condena-racismo-contra-el-nino-otomi-juan-pablo-atacado-por-sus-companeros-en-queretaro" title="INPI c">
        INPI condena racismo contra el niño otomí Juan Pablo, atacado por sus compañeros en Querétaro.
        </a>
        </div>
        </div>
        <div class="marque-news">
        <button class="btn btn-primary btn-xs active btn-new" type="button">Nuevo</button>
        <div class="date-marque"><i class="far fa-calendar-alt"></i><small>2022-06-30 19:45:00 -0500</small>
        </div>
        <div class="format-paragraph">
        <a href="/inpi/articulos/plan-de-justicia-wixarica-o-dam-y-nayeri-instrumento-para-la-unidad-y-la-reconciliacion-306753" title="Plan d">
        Plan de Justicia Wixárica, O’dam y Nayeri, instrumento para la unidad y la reconciliación.
        </a>
        </div>
        </div>
        <div class="marque-news">
        <button class="btn btn-primary btn-xs active btn-new" type="button">Nuevo</button>
        <div class="date-marque"><i class="far fa-calendar-alt"></i><small>2022-06-29 21:18:00 -0500</small>
        </div>
        <div class="format-paragraph">
        <a href="/inpi/articulos/santa-maria-cuquila-historia-y-tradicion-de-una-comunidad-mixteca-libro-bilingue-espanol-mixteco" title="Santa ">
        Santa María Cuquila. Historia y tradición de una comunidad mixteca. (Libro bilingüe español-mixteco).
        </a>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>

    </div>
</div>
</div>
-->
@endsection