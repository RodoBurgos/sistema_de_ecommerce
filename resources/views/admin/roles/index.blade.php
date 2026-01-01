@extends('layouts.admin')

@section('content')

    <h1>Listado de roles</h1>
    <hr>

    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h4>Roles registrados
                        @can('Crear Rol')
                            <a href="{{ url('/admin/roles/create') }}" style="float: right;" class="btn btn-primary">
                                <i class="bi bi-plus"></i> Crear nuevo
                            </a>
                        @endcan
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th>Nombre del rol</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($roles->currentPage() - 1) * $roles->perPage() + 1
                            @endphp
                            @foreach ($roles as $rol)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td>{{$rol->name}}</td>
                                    <td class="text-center">
                                        @if ($rol->name == 'ADMINISTRADOR SUPERIOR' || $rol->name == 'CLIENTE')
                                            @can('Ver Rol')
                                                <a href="{{ url('/admin/roles/' . $rol->id) }}" class="btn btn-outline-info btn-sm" title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endcan
                                        @else
                                            @can('Ver Rol')
                                                <a href="{{ url('/admin/roles/' . $rol->id) }}" class="btn btn-outline-info btn-sm" title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endcan
                                            
                                            @can('Asignar permiso al Rol')
                                                <a href="{{ url('/admin/roles/'. $rol->id.'/asignar') }}" class="btn btn-outline-warning btn-sm" title="Asignar permisos">
                                                    <i class="bi bi-shield-lock"></i>
                                                </a>
                                            @endcan
                                            
                                            @can('Editar Rol')
                                                <a href="{{ url('/admin/roles/' . $rol->id . '/edit') }}" class="btn btn-outline-success btn-sm" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endcan

                                            @can('Eliminar Rol')
                                                <form action="{{ url('/admin/roles/' . $rol->id) }}" method="POST" class="formulario-eliminar d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($roles->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $roles->firstItem() }} a {{ $roles->lastItem() }} de {{ $roles->total() }} registros
                            </div>
                            <div>
                                {{$roles->links('pagination::bootstrap-4')}}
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
                    text: "Este rol se eliminara definitivamente!",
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
        });
    </script>
@endsection