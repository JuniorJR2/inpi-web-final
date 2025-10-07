@extends('layouts.app')

@section('content')
<div class="">
    <div class="row justify-content-center">
        <div class="col">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body"> 
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('Estas logueado!') }}
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row justify-content-center">
        <div class="col-4">
            <div class="card ">
                <div class="card-header">Eventos</div>

                <div class="card-body ">
                    <img class="img-dashboard-info" src="https://www.gob.mx/cms/uploads/image/file/568841/29feb20-nacajuca-tabasco-02_1500x1155.jpg">
                </div>
                <div class="card-body ">
                    <h3>Nombre: </h3>
                    <p>Nombre de ultimo evento</p>
                    <h6>Fecha de publicacion:</h6>
                    <h6>01/01/2000</h6>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-header">Convocatorias</div>

                <div class="card-body ">
                    <img class="img-dashboard-info" src="https://www.gob.mx/cms/uploads/image/file/568841/29feb20-nacajuca-tabasco-02_1500x1155.jpg">
                </div>
                <div class="card-body ">
                    <h3>Nombre: </h3>
                    <p>Nombre de ultimo evento</p>
                    <h6>Fecha de publicacion:</h6>
                    <h6>01/01/2000</h6>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-header">Noticias</div>

                <div class="card-body ">
                    <img class="img-dashboard-info" src="https://www.gob.mx/cms/uploads/image/file/568841/29feb20-nacajuca-tabasco-02_1500x1155.jpg">
                </div>
                <div class="card-body ">
                    <h3>Nombre: </h3>
                    <p>Nombre de ultimo evento</p>
                    <h6>Fecha de publicacion:</h6>
                    <h6>01/01/2000</h6>
                </div>
            </div>
        </div>
    </div>
    
</div>
@endsection