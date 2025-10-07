@extends('layouts.base')

@section('title', 'Radiodifusora')

@section('content')
<br>
    <div class="row justify-content-center">
        <h1 class="text-center">Radiodifusora</h1>
        <br>
    </div>

    <div class="radio-image">
        <img class="image-radio" src="https://i0.wp.com/ecos.inpi.gob.mx/wp-content/uploads/2020/08/xhcpbs-2020.jpg?fit=1920%2C1200&amp;ssl=1" />
        <div class="center-text">
            <strong>XHCPBS</strong>
            <br>
            La voz de los chontales
            <br>
            Nacajuca, Tabasco.
        </div>
    </div>
    <br>
    <div class="row">
        <div class="space-line"></div>
        <div class="col"></div>
        <div class="col-10 radio-info" >
            <br>
            <h2 class="">¿Quienes somos?</h2>
            <p>La radiodifusora “La Voz de los Chontales” fue inaugurada el 28 de febrero de 2020 con el objetivo de ser un medio de información y comunicación  para el Pueblo chontal de Tabasco. Estamos ubicados en el municipio de Nacajuca, en la región de la Chontalpa, una de las cuatro regiones con las que cuenta nuestro estado, región que agrupa a la mayoría de las comunidades Chontales.</p>
            
            <p>Somos una radiodifusora de reciente creación que busca fortalecer la lengua Yokot´an  a través de nuestros diferentes espacios de locución ya que en nuestra cultura significa la lengua verdadera.</p>
        
            <p>Para cumplir con el objetivo de informar y comunicar disponemos de espacios para los servicios informativos que se generan a través del Sistema de Radiodifusoras Culturales Indígenas como “Voces” y “Aquí Estamos”, así como la realización de un noticiero local.</p>
        </div>
        <br>
        
        <div class="col"></div>
        <div class="space-line"></div>
        <div class="radio-align row">
            <div class="col-4 "> 
                <img class="center" src="https://i0.wp.com/ecos.inpi.gob.mx/wp-content/uploads/2020/08/logo-xhcpbs-300.jpg?fit=300%2C300&ssl=1">
            </div>
       
            <div class="col-8">
                <div class="col">
                <iframe name="contenedorPlayer" class="cuadroBordeado"  width="100%" height="75px" marginwidth=0 marginheight=0 hspace=0 vspace=0 frameborder=0 scrolling=no  src="https://cp.usastreams.com/pr2g/APPlayerRadioHTML5.aspx?stream=https://radios.inpi.gob.mx:8080/xhcpbs&fondo=05&formato=aacp&color=14&titulo=2&autoStart=1&vol=10&tipo=201&nombre=La+Voz+de+los+Chontales&imagen=https://cp.usastreams.com/playerHTML5/img/cover.png&server=https://radios.inpi.gob.mx:8080/status.xslCHUMILLASmount=/xhcpbs"></iframe>
                </div>
                <div class="col">  
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="https://ecos.inpi.gob.mx/xhcpbs/#1597851917162-8b2783a7-8e19">Mas informacion</a>
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="https://ecos.inpi.gob.mx/emisoras/">Otras radiodifusoras</a>    
                </div>                
            </div>
        </div>

    </div>

@endsection