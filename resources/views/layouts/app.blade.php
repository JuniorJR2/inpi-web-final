<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>INPI - @yield('title')</title>

    @vite(['resources/js/app.js'])
    <!-- Favicon -->
    <link href="{{ asset('assets/img/favico.png') }}" rel="icon">
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg  px-5" style="background-color: #0b231e">
            <a href="{{ url('/') }}" class="navbar-brand m-0 p-0">
                <img src="{{asset('assets/img/logo_inpi2.png')}}" alt="Logo" class="inpi-logo">
            </a>
            <a href="#" class="navbar-brand ms-3 d-lg-none">MENU</a>
            <button type="button" class="navbar-toggler me-3" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarCollapse">
                <div class="navbar-nav ">

                    @guest
                    @if (Route::has('login'))
                    <a class="nav-link " href="{{ route('login') }}">{{ __('Acceso') }}</a>
                    @endif
                    @if (Route::has('register'))
                    <a class="nav-link" href="{{ route('register') }}">{{ __('Registro') }}</a>
                    @endif
                    @else
                    @can('user-list')
                    <a class="nav-link" href="{{ route('users.index') }}">Administrar usuarios</a>
                    @endcan
                    @can('role-list')
                    <a class="nav-link" href="{{ route('roles.index') }}">Administrar roles</a>
                    @endcan
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Servicios</a>
                        <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0 ">
                            @can('derechos-list')
                            <a href="{{ url('/derechos') }}" class="dropdown-item ">
                                Derechos de la mujer indigena<br> y afromexicana</a>
                            @endcan
                            @can('fomento-list')
                            <a href="{{ route('products.index') }}" class="dropdown-item">Fomento económico
                                <br>y medio ambiente</a>
                            @endcan
                            @can('culturales-list')
                            <a href="{{ url('ContenidoCultura') }}" class="dropdown-item">Manifestaciones culturales</a>
                            @endcan
                            @can('medicina-list')
                            <a href="{{ url('ContenidoMedicina') }}" class="dropdown-item">Medicina tradicional</a>
                            @endcan
                            @can('defensoria-list')
                            <a href="{{ url('/modulos/defensoria/dashboard') }}" class="dropdown-item">Defensoria jurídica</a>
                            @endcan
                            @can('probi-list')
                            <a href="{{ route('products.index') }}" class="dropdown-item">PAEI</a>
                            @endcan
                        </div>
                    </div>
                    @can('divulgacion-list')
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Materiales</a>
                        <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ url('Slider') }}" class="dropdown-item">Slider</a>
                            <a href="{{ route('products.index') }}" class="dropdown-item">Avisos</a>
                            <a href="{{ route('products.index') }}" class="dropdown-item">Eventos</a>
                            <a href="{{ route('products.index') }}" class="dropdown-item">Footer</a>
                        </div>
                    </div>
                    @endcan

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Reportes</a>
                        <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('products.index') }}" class="dropdown-item">Reporte semanal</a>
                            <a href="{{ route('products.index') }}" class="dropdown-item">Reporte mensual</a>
                            <a href="{{ route('products.index') }}" class="dropdown-item">Reporte anual</a>

                        </div>
                    </div>

                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                {{ __('Salir') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>

                    @endguest
                </div>
        </nav>
        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>