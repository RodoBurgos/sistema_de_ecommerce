@extends('layouts.admin')

@section('content')

    <h1>Listado de categorías</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Categorías registradas
                        @can('Crear Categoría')    
                            <a href="{{ url('/admin/categorias/create') }}" style="float: right;" class="btn btn-primary">
                                <i class="bi bi-plus"></i> Crear nuevo
                            </a>
                        @endcan
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{url('/admin/categorias')}}" method="GET" class="mt-3">
                                <div class="input-group mb-3">
                                    <input type="text" name="buscar" value="{{ $_REQUEST['buscar'] ?? '' }}" class="form-control" placeholder="Buscar...">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{url('/admin/categorias')}}" class="btn btn-secondary"><i class="bi bi-trash"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="width: 50px;">Nº</th>
                                <th style="width: 100px;">Categoría</th>
                                <th style="width: 120px;">Slug</th>
                                <th style="width: 250px;">Descripción</th>
                                <th class="text-center" style="width: 120px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($categorias->currentPage() - 1) * $categorias->perPage() + 1
                            @endphp
                            @foreach ($categorias as $categoria)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td>{{$categoria->nombre}}</td>
                                    <td>{{$categoria->slug}}</td>
                                    <td class="text-truncate" style="max-width:200px;">{{$categoria->descripcion}}</td>
                                    <td class="text-center">
                                        @can('Ver Categoría')
                                            <a href="{{ url('/admin/categorias/' . $categoria->id) }}"
                                                class="btn btn-outline-info btn-sm"
                                                title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endcan

                                        @can('Editar Categoría')                                         
                                            <a href="{{ url('/admin/categorias/' . $categoria->id . '/edit') }}"
                                                class="btn btn-outline-success btn-sm"
                                                title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan

                                        @can('Eliminar Categoría')        
                                            <form action="{{ url('/admin/categorias/' . $categoria->id) }}" method="POST" class="formulario-eliminar d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($categorias->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $categorias->firstItem() }} a {{ $categorias->lastItem() }} de {{ $categorias->total() }} registros
                            </div>
                            <div>
                                {{$categorias->links('pagination::bootstrap-4')}}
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
                    text: "Esta categoría se eliminara definitivamente!",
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