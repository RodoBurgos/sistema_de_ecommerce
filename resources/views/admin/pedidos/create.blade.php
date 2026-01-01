@extends('layouts.admin')

@section('content')

    <h1>Pedido Nº <b>{{$orden->id}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Datos del pedido</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label for=""><i class="bi bi-file-person-fill"></i> Cliente</label>
                            <p>{{$orden->usuario->nombre.' '.$orden->usuario->apellido}}</p>
                        </div>
                        <div class="col-md-3">
                            <label for=""><i class="bi bi-cash-coin"></i> Total del pedido</label>
                            <p>{{$ajuste->moneda.' '.number_format($orden->total, 2, ',', '.')}}</p>
                        </div>
                        <div class="col-md-3">
                            <label for=""><i class="bi bi-cash-coin"></i> Estado del pago</label>
                            <p>{{$orden->estado_pago}}</p>
                        </div>
                        <div class="col-md-3">
                            <label for=""><i class="bi bi-cash-coin"></i> Estado de la orden</label>
                            <p class="@if ($orden->estado_orden == 'PROCESANDO') text-warning fw-bold @else text-success fw-bold fs-4 text-uppercase @endif">
                                {{$orden->estado_orden}}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label for=""><i class="bi bi-geo-alt-fill"></i> Dirección de envío</label>
                            <p>{{$orden->direccion_envio}}</p>
                        </div>
                    </div>

                    <hr>
                    <h5>Detalle del pedido</h5>

                    <div class="row">
                        <table class="table table-bordered table-hover table-striped table-sm">
                            <thead>
                                <tr>
                                    <td class="text-center">Nº</td>
                                    <th class="text-center">Imagen</th>
                                    <td>Producto</td>
                                    <td class="text-center">Cantidad</td>
                                    <td class="text-center">Precio Unitario</td>
                                    <td class="text-center">Subtotal</td>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach ($orden->detalles as $detalle)
                                    <tr>
                                        <td class="text-center">{{$contador++}}</td>
                                        <td class="text-center">
                                            @php
                                                // Buscamos la primer imagen que aparezca
                                                $imagen_producto = $detalle->producto->imagenes->first();
                                                // Solo traemos el campo imagen
                                                $imagen = $imagen_producto->imagen ?? '';
                                            @endphp

                                            <img src="{{asset('storage/' . $imagen)}}" alt="Product" width="200px" loading="lazy">
                                        </td>
                                        <td>
                                            <h5><a href="{{url('/admin/productos/'.$detalle->producto->id)}}">{{$detalle->producto->nombre}}</a></h5>
                                            <br>
                                            <small>{{$detalle->producto->descripcion_corta}}</small>
                                        </td>
                                        <td class="text-center">{{$detalle->cantidad}}</td>
                                        <td class="text-center">{{ $ajuste->moneda.' '.number_format($detalle->precio, 2, ',', '.') }}</td>
                                        <td class="text-center">{{ $ajuste->moneda.' '.number_format($detalle->sub_total, 2, ',', '.')}}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="5" style="text-align: right;">TOTAL:</th>
                                    <th style="text-align: right;">{{$ajuste->moneda.' '.number_format($orden->total, 2, ',', '.')}}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if ($orden->estado_orden == 'PROCESANDO')
                        <hr>
                        <h5>Tomar el pedido</h5>

                        <form action="{{url('/admin/pedidos/'.$orden->id.'/tomar_pedido')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">  
                                    <div class="form-group">
                                        <label for="" class="form-label">Nota <b style="color: red;">*</b></label>
                                        <div class="editor-wrapper">
                                            <textarea id="nota" name="nota" placeholder="Descripción detallada del envío de la orden">{{old('nota')}}</textarea>
                                        </div>
                                        @error('nota')
                                            <small style="color: red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <a href="{{ url('/admin/pedidos') }}" class="btn btn-secondary">Cancelar</a>
                                        @can('Procesar Pedido')    
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-floppy-fill"></i> Registrar
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        $(document).ready(function()
        {
            // Esto es para la descripción
            ClassicEditor
                .create(document.querySelector('#nota'),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                            'link', 'bulletedList', 'numberedList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'blockQuote', 'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo', '|',
                            'fontBackgroundColor', 'fontColor', 'fontSize', 'fontFamily', '|',
                            'code', 'codeBlock', 'htmlEmbed', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'es'
                })
                .then(editor => {
                    // Forzar responsive después de crear el editor
                    const editorEl = editor.ui.view.element;
                    editorEl.style.width = '100%';
                    editorEl.querySelector('.ck-editor__editable').style.width = '100%';
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection