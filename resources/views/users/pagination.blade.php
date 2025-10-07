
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