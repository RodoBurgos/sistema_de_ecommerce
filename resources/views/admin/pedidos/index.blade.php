@extends('layouts.admin')

@section('content')

    <h1>Listado de pedidos de los clientes</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Pedidos registrados</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{url('/admin/pedidos')}}" method="GET" class="mt-3">
                                <div class="input-group mb-3">
                                    <input type="text" name="buscar" value="{{ $_REQUEST['buscar'] ?? '' }}" class="form-control" placeholder="Buscar...">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{url('/admin/pedidos')}}" class="btn btn-secondary"><i class="bi bi-trash"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Cliente</th>
                                <th class="text-center">Dirección de envío</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Estado del pago</th>
                                <th class="text-center">Estado de la orden</th>
                                <th class="text-center">Descripción del producto</th>
                                <th class="text-center" style="width: 120px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($ordenes->currentPage() - 1) * $ordenes->perPage() + 1
                            @endphp
                            @foreach ($ordenes as $orden)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td>{{$orden->usuario->apellido.' '.$orden->usuario->nombre}}</td>
                                    <td>{{ Str::limit(strip_tags($orden->direccion_envio), 20, '') }}...</td>
                                    <td>{{number_format($orden->total, 2, ',', '.')}}</td>
                                    <td>{{$orden->estado_pago}}</td>
                                    <td>{{$orden->estado_orden}}</td>
                                    <td>
                                        <ul>
                                            @foreach ($orden->detalles as $detalle)
                                                <li>
                                                    {{$detalle->producto->nombre}} - 
                                                    Cantidad: {{$detalle->cantidad}} -
                                                    Precio: {{$detalle->precio}}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        @can('Crear Pedido')    
                                            <a href="{{ url('/admin/pedidos/' . $orden->id .'/create') }}" 
                                                class="@if($orden->estado_orden == 'PROCESANDO') btn btn-outline-success btn-sm py-0 px-1 @else btn btn-outline-info btn-sm py-0 px-1 @endif">
                                                <i class="bi bi-truck"></i>
                                                @if($orden->estado_orden == 'PROCESANDO') Tomar pedido @else Ver pedido @endif
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($ordenes->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $ordenes->firstItem() }} a {{ $ordenes->lastItem() }} de {{ $ordenes->total() }} registros
                            </div>
                            <div>
                                {{$ordenes->links('pagination::bootstrap-4')}}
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