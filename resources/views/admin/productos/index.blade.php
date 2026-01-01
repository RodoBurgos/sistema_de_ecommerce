@extends('layouts.admin')

@section('content')

    <h1>Listado de productos</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Productos registrados
                        @can('Crear Producto')    
                            <a href="{{ url('/admin/productos/create') }}" style="float: right;" class="btn btn-primary">
                                <i class="bi bi-plus"></i> Crear nuevo
                            </a>
                        @endcan
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{url('/admin/productos')}}" method="GET" class="mt-3">
                                <div class="input-group mb-3">
                                    <input type="text" name="buscar" value="{{ $_REQUEST['buscar'] ?? '' }}" class="form-control" placeholder="Buscar...">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{url('/admin/productos')}}" class="btn btn-secondary"><i class="bi bi-trash"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Categoría</th>
                                <th class="text-center">Código</th>
                                <th class="text-center">Nombre</th>
                                <th class="text-center">Precio de compra</th>
                                <th class="text-center">Precio de venta</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($productos->currentPage() - 1) * $productos->perPage() + 1
                            @endphp
                            @foreach ($productos as $producto)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td class="text-center">{{$producto->categoria->nombre}}</td>
                                    <td class="text-center">{{$producto->codigo}}</td>
                                    <td>{{$producto->nombre}}</td>
                                    <td class="text-center">${{ number_format($producto->precio_compra, 2, ',', '.') }}</td>
                                    <td class="text-center">${{ number_format($producto->precio_venta, 2, ',', '.') }}</td>
                                    <td class="text-center">{{$producto->stock}}</td>
                                    <td class="text-center">
                                        @can('Ver Producto')    
                                            <a href="{{ url('/admin/productos/' . $producto->id) }}" class="btn btn-outline-info btn-sm" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endcan

                                        @can('Gestionar imágenes del Producto')    
                                            <a href="{{ url('/admin/productos/' . $producto->id . '/cargar_imagenes') }}" class="btn btn-outline-warning btn-sm" title="Imágenes">
                                                <i class="bi bi-image"></i>
                                            </a>
                                        @endcan

                                        @can('Editar Producto')
                                            <a href="{{ url('/admin/productos/' . $producto->id . '/edit') }}" class="btn btn-outline-success btn-sm" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        
                                        @can('Eliminar Producto')    
                                            <form action="{{ url('/admin/productos/' . $producto->id) }}" method="POST" class="formulario-eliminar d-inline-block">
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

                    @if ($productos->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $productos->firstItem() }} a {{ $productos->lastItem() }} de {{ $productos->total() }} registros
                            </div>
                            <div>
                                {{$productos->links('pagination::bootstrap-4')}}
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
                    text: "Este producto se eliminara definitivamente!",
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