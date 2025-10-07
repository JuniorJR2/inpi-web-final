@extends('layouts.base')

@section('title', 'Defensoria jurídica - Seguimiento')

@section('content')



    <div class="container-lg">

        <style>
            .push-top {
                margin-top: 50px;
            }
        </style>
        <br><br>

        <div>
            @if (@Auth::user()->hasRole(['PromotorDefensoria', 'Admin']))
                <a role="button" class="btn btn-warning btn-lg" href="{{ route('defensoria_seguimiento.create') }}">Agregar
                    caso</a>
                <a role="button" class="btn btn-primary btn-lg" href="/modulos/defensoria/dashboard">Regresar</a>
            @else
                <a role="button" class="btn btn-primary btn-lg" href="{{ route('defensoria_div_public.index') }}">Regresar</a>
            @endif

        </div>


        <div class="push-top">
            @if (session()->get('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div><br />
            @endif

            <h3>INFORMACIÓN DE SU CASO</h3>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="table-dark">
                        <td style="display:none;">ID</td>
                        <td style="width:15px;">Nombre</td>
                        <td style="width:15px;">Apellido Paterno</td>
                        <td style="width:15px;">Apellido Materno</td>
                        <td style="width:35px;">Descripción</td>
                        @can('defensoria-edit')
                        <td style="width:25px;">Telefono</td>
                        <td style="width:35px;">Correo</td>
                        <td style="width:35px;">Dirección</td>
                        <td style="width:35px;">Imagen</td>
                        <td style="width:35px;">Archivo</td>
                            <td style="width:50px;"class="text-center">Acción</td>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datall as $def_seguimientos)
                        <tr>
                            <td style="display:none;">{{ $def_seguimientos->id }}</td>
                            <td style="width:15px;">{{ $def_seguimientos->nombreClien }}</td>
                            <td style="width:15px;">{{ $def_seguimientos->apellidoP_Clien }}</td>
                            <td style="width:15px;">{{ $def_seguimientos->apellidoM_Clien }}</td>
                            <td style="width:35px;">{{ $def_seguimientos->descripcion }}</td>
                            @can('defensoria-edit')
                            <td style="width:25px;">{{ $def_seguimientos->telefono_Clien }}</td>
                            <td style="width:35px;">{{ $def_seguimientos->correo_Clien }}</td>
                            <td style="width:35px;">{{ $def_seguimientos->direccion_Clien }}</td>
                            <td style="width:35px;">
                                <a href="{{ route('defensoria_casos.show', $def_seguimientos->id) }}"
                                    class="btn btn-warning btn-sm">IMAGENES</a>
                            </td>
                            <td style="width:35px;">
                                <a href="Defensoria/ArchivosCaso/{{ $def_seguimientos->archivo_caso }}" target="blank_"
                                    class="btn btn-warning btn-sm">Ver archivo</a>
                            </td>
                            @endcan
                            
                            @can('defensoria-list')
                                <td style="width:100px;" class="text-center">
                                    @can('defensoria-edit')
                                        <a href="{{ route('defensoria_seguimiento.edit', $def_seguimientos->id) }}"
                                            class="btn btn-primary btn-sm">Editar</a>
                                    @endcan
                                    @can('defensoria-delete')
                                        <form class="formBorrar" id="formBorrar"
                                            action="{{ route('defensoria_seguimiento.destroy', $def_seguimientos->id) }}"
                                            method="post" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <br>
                                            <button class="btn btn-danger btn-sm" type="submit">Borrar</button>
                                        </form>
                                    @endcan
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <BR>

            <h3>ACCIONES A REALIZAR</h3>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="table-dark">
                        <td>
                            ESTATUS / AVISOS
                        </td>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datall as $avisos)
                            <tr>
                                <td style="width:35px;">{{ $avisos->estatus }}</td>
                            </tr>
                            @endforeach
                </tbody>
            </table>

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
                                    title: '¿Desea eliminar este registro?',
                                    text: "Esta acción no se puede deshacer",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    cancelButtonText: 'No, cancelar',
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Si, eliminar'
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
        </div>
    </div>

