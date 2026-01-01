@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Carrito de compras</h1>
        </div>
    </div>

        <section id="cart" class="cart section">

            <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

                <div class="row">
                    <div class="col-lg-8 aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
                        <div class="cart-items">
                            <div class="cart-header d-none d-lg-block">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <h5>Producto</h5>
                                    </div>
                                    <div class="col-lg-2 text-center">
                                        <h5>Precio</h5>
                                    </div>
                                    <div class="col-lg-2 text-center">
                                        <h5>Cantidad</h5>
                                    </div>
                                    <div class="col-lg-2 text-center">
                                        <h5>SubTotal</h5>
                                    </div>
                                </div>
                            </div>

                            @php
                                $total = 0;
                            @endphp

                            @foreach ($carritos as $carrito)
                                @php
                                    $total += $carrito->sub_total;
                                @endphp

                                <!-- Cart Item 1 -->
                                <div class="cart-item">
                                    <div class="row align-items-center">
                                        <div class="col-lg-6 col-12 mt-3 mt-lg-0 mb-lg-0 mb-3">
                                            <div class="product-info d-flex align-items-center">
                                                <div class="product-image">
                                                    @php
                                                        // Buscamos la primer imagen que aparezca
                                                        $imagen_producto = $carrito->producto->imagenes->first();
                                                        // Solo traemos el campo imagen
                                                        $imagen = $imagen_producto->imagen ?? '';
                                                    @endphp
                                                    <img src="{{asset('storage/' . $imagen)}}" alt="Product" class="img-fluid" loading="lazy">
                                                </div>

                                                <div class="product-details">
                                                    <h6 class="product-title">{{$carrito->producto->nombre}}</h6>
                                                    <div class="product-meta">
                                                        <span class="product-color">{{$carrito->producto->stock}} disponibles</span>
                                                    </div>

                                                    <form action="{{ route('web.carrito.destroy', $carrito->id) }}" method="POST" class="form-eliminar">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-outline-danger btn-sm" type="submit">
                                                            <i class="bi bi-trash"></i> Quitar
                                                        </button>
                                                    </form>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                            <div class="price-tag">
                                                <span class="current-price">{{$ajuste->moneda.' '.number_format($carrito->precio_venta, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                            <form action="{{ route('web.carrito.update', $carrito->id) }}" method="POST" class="form-actualizar">
                                                <div class="quantity-selector">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="quantity-btn decrease">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input type="number" id="cantidad-{{ $carrito->id }}" name="cantidad" class="quantity-input" value="{{$carrito->cantidad}}" min="1" max="{{$carrito->producto->stock}}">
                                                    <button type="submit" class="quantity-btn increase">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                            <div class="item-total">
                                                <span>{{$ajuste->moneda.' '.number_format($carrito->sub_total, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- End Cart Item -->
                            @endforeach

                            <div class="cart-actions">
                                <div class="row">
                                    <div class="col-lg-6 mb-3 mb-lg-0">
                                    
                                    </div>
                                    <div class="col-lg-6 text-md-end">
                                        <form action="{{ route('web.carrito.vaciar_carrito') }}" method="POST" class="form-vaciar-carrito">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-remove">
                                                <i class="bi bi-trash"></i> Vaciar carrito
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4 mt-lg-0 aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
                        <form action="{{url('/pagar')}}" method="POST" id="formPago">
                            @csrf
                            <div class="cart-summary">
                                <h4 class="summary-title">Resumen del pedido</h4>

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre completo</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{Auth::user()->nombre.' '.Auth::user()->apellido}}" readonly>
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Dirección de envío</label>
                                    <input type="text" class="form-control" id="direccion_envio" name="direccion_envio" value="{{ old('direccion_envio')}}">
                                    @error('direccion_envio')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>

                                <div class="payment-methods mt-3">
                                    <p class="payment-title">Método de pago</p>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metodo" id="tarjeta" value="TARJETA">
                                        <label class="form-check-label" for="tarjeta">
                                            <i class="bi bi-credit-card"></i> Tarjeta de débito
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metodo" id="efectivo" value="EFECTIVO">
                                        <label class="form-check-label" for="efectivo">
                                            <i class="bi bi-wallet2"></i> Efectivo
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metodo" id="qr" value="QR">
                                        <label class="form-check-label" for="qr">
                                            <i class="bi bi-qr-code"></i> QR (MercadoPago)
                                        </label>
                                    </div>

                                    @error('metodo')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>

                                {{-- Campos tarjeta --}}
                                <div id="camposTarjeta" class="mt-3 d-none">

                                    <div class="mb-3">
                                        <label for="numero" class="form-label">Marca de la tarjeta</label>
                                        <input type="text" class="form-control" id="tipo_tarjeta" name="tipo_tarjeta" >
                                        @error('tipo_tarjeta')
                                            <small style="color: red">{{$message}}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="numero" class="form-label">Número de tarjeta de débito</label>
                                        <input type="text" class="form-control" id="numero" name="numero" maxlength="16" pattern="\d{16}">
                                        <small class="text-muted">Debe contener 16 dígitos</small>
                                        @error('numero')
                                            <small style="color: red">{{$message}}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="expiracion" class="form-label">Fecha de vencimiento (MM/AA)</label>
                                        <input type="text" class="form-control" id="expiracion" name="expiracion" placeholder="MM/AA" pattern="(0[1-9]|1[0-2])\/\d{2}">
                                        @error('expiracion')
                                            <small style="color: red">{{$message}}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="cvv" class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="cvv" name="cvv" maxlength="3" pattern="\d{3}">
                                        @error('cvv')
                                            <small style="color: red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- QR MercadoPago --}}
                                <div id="camposQR" class="mt-3 d-none text-center">
                                    <p>Escaneá el código QR para pagar con MercadoPago:</p>
                                    <img src="{{ $qr_url ?? '' }}" alt="QR MercadoPago" class="img-fluid" style="max-width:250px;">
                                </div>

                                <div class="summary-total">
                                    <span class="summary-label">Total</span>
                                    <span class="summary-value">
                                        {{ $ajuste->moneda.' '.number_format($total, 2, ',', '.') }}
                                    </span>
                                    <input type="hidden" name="total" value="{{$total}}">
                                </div>

                                <div class="checkout-button mt-3">
                                    <button type="submit" class="btn btn-accent w-100">
                                        Realizar el pago <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>

                                <div class="continue-shopping mt-2">
                                    <a href="{{ url('/') }}" class="btn btn-link w-100">
                                        <i class="bi bi-arrow-left"></i> Continuar comprando
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </section>
@endsection

@section('js')
    <script>
        $(document).ready(function()
        {
            // Actualizar la cantidad, el subtotal y total
            $(document).on('submit', '.form-actualizar', function(e)
            {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let token = form.find('input[name="_token"]').val();
                let cantidad = form.find('input[name="cantidad"]').val();
                
                $.ajax(
                {
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'PUT',
                        _token: token,
                        cantidad: cantidad
                    },
                    success: function(response)
                    {
                        if (response.success)
                        {
                            // Refresca la página sin mostrar mensaje
                            location.reload();
                        }
                    },
                    error: function(xhr)
                    {
                        Toastify({
                            text: "Error: No se pudo actualizar la cantidad",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "center",
                            backgroundColor: "linear-gradient(to right, #e52d27, #b31217)"
                        }).showToast();
                    }
                });
            });

            // Eliminar producto del carrito
            $(document).on('submit', '.form-eliminar', function(e)
            {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let token = form.find('input[name="_token"]').val();
                
                $.ajax(
                {
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: token
                    },
                    success: function(response)
                    {
                        if (response.success) {
                            // Refresca la página sin mostrar mensaje
                            location.reload();
                        }
                    },
                    error: function(xhr)
                    {
                        //  Solo mostramos error si falla
                        Toastify({
                            text: "Error: No se pudo quitar el producto del carrito",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "center",
                            backgroundColor: "linear-gradient(to right, #e52d27, #b31217)"
                        }).showToast();
                    }
                });
            });

            // Vaciar carrito
            $(document).on('submit', '.form-vaciar-carrito', function(e)
            {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let token = form.find('input[name="_token"]').val();
                
                $.ajax(
                {
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'POST',
                        _token: token
                    },
                    success: function(response)
                    {
                        if (response.success)
                        {
                            // Refresca la página sin mostrar mensaje
                            location.reload();
                        }
                    },
                    error: function(xhr)
                    {
                        Toastify({
                            text: "Error: No se pudo vaciar el carrito",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "center",
                            backgroundColor: "linear-gradient(to right, #e52d27, #b31217)"
                        }).showToast();
                    }
                });
            });

            // Muestra el formulario para la tarjeta y mostrar el QR
            const radios = document.querySelectorAll('input[name="metodo"]');
            const camposTarjeta = document.getElementById('camposTarjeta');
            const camposQR = document.getElementById('camposQR');

            radios.forEach(radio => {
                radio.addEventListener('change', function()
                {
                    if (this.value === 'TARJETA')
                    {
                        camposTarjeta.classList.remove('d-none');
                        camposQR.classList.add('d-none');
                    }
                    else if (this.value === 'QR')
                    {
                        camposQR.classList.remove('d-none');
                        camposTarjeta.classList.add('d-none');
                    }
                    else
                    {
                        camposTarjeta.classList.add('d-none');
                        camposQR.classList.add('d-none');
                    }
                });
            });
        });
    </script>
@endsection