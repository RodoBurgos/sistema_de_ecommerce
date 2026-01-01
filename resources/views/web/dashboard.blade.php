@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Mi cuenta</h1>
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
                                        <i class="bi bi-box-seam"></i>
                                        <span>Mis pedidos</span>
                                        <span class="badge">{{ $pedidos->total() }}</span>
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
                                    <h2>Mis pedidos</h2>
                                </div>

                                <div class="orders-grid">
                                    @foreach ($pedidos as $pedido)
                                        <!-- Order Card 1 -->
                                        <div class="order-card aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                                            <div class="order-header">
                                                <div class="order-id">
                                                    <span class="label">Order ID:</span>
                                                    <span class="value">#ORD-{{$pedido->id}}</span>
                                                </div>
                                                <div class="order-date">Fecha de la orden: {{$pedido->created_at}}</div>
                                            </div>
                                            <div class="order-content">
                                                <div class="product-grid">
                                                    @php
                                                        $contador_items = 0;
                                                    @endphp
                                                    @foreach ($pedido->detalles as $detalle)
                                                        @php
                                                            $contador_items = $contador_items + 1;

                                                            // Buscamos la primer imagen que aparezca
                                                            $imagen_producto = $detalle->producto->imagenes->first();
                                                            // Solo traemos el campo imagen
                                                            $imagen = $imagen_producto->imagen ?? '';
                                                        @endphp

                                                        <img src="{{asset('storage/'.$imagen)}}" alt="Product" loading="lazy">
                                                    @endforeach
                                                </div>

                                                <div class="order-info">
                                                    <div class="info-row">
                                                        <span>Estado de la orden</span>
                                                        <span class="status @if($pedido->estado_orden == 'PROCESANDO') processing @else badge bg-success @endif">
                                                            {{ $pedido->estado_orden }}
                                                        </span>

                                                    </div>
                                                    <div class="info-row">
                                                        <span>Items</span>
                                                        <span>{{$contador_items}} productos</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span>Total</span>
                                                        <span class="price">{{ $ajuste->moneda.' '.number_format($pedido->total, 2, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="order-footer">
                                                <button type="button" class="btn-track" data-bs-toggle="collapse"
                                                    data-bs-target="#tracking-{{$pedido->id}}" aria-expanded="false">Seguimiento del pedido</button>
                                                <button type="button" class="btn-details" data-bs-toggle="collapse"
                                                    data-bs-target="#details-{{$pedido->id}}" aria-expanded="false">Detalle del pedido</button>
                                            </div>

                                            <!-- Order Tracking -->
                                            <div class="collapse tracking-info" id="tracking-{{$pedido->id}}">
                                                <div class="tracking-timeline">
                                                    <div class="timeline-item completed">
                                                        <div class="timeline-icon">
                                                            <i class="bi bi-check-circle-fill"></i>
                                                        </div>

                                                        @if ($pedido->estado_orden == 'ENVIADO')
                                                            <div class="timeline-content">
                                                                <h5>Pedido enviado</h5>
                                                                <p>{!! $pedido->nota !!}</p>
                                                                <span class="timeline-date">Fecha de envío: {{$pedido->updated_at}}</span>
                                                            </div>
                                                        @else
                                                            <div class="timeline-item active">
                                                                <div class="timeline-icon">
                                                                    <i class="bi bi-box-seam"></i>
                                                                </div>
                                                                <div class="timeline-content">
                                                                    <h5>Procesando el envío</h5>
                                                                    <p>Estamos trabajando en el envío, espere una notificación en su correo.</p>
                                                                    <span class="timeline-date">Fecha de registro: {{$pedido->created_at}}</span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="timeline-item">
                                                        <div class="timeline-icon">
                                                            <i class="bi bi-house-door"></i>
                                                        </div>
                                                        <div class="timeline-content">
                                                            <h5>Orden creada</h5>
                                                            <p>Fecha de compra: {{$pedido->updated_at}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Order Details -->
                                            <div class="collapse order-details" id="details-{{$pedido->id}}">
                                                <div class="details-content">
                                                    <div class="detail-section">
                                                        <h5>Información de la orden</h5>
                                                    </div>

                                                    <div class="detail-section">
                                                        <h5>Productos ({{$contador_items}})</h5>
                                                        <div class="order-items">
                                                            @foreach ($pedido->detalles as $detalle)
                                                                @php
                                                                    // Buscamos la primer imagen que aparezca
                                                                    $imagen_producto = $detalle->producto->imagenes->first();
                                                                    // Solo traemos el campo imagen
                                                                    $imagen = $imagen_producto->imagen ?? '';
                                                                @endphp

                                                                <div class="item">
                                                                    <img src="{{asset('storage/'.$imagen)}}" alt="Product" loading="lazy">
                                                                    <div class="item-info">
                                                                        <h6>{{$detalle->producto->nombre}}</h6>
                                                                        <div class="item-meta">
                                                                            <span class="sku">{{$detalle->producto->descripcion_corta}}</span>
                                                                            <span class="qty">Cantidad: {{$detalle->cantidad}}</span>
                                                                            <span class="qty">Precio Unitario: {{ $ajuste->moneda.' '.number_format($detalle->precio, 2, ',', '.') }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="item-price">{{ $ajuste->moneda.' '.number_format($detalle->sub_total, 2, ',', '.') }}</div>
                                                                </div>                     
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <div class="detail-section">
                                                        <h5>Detalle del precio</h5>
                                                        <div class="price-breakdown">
                                                            <div class="price-row total">
                                                                <span>Total</span>
                                                                <span>{{ $ajuste->moneda.' '.number_format($pedido->total, 2, ',', '.') }}</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="detail-section">
                                                        <h5>Dirección de envío</h5>
                                                        <div class="address-info">
                                                            <p><i class="bi bi-geo-alt"></i> {{$pedido->direccion_envio}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Pagination -->
                                @if ($pedidos->hasPages())
                                    <div class="pagination-wrapper aos-init aos-animate" data-aos="fade-up">
                                        {{-- Botón anterior --}}
                                        @if ($pedidos->onFirstPage())
                                            <button type="button" class="btn-prev" disabled>
                                                <i class="bi bi-chevron-left"></i>
                                            </button>
                                        @else
                                            <a href="{{ $pedidos->previousPageUrl() }}" class="btn-prev">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                        @endif

                                        {{-- Números de página --}}
                                        <div class="page-numbers">
                                            @foreach ($pedidos->links()->elements[0] ?? [] as $page => $url)
                                                @if ($page == $pedidos->currentPage())
                                                    <button type="button" class="active">{{ $page }}</button>
                                                @else
                                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                                @endif
                                            @endforeach
                                        </div>

                                        {{-- Botón siguiente --}}
                                        @if ($pedidos->hasMorePages())
                                            <a href="{{ $pedidos->nextPageUrl() }}" class="btn-next">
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
