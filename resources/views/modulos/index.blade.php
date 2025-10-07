@extends('layouts.base')

@section('title', 'Inicio')

@section('content')

<!-- Carousel Start -->
<!-- Llamemos el slider dinamico -->
<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.2s">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <!-- iconos indicadores
        <div class="carousel-indicators">
            @forelse($consulta_slider as $sld)
            <button type="button" data-bs-target="#header-carousel" class="@if($loop->index==0) active @endif"
                aria-current="true">
                <img class="img-fluid" src="/DivulgacionImg/SliderImg/{{$sld->img_sld }}" alt="Image">
            </button>
            @empty
            @endforelse
        </div>
        Fin iconos indicadores-->
        <div class="carousel-inner">
            @forelse($consulta_slider as $sld)
            <div class="carousel-item @if($loop->index==0) active @endif ">
                <img class="w-100" src="/DivulgacionImg/SliderImg/{{ $sld->img_sld }}" alt="Image"
                    style="max-height:500px;">
                <div class="carousel-caption">
                    <div class="p-3" style="max-width: 900px;">
                        <h1 class="display-1 text-white mb-0 animated zoomIn">{{ $sld->titulo_sld }}</h1>
                    </div>
                    <br><br>
                    <div>
                        <h5 class="card-subtitle mb-2 text-white">{{$sld->texto_sld}}</h5>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- Carousel End -->
<!-- Fin slider dinamico -->

<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="img-border">
                    <img class="img-fluid" src="{{asset('assets/img/inpi foto.jpg')}}" alt="">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Acerca de nosotros</h6>
                    <h1 class="display-6 mb-4">El instituto nacional de los pueblos indigenas</h1>
                    <p>Somos una institucion publica que busca fomentar el respeto, promover, proteger y garantizar el
                        reconocimiento pleno y el ejercicio de los derechos de los pueblos indígenas y afromexicano
                        reconocidos en la Constitución Política de los Estados Unidos Mexicanos.
                    </p>

                    <a class="btn btn-primary rounded-pill py-3 px-5" href="">Mas informacion</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h6 class="section-title bg-white text-center text-primary px-3">Servicios</h6>
            <h1 class="display-6 mb-4">Contamos con los siguientes servicios</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ url('/modulos/derechos') }}">
                    <img class="img-fluid rounded mb-4"
                        src="https://ichef.bbci.co.uk/news/640/cpsprodpb/168CE/production/_117166329_promo_2.jpg" alt=""
                        style="width: 500px; height: 300px;">
                    <h4 class="mb-0">Derechos de la mujer indigena y afromexicana</h4>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ url('/modulos/fomento') }}">
                    <img class="img-fluid rounded mb-4"
                        src="https://www.ecoticias.com/wp-content/uploads/2022/01/139-13.jpg" alt=""
                        style="width: 500px; height: 300px;">
                    <h4 class="mb-0">Fomento economico y medio ambiente</h4>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ url('/ControlDivulgacion') }}">
                    <img class="img-fluid rounded mb-4"
                        src="http://www.usat.edu.pe/web/wp-content/uploads/2020/03/proyectos-culturales-icusat.jpg"
                        alt="" style="width: 500px; height: 300px;">
                    <h4 class="mb-0">Manifestaciones culturales</h4>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ url('/modulos/medicina') }}">
                    <img class="img-fluid rounded mb-4"
                        src="https://unamcloud.blob.core.windows.net/eventos/24059/medicina-tradicional-mexicana-podcast-radio-unam-vfinal.jpg"
                        alt="" style="width: 500px; height: 300px;">
                    <h4 class="mb-0">Medicina tradicional</h4>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <a class="service-item d-block rounded text-center h-100 p-4"
                    href="{{ route('defensoria_div_public.index') }}">
                    <img class="img-fluid rounded mb-4"
                        src="https://www.micinsurance.net/wp-content/uploads/2017/01/Seguro-de-Asistencia-Juri%CC%81dica-familiar.jpg"
                        alt="" style="width: 500px; height: 300px;">
                    <h4 class="mb-0">Defensoria juridica</h4>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <a class="service-item d-block rounded text-center h-100 p-4" href="{{ url('/modulos/probipi') }}">
                    <img class="img-fluid rounded mb-4"
                        src="https://mvsnoticias.com/u/fotografias/m/2021/12/27/f850x638-111127_188616_5050.jpg" alt=""
                        style="width: 500px; height: 300px;">
                    <h4 class="mb-0">PAEI</h4>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->

