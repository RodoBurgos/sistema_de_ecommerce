@extends('layouts.web')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div class="hero-container">
            <div class="hero-content">
                <div class="content-wrapper" data-aos="fade-up" data-aos-delay="100">
                    <h1 class="hero-title">Descubre productos increíbles</h1>
                    <p class="hero-description">Descubre nuestra selección seleccionada de artículos premium diseñados para
                        mejorar tu estilo de vida. Desde moda hasta tecnología, encuentra todo lo que necesitas con ofertas
                        exclusivas y envíos rápidos.</p>
                    <div class="hero-actions" data-aos="fade-up" data-aos-delay="200">
                        <a href="#categories" class="btn-secondary">Explorar Categorías</a>
                    </div>
                    <div class="features-list" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-item">
                            <i class="bi bi-truck"></i>
                            <span>Envío gratuito</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-award"></i>
                            <span>Garantía de calidad</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-headset"></i>
                            <span>Soporte 24/7</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-visuals">
                <div class="product-showcase" data-aos="fade-left" data-aos-delay="200">
                    <div class="product-card featured">
                        <img src="assets/img/product/product-2.webp" alt="Featured Product" class="img-fluid">
                        <div class="product-badge">Best Seller</div>
                        <div class="product-info">
                            <h4>Premium Wireless Headphones</h4>
                            <div class="price">
                                <span class="sale-price">$299</span>
                                <span class="original-price">$399</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-grid">
                        <div class="product-mini" data-aos="zoom-in" data-aos-delay="400">
                            <img src="assets/img/product/product-3.webp" alt="Product" class="img-fluid">
                            <span class="mini-price">$89</span>
                        </div>
                        <div class="product-mini" data-aos="zoom-in" data-aos-delay="500">
                            <img src="assets/img/product/product-5.webp" alt="Product" class="img-fluid">
                            <span class="mini-price">$149</span>
                        </div>
                    </div>
                </div>

                <div class="floating-elements">
                    <div class="floating-icon cart" data-aos="fade-up" data-aos-delay="600">
                        <i class="bi bi-cart3"></i>
                        <span class="notification-dot">3</span>
                    </div>
                    <div class="floating-icon wishlist" data-aos="fade-up" data-aos-delay="700">
                        <i class="bi bi-heart"></i>
                    </div>
                    <div class="floating-icon search" data-aos="fade-up" data-aos-delay="800">
                        <i class="bi bi-search"></i>
                    </div>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- Best Sellers Section -->
    <section id="best-sellers" class="best-sellers section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Explora nuestros productos</h2>
            <p>Encuentra lo que buscas</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-5">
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
                                    <a href="{{ url('/producto_detalle/'. $producto->id) }}" class="action-btn quickview-btn">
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
                                <h4 class="product-name"><a href="{{ url('/producto_detalle/'. $producto->id) }}">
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
                            {{$productos->links('pagination::bootstrap-4')}}
                        </div>
                    </div>
                @endif
            </div>

        </div>

    </section><!-- /Best Sellers Section -->

    <!-- Cards Section -->
    <section id="cards" class="cards section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">
                @foreach($categorias as $categoria)
                    <div class="col-lg-4 col-md-6 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                        <div class="product-category">
                            <h3 class="category-title">
                                <i class="bi bi-heart"></i> {{ $categoria->nombre }}
                            </h3>
                            <div class="product-list">
                                @foreach($categoria->productos as $producto)
                                    @php
                                        // Buscamos la primer imagen que aparezca
                                        $imagen_producto = $producto->imagenes->first();
                                        // Solo traemos el campo imagen
                                        $imagen = $imagen_producto->imagen ?? '';
                                    @endphp
                                    <div class="product-card">
                                        <div class="product-image">
                                            {{-- <img src="{{ asset('storage/'.$imagen) }}" alt="{{ $producto->nombre }}" class="img-fluid"> --}}
                                            <img src="assets/img/product/product-5.webp" alt="{{ $producto->nombre }}" class="img-fluid">
                                        </div>
                                        <div class="product-info">
                                            <h4 class="product-name">{{ $producto->nombre }}</h4>
                                            <p class="text-muted">{{$producto->descripcion_corta}}</p>
                                            <div class="product-price">
                                                <span class="current-price">{{$ajuste->moneda.' '.number_format($producto->precio_venta, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </section><!-- /Cards Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row featured-products-row" data-aos="fade-up" data-aos-delay="500">
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="product-showcase">
                        <div class="product-image">
                            <img src="assets/img/product/product-5.webp" alt="Featured Product" class="img-fluid">
                            <div class="discount-badge">-45%</div>
                        </div>
                        <div class="product-details">
                            <h6>Premium Wireless Headphones</h6>
                            <div class="price-section">
                                <span class="original-price">$129</span>
                                <span class="sale-price">$71</span>
                            </div>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span class="rating-count">(324)</span>
                            </div>
                        </div>
                    </div>
                </div><!-- End Product Showcase -->

                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="150">
                    <div class="product-showcase">
                        <div class="product-image">
                            <img src="assets/img/product/product-7.webp" alt="Featured Product" class="img-fluid">
                            <div class="discount-badge">-60%</div>
                        </div>
                        <div class="product-details">
                            <h6>Smart Fitness Tracker</h6>
                            <div class="price-section">
                                <span class="original-price">$89</span>
                                <span class="sale-price">$36</span>
                            </div>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span class="rating-count">(198)</span>
                            </div>
                        </div>
                    </div>
                </div><!-- End Product Showcase -->

                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="product-showcase">
                        <div class="product-image">
                            <img src="assets/img/product/product-11.webp" alt="Featured Product" class="img-fluid">
                            <div class="discount-badge">-35%</div>
                        </div>
                        <div class="product-details">
                            <h6>Luxury Travel Backpack</h6>
                            <div class="price-section">
                                <span class="original-price">$159</span>
                                <span class="sale-price">$103</span>
                            </div>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span class="rating-count">(267)</span>
                            </div>
                        </div>
                    </div>
                </div><!-- End Product Showcase -->

                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="250">
                    <div class="product-showcase">
                        <div class="product-image">
                            <img src="assets/img/product/product-1.webp" alt="Featured Product" class="img-fluid">
                            <div class="discount-badge">-55%</div>
                        </div>
                        <div class="product-details">
                            <h6>Artisan Coffee Mug Set</h6>
                            <div class="price-section">
                                <span class="original-price">$75</span>
                                <span class="sale-price">$34</span>
                            </div>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star"></i>
                                <span class="rating-count">(142)</span>
                            </div>
                        </div>
                    </div>
                </div><!-- End Product Showcase -->
            </div>

        </div>

    </section><!-- /Call To Action Section -->
@endsection
