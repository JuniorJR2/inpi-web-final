@extends('layouts.app')
@section('title', 'Usuarios')
<!DOCTYPE html>
<html lang="es">

<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

@section('content')

<body>
    <div class="row">
        <div class="col">
            <h2>Administración De Usuarios</h2>
        </div>
        <div class="col" style="text-align: right;">
            @can('user-create')
            <a class="btn btn-confirm rounded-pill py-2 px-4" href="{{ route('users.create') }}"><img
                    src="{{asset('assets/img/add.png')}}" class="icons"> Crear nuevo usuario</a>
            @endcan
            <a class="btn btn-return rounded-pill py-2 px-4 " href="{{ route('login') }}"><img
                    src="{{asset('assets/img/undo.png')}}" class="icons">Regresar</a>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="search">
                <input type="search" name="search" id="search"
                    placeholder="Busca algun usuario a traves de su nombre o correo" class="form-control">
            </div>
        </div>
    </div>
    <br>


    @if ($message = Session::get('bien'))
    <div class="alert alert-success">
        <p>{{($message)}}</p>

    </div>
    @endif

    
<div id="Content1"> 
<table class="table" >
    <tr class="table-head">
        <th style="width: 1%;">No</th>
        <th style="width: 20%;">Nombre</th>
        <th style="width: 25%;">Correo electrónico</th>
        <th style="width: 10%;">Rol</th>
        <th style="width: 44%;">Acción</th>
    </tr>
    @foreach ($data as $key => $user)
    <tr class="table-body">
        <td>{{ ++$i }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            @if(!empty($user->getRoleNames()))
            @foreach($user->getRoleNames() as $v)
            <span class="badge rounded-pill bg-dark">{{ $v }}</span>
            @endforeach
            @endif
        </td>
        <td style="text-align: center;">
            <a class="btn btn-show rounded-pill py-2 px-4" href="{{ route('users.show',$user->id) }}"><img
                    src="{{asset('assets/img/show.png')}}" class="icons">Mostrar</a>

            @can('user-edit')
            <a class="btn btn-edit rounded-pill py-2 px-4" href="{{ route('users.edit',$user->id) }}"><img
                    src="{{asset('assets/img/pen.png')}}" class="icons">Editar</a>

            @endcan
            @can('user-delete')
            {!! Form::open(['method' => 'DELETE','route' => ['users.destroy', $user->id], 'style'=>'display:inline', 'class'=>'formBorrar']) !!}
            {!! Form::submit('Borrar', ['class' => 'btn btn-delete rounded-pill py-2 px-4 ']) !!}
            {!! Form::close() !!}

            @endcan

        </td>
    </tr>
    @endforeach   
</table>
    {!! $data->render() !!}
</div>


<div id="Content2"> 

</div>


 <!--
    <table class="table">
        <tr class="table-head">
            <th style="width: 1%;">No</th>
            <th style="width: 20%;">Nombre</th>
            <th style="width: 25%;">Correo electrónico</th>
            <th style="width: 10%;">Rol</th>
            <th style="width: 44%;">Acción</th>
        </tr>
       <tbody class="table-body" id="Content2">

       <tbody>
        
                       
        
       
    </table>
    {!! $data->render() !!}-->

    <script type="text/javascript">
    var SITEURL = "{{ url('/') }}";

    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $('#search').on('keyup', function() {
            var $value = $(this).val();

            if($value){
                $('#Content1').hide();
                $('#Content2').show();
            }else{
                $('#Content1').show();
                $('#Content2').hide();
            }

            $.ajax({

                url: SITEURL + "/search",

                data: {
                    'search': $value
                },
                type: 'GET',

                success: function(res) {
                    $('#Content2').html(res);
                    if(res=="[object Object]"){
                        alert('Nada encontrado');
                    }
                }
            });

        });
    });
    </script>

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
                                'El usuario ha sido eliminado.',
                                'success'
                            )
                        }
                    })

                }, false)
            })
    })()
    </script>

    <style>
    .search {
        width: 100%;
        text-align: center;

    }
    </style>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
@endsection