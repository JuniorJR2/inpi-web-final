<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>INPI - @yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favico.png') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border position-relative text-primary" style="width: 6rem; height: 6rem;" role="status">
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor"
            class="bi bi-building text-danger position-absolute top-50 start-50 translate-middle" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022zM6 8.694 1 10.36V15h5V8.694zM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5V15z" />
            <path
                d="M2 11h1v1H2v-1zm2 0h1v1H4v-1zm-2 2h1v1H2v-1zm2 0h1v1H4v-1zm4-4h1v1H8V9zm2 0h1v1h-1V9zm-2 2h1v1H8v-1zm2 0h1v1h-1v-1zm2-2h1v1h-1V9zm0 2h1v1h-1v-1zM8 7h1v1H8V7zm2 0h1v1h-1V7zm2 0h1v1h-1V7zM8 5h1v1H8V5zm2 0h1v1h-1V5zm2 0h1v1h-1V5zm0-2h1v1h-1V3z" />
        </svg>
    </div>
    <!-- Spinner End -->

    <!-- Brand & Contact Start -->
    <div class="container-fluid py-4 px-5 wow fadeIn over" data-wow-delay="0.1s">
        <div class="row align-items-center top-bar">
            <div class="col-lg-4 col-md-12 text-center text-lg-start">
                <a href="{{ url('/') }}" class="navbar-brand m-0 p-0">
                    <!--<h1 class="fw-bold text-danger m-0"><i class="fa fa-laptop-code me-3"></i>INPI</h1>-->
                    <img src="{{asset('assets/img/logo_inpi2.png')}}" alt="Logo">
                </a>
            </div>
            <div class="col-lg-8 col-md-7 d-none d-lg-block">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                <i class="far fa-clock text-danger"></i>
                            </div>
                            <div class="ps-3">
                                <p class="mb-2">Horario de atención</p>
                                <a class="mb-0">Lun - Vie; 8:00 - 16:00</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                <i class="fa fa-phone text-danger"></i>
                            </div>
                            <div class="ps-3">
                                <p class="mb-2">Llamanos</p>
                                <a href="tel:914 337 81 63" class="link">914 337 81 63 </a>
                                <br>
                                <a href="tel:914 104 03 26" class="link">914 104 03 26</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                <i class="far fa-envelope text-danger"></i>
                            </div>
                            <div class="ps-3">
                                <p class="mb-2">Correo electronico</p>
                                <a href="mailto:jbermudez@inpi.gob.mx" class="link">jbermudez@inpi.gob.mx</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Brand & Contact End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s"
        style="background-color: #a11f41">
        <a href="#" class="navbar-brand ms-3 d-lg-none">MENU</a>
        <button type="button" class="navbar-toggler me-3" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav me-auto p-3 p-lg-0">
                <a href="{{ url('/') }}" class="nav-item nav-link">Inicio</a>
                <a href="{{ url('/modulos') }}" class="nav-item nav-link">Acerca de nosotros</a>
                <a href="{{ url('/modulos/radio') }}" class="nav-item nav-link">Radiodifusora</a>
                <a href="{{ url('/modulos/eventos') }}" class="nav-item nav-link">Eventos</a>
                <a href="{{ url('/modulos/dir') }}" class="nav-item nav-link">Directorios</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Servicios</a>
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
                </div>
                <a href="{{ url('servidor/create') }}" class="nav-item nav-link">Contactanos</a>
                @if (Route::has('login'))
                @auth
                @can('dashboard')
                <!--Inicio perfil drop-->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><img
                            src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}"
                            class="user-image img-circle elevation-2 alt=" User Image">
                        {{ Auth::user()->name }}</a>
                    <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                        <div class="row">
                            <div class="col">
                                <div class="row">
                                    <div class="user-drop">
                                        <img src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}"
                                            class="user-image-drop img-circle elevation-2" alt="User Image">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col user-drop">
                                        <h6>{{ Auth::user()->name }}</h6>
                                        <h6>{{Auth::user()->getRoleNames()}}</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <a href="{{route('perfil.index')}}" class="dropdown-item"
                                    style="justify-content:flex-start;"><img
                                        src="{{asset('assets\img\avatar-icon.png')}}" class="icon-drop">Perfil</a>

                                <a href="{{url('/chat')}}" class="dropdown-item"
                                    style="justify-content:flex-start;"><img src="{{asset('assets\img\chat-icon.png')}}"
                                        class="icon-drop">Chat</a>

                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    style="justify-content:flex-start;"><img src="{{asset('assets\img\exit-icon.png')}}"
                                        class="icon-drop">
                                    {{ __('Salir') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>

                        <div>

                        </div>
                    </div>
                </div>
                <!--Fin de perfil-->
                <a href="{{ url('/home') }}" class="nav-item nav-link">Tablero</a>
                @endcan
                @can('usuario')
                <!--Inicio perfil drop-->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><img
                            src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}"
                            class="user-image img-circle elevation-2 alt=" User Image">
                        {{ Auth::user()->name }}</a>
                    <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                        <div class="row">
                            <div class="col">
                                <div class="row">
                                    <div class="user-drop">
                                        <img src="{{asset('storage/users-avatar/'.Auth::user()->avatar)}}"
                                            class="user-image-drop img-circle elevation-2" alt="User Image">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col user-drop">
                                        <h6>{{ Auth::user()->name }}</h6>
                                        <h6>{{Auth::user()->getRoleNames()}}</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <a href="{{route('perfil.index')}}" class="dropdown-item"
                                    style="justify-content:flex-start;"><img
                                        src="{{asset('assets\img\avatar-icon.png')}}" class="icon-drop">Perfil</a>

                                <a href="{{url('/chat')}}" class="dropdown-item"
                                    style="justify-content:flex-start;"><img src="{{asset('assets\img\chat-icon.png')}}"
                                        class="icon-drop">Chat</a>

                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    style="justify-content:flex-start;"><img src="{{asset('assets\img\exit-icon.png')}}"
                                        class="icon-drop">
                                    {{ __('Salir') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>

                        <div>

                        </div>
                    </div>
                </div>
                <!--Fin de perfil-->
                @endcan
                @else

                <a href="{{ route('login') }}" class="nav-link nav-item">Iniciar sesión</a>
                @endauth
                @endif
            </div>


        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Chatbot Start -->
    <!--
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/assets/css/chat.min.css">
-->
    <script>
    var botmanWidget = {
        title: "CHATBOT",
        mainColor: '#009CFF',
        bubbleBackground: '#009CFF',
        aboutText: "Escribe 'hola' para ver el menú",
        placeholderText: 'Enviar un mensaje',
        displayMessageTime: 'true',
        bubbleAvatarUrl: "{{asset('assets/img/chatbot4.png')}}",
        introMessage: "✋ Hola! Soy un <strong>chatbot</strong>, preguntame las dudas que tengas (escribe '<strong>hola</strong>' para ver el menú o preguntame directamente algo)"
    };
    </script>

    <script src='https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/js/widget.js'></script>
    <!-- Chatbot End -->


    <!--INICIA TODO EL CONTENIDO ADICIONAL-->
    @yield('content')
    <!--TERMINA TODO EL CONTENIDO ADICIONAL-->

    @yield('footer')
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-body footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Direccíon</h5>
                    <p class="mb-2">
                        <i class="fa fa-map-marker-alt me-3"></i>
                        Carretera Nacajuca <br>Tecoluta,
                        Km 1.5, Col. Ignacio Ramírez,
                        C. P. 86220,
                        Nacajuca, Tabasco.
                    </p>
                    <p class="mb-2">
                        <i class="fa fa-phone-alt me-3"></i>
                        (914) 337 81 63
                        <br>
                        (914) 104 03 26
                    </p>
                    <p class="mb-2">
                        <i class="fa fa-envelope me-3"></i>
                        Juan Lucio Bermúdez Cruz
                        jbermudez@inpi.gob.mx
                    </p>
                    <div class="d-flex pt-2">
                        <a target="_blank" class="btn btn-square btn-outline-secondary rounded-circle me-1"
                            href="https://twitter.com/INPImx?s=20&t=xrKGb3H2Frbm4HgogGcVlw">
                            <i class="fab fa-twitter"></i></a>
                        <a target="_blank" class="btn btn-square btn-outline-secondary rounded-circle me-1"
                            href="https://www.facebook.com/INPImx">
                            <i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" class="btn btn-square btn-outline-secondary rounded-circle me-1"
                            href="https://www.youtube.com/c/INPIMX">
                            <i class="fab fa-youtube"></i></a>
                        <a target="_blank" class="btn btn-square btn-outline-secondary rounded-circle me-0"
                            href="https://www.instagram.com/inpimx/?hl=en">
                            <i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Enlaces rapidos</h5>
                    <a class="btn btn-link" href="{{ url('/modulos') }}">Acerca de nosotros</a>
                    <a class="btn btn-link" href="{{ url('servidor/create') }}">Contactanos</a>
                    <a class="btn btn-link" href="">Servicios</a>
                    <a class="btn btn-link" href="">Terminos y condiciones</a>

                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Galeria</h5>
                    <div class="row g-2">
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-1.jpg')}}" alt="Image">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-2.jpg')}}" alt="Image">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-3.jpg')}}" alt="Image">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-4.jpg')}}" alt="Image">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-5.jpg')}}" alt="Image">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid rounded" src="{{asset('assets/img/project-6.jpg')}}" alt="Image">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Noticias</h5>
                    <p>Mantente informado</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent border-secondary w-100 py-3 ps-4 pe-5" type="text"
                            placeholder="Tu email">
                        <button type="button"
                            class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Subscribirce</button>
                    </div>
                </div>

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d25500.53767713632!2d-93.02627487703441!3d18.17875956405068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ee7b4b77bd4777%3A0x15b1ac7830810429!2sINPI!5e0!3m2!1sen!2smx!4v1655933848487!5m2!1sen!2smx"
                    width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </div>
    </div>
    </div>
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a href="#">INPI</a>, Nacajuca.
                </div>

                <div class="col-md-6 text-center text-md-end">
                    <!--/* This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. */-->
                    <!--
                    . <a href="https://htmlcodex.com">.</a>
                        -->
                </div>

            </div>
        </div>
    </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/lib/lightbox/js/lightbox.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>