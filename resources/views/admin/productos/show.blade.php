@extends('layouts.admin')

@section('content')

    <h1>Datos del producto: <b>{{$producto->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="" class="form-label">Categoría</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-tag-fill"></i> {{$producto->categoria->nombre}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="" class="form-label">Código del producto</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-upc"></i> {{$producto->codigo}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="" class="form-label">Nombre del producto</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-box"></i> {{$producto->nombre}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="" class="form-label">Descripción corta</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-list-task"></i> {{$producto->descripcion_corta}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-label">Precio de compra</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-currency-dollar"></i> {{number_format($producto->precio_compra, 2, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-label">Precio de venta</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-currency-dollar"></i> {{number_format($producto->precio_venta, 2, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Stock</label>
                                        <div class="input-group">
                                            <p><i class="bi bi-boxes"></i> {{$producto->stock}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <label for="" class="form-label">Descripción larga</label>
                                <p>
                                    {{-- Primeros 200 caracteres visibles --}}
                                    {{ Str::limit(strip_tags($producto->descripcion_larga), 200, '') }}

                                    {{-- El resto oculto --}}
                                    @php
                                        $resto = mb_substr(strip_tags($producto->descripcion_larga), 200);
                                    @endphp

                                    @if(!empty($resto))
                                        <span id="extra" style="display:none;">{{ $resto }}</span>
                                        <button id="mostrar_mas" type="button" class="btn btn-link">Mostrar más</button>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <h5>Imágenes del producto</h5>
                    <div class="row">
                        <div class="col-md-12 d-flex justify-content-center">
                            <div id="carouselExample" class="carousel slide carousel-fade" style="max-width: 500px; max-height: 300px;" data-bs-interval="3000">
                                <div class="carousel-inner">
                                    @foreach ($producto->imagenes as $imagen)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $imagen->imagen) }}" class="d-block w-100 rounded shadow">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>

                                <div class="carousel-indicators">
                                    @foreach ($producto->imagenes as $imagen)
                                        <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></button>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="row text-center">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/productos') }}" class="btn btn-secondary">Volver</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', () =>
        {
            const btn = document.getElementById('mostrar_mas');
            const extra = document.getElementById('extra');
            
            if (!btn || !extra) return;

            btn.addEventListener('click', () =>
            {
                const hidden = extra.style.display === 'none' || extra.style.display === '';
                extra.style.display = hidden ? 'inline' : 'none';
                btn.textContent = hidden ? 'Mostrar menos' : 'Mostrar más';
            });
        });
    </script>
@endsection