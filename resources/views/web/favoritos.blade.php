@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Mis productos favoritos</h1>
        </div>
    </div>

    <section id="account" class="account section">

        <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

            <!-- Mobile Menu Toggle -->
            <div class="mobile-menu d-lg-none mb-4">
                <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
                    <i class="bi bi-grid"></i>
                    <span>Menu</span>
                </button>
            </div>

            <div class="row g-4">
                <!-- Profile Menu -->
                <div class="col-lg-3">
                    <div class="profile-menu collapse d-lg-block" id="profileMenu">
                        <!-- User Info -->
                        <div class="user-info aos-init aos-animate" data-aos="fade-right">
                            <div class="user-avatar">
                                <img src="{{ asset('storage/' . $ajuste->logo_tipo) }}" alt="Profile" loading="lazy">
                                <span class="status-badge"><i class="bi bi-shield-check"></i></span>
                            </div>
                            <h4>{{ Auth::user()->nombre . ' ' . Auth::user()->apellido }}</h4>
                            <div class="user-status">
                                <i class="bi bi-award"></i>
                                <span>{{ Auth::user()->roles()->pluck('name')->implode(', ') }}</span>
                            </div>
                        </div>

                        <!-- Navigation Menu -->
                        <nav class="menu-nav">
                            <ul class="nav flex-column" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#orders" aria-selected="true"
                                        role="tab">
                                        <i class="bi bi-heart"></i>
                                        <span>Total de favoritos</span>
                                        <span class="badge">{{ $productos_favoritos->total() }}</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="col-lg-9">
                    <div class="content-area">
                        <div class="tab-content">
                            <!-- Orders Tab -->
                            <div class="tab-pane fade show active" id="orders" role="tabpanel">
                                <div class="section-header aos-init aos-animate" data-aos="fade-up">
                                    <h2>Mis productos favoritos</h2>
                                </div>

                                <div class="wishlist-grid">
                                    @foreach ($productos_favoritos as $favorito)
                                        <div class="wishlist-card aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                                            <div class="wishlist-image">
                                                @php
                                                    // Buscamos la primer imagen que aparezca
                                                    $imagen_producto = $favorito->producto->imagenes->first();
                                                    // Solo traemos el campo imagen
                                                    $imagen = $imagen_producto->imagen ?? '';
                                                @endphp
                                                <img src="{{asset('storage/'.$imagen)}}" alt="Product" loading="lazy">
                                                <form action="{{ url('/favoritos/'.$favorito->id ) }}" method="POST" class="formulario-eliminar d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-remove" title="Quitar de mis favoritos">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                                <div class="sale-badge">{{$favorito->producto->stock}} disponibles</div>
                                            </div>
                                            <div class="wishlist-content">
                                                <h4>{{$favorito->producto->nombre}}</h4>
                                                <h4 class="product-name"><a href="{{ url('/producto_detalle/'. $favorito->producto->id) }}">
                                                    {{ Str::limit($favorito->producto->descripcion_corta, 50) }}</a>
                                                </h4>
                                                <div class="product-meta">
                                                    <div class="rating">
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-half"></i>
                                                        <span>(4.5)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span class="current">{{$ajuste->moneda.' '.number_format($favorito->producto->precio_venta, 2, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                                <form action="{{url('/carrito/agregar')}}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="producto_id" value="{{$favorito->producto->id}}">
                                                    <input type="hidden" name="precio_venta" value="{{$favorito->producto->precio_venta}}">
                                                    <input type="hidden" name="cantidad" value="1">
                                                    <button type="submit" class="btn-add-cart">Agregar al carrito</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($productos_favoritos->hasPages())
                                    <div class="pagination-wrapper aos-init aos-animate" data-aos="fade-up">
                                        {{-- Botón anterior --}}
                                        @if ($productos_favoritos->onFirstPage())
                                            <button type="button" class="btn-prev" disabled>
                                                <i class="bi bi-chevron-left"></i>
                                            </button>
                                        @else
                                            <a href="{{ $productos_favoritos->previousPageUrl() }}" class="btn-prev">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                        @endif

                                        {{-- Números de página --}}
                                        <div class="page-numbers">
                                            @foreach ($productos_favoritos->links()->elements[0] ?? [] as $page => $url)
                                                @if ($page == $productos_favoritos->currentPage())
                                                    <button type="button" class="active">{{ $page }}</button>
                                                @else
                                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                                @endif
                                            @endforeach
                                        </div>

                                        {{-- Botón siguiente --}}
                                        @if ($productos_favoritos->hasMorePages())
                                            <a href="{{ $productos_favoritos->nextPageUrl() }}" class="btn-next">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        @else
                                            <button type="button" class="btn-next" disabled>
                                                <i class="bi bi-chevron-right"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section>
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
                    text: "Este producto se quitara de tus favoritos!",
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