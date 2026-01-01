@extends('layouts.web')

@section('content')
    <!-- Best Sellers Section -->
    <section id="best-sellers" class="best-sellers section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Resultado de búsqueda para: {{$buscar ?? ''}}</h2>
            <p>Encuentra lo que buscas</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-5">
                @if ($productos->isEmpty())
                    <div class="col-12">
                        <div class="alert alert-warning text-center" role="alert">
                            No se encontraron productos que coincidan con tu búsqueda.
                        </div>
                    </div>
                @else
                    <!-- Product 2 -->
                    @foreach ($productos as $producto)
                        <div class="col-lg-3 col-md-6">
                            <div class="product-item">
                                <div class="product-image">
                                    @php
                                        // Buscamos la primer imagen que aparezca
                                        $imagen_producto = $producto->imagenes->first();
                                        // Solo traemos el campo imagen
                                        $imagen = $imagen_producto->imagen ?? '';
                                    @endphp
                                    <img src="{{asset('storage/' . $imagen)}}" alt="Product Image" class="img-fluid" loading="lazy">
                                    <div class="product-actions">
                                        <form action="{{url('/favoritos')}}" method="post">
                                            @csrf
                                            <input type="hidden" name="producto_id" value="{{$producto->id}}">
                                            <button type="submit" class="action-btn wishlist-btn">
                                                <i class="bi bi-heart"></i>
                                            </button>
                                        </form>
                                        <a href="{{ url('/producto_detalle/'.Crypt::encrypt($producto->id)) }}" class="action-btn quickview-btn">
                                            <i class="bi bi-zoom-in"></i>
                                        </a>
                                    </div>

                                    <form action="{{url('/carrito/agregar')}}" method="post">
                                        @csrf
                                        <input type="hidden" name="producto_id" value="{{$producto->id}}">
                                        <input type="hidden" name="precio_venta" value="{{$producto->precio_venta}}">
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="cart-btn">Agregar al carrito</button>
                                    </form>
                                </div>

                                <div class="product-info">
                                    <div class="product-category">{{$producto->nombre}}</div>
                                    <h4 class="product-name"><a href="{{ url('/producto_detalle/'.Crypt::encrypt($producto->id)) }}">
                                        {{ Str::limit($producto->descripcion_corta, 50) }}</a>
                                    </h4>
                                    <div class="product-rating">
                                        <div class="stars">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-half"></i>
                                        </div>
                                        <span class="rating-count">(38)</span>
                                    </div>
                                    <span class="badge bg-danger">{{$producto->stock}} cantidad disponible</span>
                                    <br><br>
                                    <div class="product-price">
                                        <span class="current-price">{{$ajuste->moneda.' '.number_format($producto->precio_venta, 2, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!-- End Product 2 -->

                    @if ($productos->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $productos->firstItem() }} a {{ $productos->lastItem() }} de {{ $productos->total() }} productos
                            </div>
                            <div>
                                {{$productos->appends(request()->except('page'))->links('pagination::bootstrap-4')}}
                            </div>
                        </div>
                    @endif
                @endif
            </div>

        </div>

    </section><!-- /Best Sellers Section -->
@endsection