<!--Event start-->
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="container-xxl py-5">
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Eventos</h4>
                <br>
                <!--Divulgacion, seccion de eventos-->
                <div class="row">
                    @foreach($orden as $rp)
                    @if($rp->tipo_cont == 'Evento')
                    <div class="col-sm-4">
                        <div class="card" ">
                        @if($rp->modulo_cont == 'Medicina Tradicional')
                        <img width=" 250" height="300" src="/DivulgacionImg/MedicinaImg/{{ $rp->img_cont }}"
                            class="card-img-top" alt="Archivo">

                            @elseif($rp->modulo_cont == 'Manifestaciones Culturales')
                            <img width=" 250" height="300" src="/DivulgacionImg/CulturaImg/{{ $rp->img_cont }}"
                                class="card-img-top" alt="Archivo">
                            @endif
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">{{$rp->tipo_cont}}</h6>
                                <h5 class="card-title">{{$rp->titulo_cont}}</h5>
                                <p class="card-text">{{$rp->descripcion_cont}}</p>
                                <p class="card-text" style="display:none;">{{$rp->id}}</p>
                                <!--Condiciones para mostrar y mandar al modulo correspondiente-->
                                @if($rp->modulo_cont == 'Medicina Tradicional')
                                <a href="DocumentosDivulgacion/MedicinaDoc/{{$rp->doc_cont}}" target="blank_"
                                    class="btn btn-warning">VER
                                    ARCHIVO</a>
                                <a href="{{url('/medicina')}}" class="btn btn-primary">VER MAS...</a>


                                @elseif($rp->modulo_cont == 'Manifestaciones Culturales')
                                <a href="DocumentosDivulgacion/CulturaDoc/{{$rp->doc_cont}}" target="blank_"
                                    class="btn btn-warning">VER
                                    ARCHIVO</a>
                                <a href="{{url('/cultura')}}" class="btn btn-primary">VER MAS...</a>
                                @endif

                            </div>
                        </div>
                    </div>
                    <br>
                    @endif
                    @endforeach
                </div>
                <!-- fin Divulgacion, seccion de eventos-->

            </div>
            <br>
            <div class="container">
                <h4 class="section-title bg-white text-start pe-3">Noticias</h4>
                <br>
                <!--Divulgacion, seccion de noticias-->
                <div class="row">
                    @foreach($orden as $rp)
                    @if($rp->tipo_cont == 'Noticias')
                    <div class="col-sm-4">
                        <div class="card" ">
                        @if($rp->modulo_cont == 'Medicina Tradicional')
                        <img width=" 250" height="300" src="/DivulgacionImg/MedicinaImg/{{ $rp->img_cont }}"
                            class="card-img-top" alt="Archivo">

                            @elseif($rp->modulo_cont == 'Manifestaciones Culturales')
                            <img width=" 250" height="300" src="/DivulgacionImg/CulturaImg/{{ $rp->img_cont }}"
                                class="card-img-top" alt="Archivo">
                            @endif
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">{{$rp->tipo_cont}}</h6>
                                <h5 class="card-title">{{$rp->titulo_cont}}</h5>
                                <p class="card-text">{{$rp->descripcion_cont}}</p>
                                <p class="card-text" style="display:none;">{{$rp->id}}</p>
                                <!--Condiciones para mostrar y mandar al modulo correspondiente-->
                                @if($rp->modulo_cont == 'Medicina Tradicional')
                                <a href="DocumentosDivulgacion/MedicinaDoc/{{$rp->doc_cont}}" target="blank_"
                                    class="btn btn-warning">VER
                                    ARCHIVO</a>
                                <a href="{{url('/medicina')}}" class="btn btn-primary">VER MAS...</a>


                                @elseif($rp->modulo_cont == 'Manifestaciones Culturales')
                                <a href="DocumentosDivulgacion/CulturaDoc/{{$rp->doc_cont}}" target="blank_"
                                    class="btn btn-warning">VER
                                    ARCHIVO</a>
                                <a href="{{url('/cultura')}}" class="btn btn-primary">VER MAS...</a>
                                @endif

                            </div>
                        </div>
                    </div>
                    <br>
                    @endif
                    @endforeach
                </div>
                <!-- fin Divulgacion, seccion de noticias-->

            </div>

        </div>
    </div>
</div>
<!-- FIN Event start-->

<!-- Feature Start -->
<!--
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="h-100">
                            <h6 class="section-title bg-white text-start text-primary pe-3">Why Choose Us</h6>
                            <h1 class="display-6 mb-4">Why People Trust Us? Learn About Us!</h1>
                            <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu
                                diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo
                                magna dolore erat amet</p>
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="skill">
                                        <div class="d-flex justify-content-between">
                                            <p class="mb-2">Digital Marketing</p>
                                            <p class="mb-2">85%</p>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="85"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="skill">
                                        <div class="d-flex justify-content-between">
                                            <p class="mb-2">SEO & Backlinks</p>
                                            <p class="mb-2">90%</p>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="90"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="skill">
                                        <div class="d-flex justify-content-between">
                                            <p class="mb-2">Design & Development</p>
                                            <p class="mb-2">95%</p>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="95"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="img-border">
                            <img class="img-fluid" src="{{asset('assets/img/feature.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
<!-- Feature End -->


<!-- Project Start -->
<!--
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h6 class="section-title bg-white text-center text-primary px-3">Our Projects</h6>
                    <h1 class="display-6 mb-4">Learn More About Our Complete Projects</h1>
                </div>
                <div class="owl-carousel project-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="project-item border rounded h-100 p-4" data-dot="01">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-1.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-1.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="02">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-2.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-2.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="03">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-3.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-2.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="04">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-4.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-4.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="05">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-5.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-5.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="06">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{ asset('assets/img/project-6.jpg') }}" alt="">
                            <a href="{{ asset('assets/img/project-6.jpg') }}" data-lightbox="project"><i
                                    class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="07">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-7.jpg')}}" alt="">
                            <a href="img/project-7.jpg" data-lightbox="project"><i class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="08">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-8.jpg')}}" alt="">
                            <a href="img/project-8.jpg" data-lightbox="project"><i class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="09">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-9.jpg')}}" alt="">
                            <a href="img/project-9.jpg" data-lightbox="project"><i class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                    <div class="project-item border rounded h-100 p-4" data-dot="10">
                        <div class="position-relative mb-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-10.jpg')}}" alt="">
                            <a href="img/project-10.jpg" data-lightbox="project"><i class="fa fa-eye fa-2x"></i></a>
                        </div>
                        <h6>UI / UX Design</h6>
                        <span>Digital agency website design and development</span>
                    </div>
                </div>
            </div>
        </div>
-->
<!-- Project End -->


@endsection