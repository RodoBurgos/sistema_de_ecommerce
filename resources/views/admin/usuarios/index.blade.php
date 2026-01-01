@extends('layouts.admin')

@section('content')

    <h1>Listado de usuarios</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Usuarios registrados
                        @can('Crear Usuario')    
                            <a href="{{ url('/admin/usuarios/create') }}" style="float: right;" class="btn btn-primary">
                                <i class="bi bi-plus"></i> Crear nuevo
                            </a>
                        @endcan
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{url('/admin/usuarios')}}" method="GET" class="mt-3">
                                <div class="input-group mb-3">
                                    <input type="text" name="buscar" value="{{ $_REQUEST['buscar'] ?? '' }}" class="form-control" placeholder="Buscar...">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{url('/admin/usuarios')}}" class="btn btn-secondary"><i class="bi bi-trash"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th>Rol</th>
                                <th>Apellido y Nombre</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($usuarios->currentPage() - 1) * $usuarios->perPage() + 1
                            @endphp
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td>{{$usuario->roles->pluck('name')->implode(', ')}}</td>
                                    <td>{{$usuario->apellido.' '.$usuario->nombre}}</td>
                                    <td class="text-center">{{$usuario->email}}</td>
                                    <td class="text-center">
                                        @if ($usuario->estado == 1)
                                            <span class="badge bg-light-success">ACTIVO</span>
                                        @else
                                            <span class="badge bg-light-danger">INACTIVO</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($usuario->estado == 1)
                                            @can('Ver Usuario')    
                                                <a href="{{ url('/admin/usuarios/' .$usuario->id) }}"
                                                    class="btn btn-outline-info btn-sm"
                                                    title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endcan

                                            @can('Editar Usuario')    
                                                <a href="{{ url('/admin/usuarios/' .$usuario->id. '/edit') }}"
                                                    class="btn btn-outline-success btn-sm"
                                                    title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endcan

                                            @can('Eliminar Usuario')
                                                <form action="{{ url('/admin/usuarios/' .$usuario->id) }}" method="POST" class="formulario-eliminar d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @else
                                            @can('Restaurar Usuario')    
                                                <form action="{{ url('/admin/usuarios/' .$usuario->id . '/restaurar') }}" method="POST" class="formulario-restaurar d-inline-block">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning btn-sm" title="Restaurar usuario">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($usuarios->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }} de {{ $usuarios->total() }} registros
                            </div>
                            <div>
                                {{$usuarios->links('pagination::bootstrap-4')}}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function()
        {
            // Alerta de mensaje que pregunta si vas a eliminar el registro o no
            $(document).on('submit', '.formulario-eliminar', function (e)
            {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Este usuario se eliminara definitivamente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: '#6c757d',
                    background: '#f8f9fa',
                    color: '#212529',
                    confirmButtonText: '!Si, eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        this.submit();
                    }
                })
            });

            // Alerta de mensaje que pregunta si vas a restaurar al usuario
            $(document).on('submit', '.formulario-restaurar', function (e)
            {
                e.preventDefault();
                Swal.fire({
                    title: '¿Desea restaurar este usuario?',
                    text: "Este usuario se habilitara de nuevo!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: '#6c757d',
                    background: '#f8f9fa',
                    color: '#212529',
                    confirmButtonText: 'Restaurar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        this.submit();
                    }
                })
            });
        });
    </script>
@endsection