<!--
    <style>
        .panel {
            font-family: 'Raleway', sans-serif;
            padding: 0;
            border: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        }

        .panel .panel-heading {
            background: #535353;
            padding: 15px;
            border-radius: 0;
        }

        .panel .panel-heading .btn {
            color: #fff;
            background-color: #000;
            font-size: 14px;
            font-weight: 600;
            padding: 7px 15px;
            border: none;
            border-radius: 0;
            transition: all 0.3s ease 0s;
        }

        .panel .panel-heading .btn:hover {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .panel .panel-heading .form-horizontal .form-group {
            margin: 0;
        }

        .panel .panel-heading .form-horizontal label {
            color: #fff;
            margin-right: 10px;
        }

        .panel .panel-heading .form-horizontal .form-control {
            display: inline-block;
            width: 80px;
            border: none;
            border-radius: 0;
        }

        .panel .panel-heading .form-horizontal .form-control:focus {
            box-shadow: none;
            border: none;
        }

        .panel .panel-body {
            padding: 0;
            border-radius: 0;
        }

        .panel .panel-body .table thead tr th {
            color: #fff;
            background: #8D8D8D;
            font-size: 17px;
            font-weight: 700;
            padding: 12px;
            border-bottom: none;
        }

        .panel .panel-body .table thead tr th:nth-of-type(1) {
            width: 120px;
        }

        .panel .panel-body .table thead tr th:nth-of-type(3) {
            width: 50%;
        }

        .panel .panel-body .table tbody tr td {
            color: #555;
            background: #fff;
            font-size: 15px;
            font-weight: 500;
            padding: 13px;
            vertical-align: middle;
            border-color: #e7e7e7;
        }

        .panel .panel-body .table tbody tr:nth-child(odd) td {
            background: #f5f5f5;
        }

        .panel .panel-body .table tbody .action-list {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .panel .panel-body .table tbody .action-list li {
            display: inline-block;
        }

        .panel .panel-body .table tbody .action-list li a {
            color: #fff;
            font-size: 13px;
            line-height: 28px;
            height: 28px;
            width: 33px;
            padding: 0;
            border-radius: 0;
            transition: all 0.3s ease 0s;
        }

        .panel .panel-body .table tbody .action-list li a:hover {
            box-shadow: 0 0 5px #ddd;
        }

        .panel .panel-footer {
            color: #fff;
            background: #535353;
            font-size: 16px;
            line-height: 33px;
            padding: 25px 15px;
            border-radius: 0;
        }

        .pagination {
            margin: 0;
        }

        .pagination li a {
            color: #fff;
            background-color: rgba(0, 0, 0, 0.3);
            font-size: 15px;
            font-weight: 700;
            margin: 0 2px;
            border: none;
            border-radius: 0;
            transition: all 0.3s ease 0s;
        }

        .pagination li a:hover,
        .pagination li a:focus,
        .pagination li.active a {
            color: #fff;
            background-color: #000;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
        }
    </style>

    <div class="container">
        <div class="row">
            <div class="col-md-offset-1 col-md-10">
                <div class="panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-sm-12 col-xs-12">
                                <a href="#" class="btn btn-sm btn-primary pull-left"><i class="fa fa-plus-circle"></i>
                                    Add New</a>
                                <form class="form-horizontal pull-right">
                                    <div class="form-group">
                                        <label>Show : </label>
                                        <select class="form-control">
                                            <option>5</option>
                                            <option>10</option>
                                            <option>15</option>
                                            <option>20</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <ul class="action-list">
                                            <li><a href="#" class="btn btn-primary"><i
                                                        class="fa fa-pencil-alt"></i></a></li>
                                            <li><a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>1</td>
                                    <td>Vincent de Williamson</td>
                                    <td>31</td>
                                    <td><a href="#" class="btn btn-sm btn-success"><i class="fa fa-search"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <ul class="action-list">
                                            <li><a href="#" class="btn btn-primary"><i
                                                        class="fa fa-pencil-alt"></i></a></li>
                                            <li><a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>2</td>
                                    <td>Taylor Reyes</td>
                                    <td>22</td>
                                    <td><a href="#" class="btn btn-sm btn-success"><i class="fa fa-search"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <ul class="action-list">
                                            <li><a href="#" class="btn btn-primary"><i
                                                        class="fa fa-pencil-alt"></i></a></li>
                                            <li><a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>3</td>
                                    <td>Justin Block</td>
                                    <td>26</td>
                                    <td><a href="#" class="btn btn-sm btn-success"><i class="fa fa-search"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <ul class="action-list">
                                            <li><a href="#" class="btn btn-primary"><i
                                                        class="fa fa-pencil-alt"></i></a></li>
                                            <li><a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>4</td>
                                    <td>Sean Guzman</td>
                                    <td>26</td>
                                    <td><a href="#" class="btn btn-sm btn-success"><i class="fa fa-search"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <ul class="action-list">
                                            <li><a href="#" class="btn btn-primary"><i
                                                        class="fa fa-pencil-alt"></i></a></li>
                                            <li><a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>5</td>
                                    <td>Keith Carter</td>
                                    <td>24</td>
                                    <td><a href="#" class="btn btn-sm btn-success"><i class="fa fa-search"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-sm-6 col-xs-6">showing <b>5</b> out of <b>25</b> entries</div>
                            <div class="col-sm-6 col-xs-6">
                                <ul class="pagination hidden-xs pull-right">
                                    <li><a href="#">«</a></li>
                                    <li class="active"><a href="#">1</a></li>
                                    <li><a href="#">2</a></li>
                                    <li><a href="#">3</a></li>
                                    <li><a href="#">4</a></li>
                                    <li><a href="#">5</a></li>
                                    <li><a href="#">»</a></li>
                                </ul>
                                <ul class="pagination visible-xs pull-right">
                                    <li><a href="#">«</a></li>
                                    <li><a href="#">»</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    -->
@endsection
