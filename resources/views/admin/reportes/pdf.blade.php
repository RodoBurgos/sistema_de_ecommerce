<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte {{ ucfirst($request->tipo) }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .empresa-info { text-align: left; }
        .empresa-info h1 { color: #1a73e8; font-size: 22px; margin: 0; }
        .empresa-info p { margin: 2px 0; font-size: 12px; color: #555; }
        .logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #1a73e8;
        }
        h2 { color: #444; font-size: 18px; text-align: center; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #1a73e8; color: #fff; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        .numero { width: 40px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="empresa-info">
            <h1>{{ $ajuste->nombre }}</h1>
            <p>Dirección: {{ $ajuste->direccion ?? '---' }}</p>
            <p>Teléfono: {{ $ajuste->telefono ?? '---' }}</p>
            <p>Email: {{ $ajuste->email ?? '---' }}</p>
        </div>
        <div>
            @if(!empty($ajuste->logo))
    <img src="{{ public_path('storage/'.$ajuste->logo) }}" class="logo" alt="Logo">
@else
    <img src="{{ public_path('images/default-logo.png') }}" class="logo" alt="Logo">
@endif

        </div>
    </div>

    <h2>Reporte de {{ ucfirst($request->tipo) }}</h2>

    <table>
        <thead>
            <tr>
                <th style="text-align: center;">Nº</th>

                @if($request->tipo == 'roles')
                    <th>Nombre</th>

                @elseif($request->tipo == 'usuarios')
                    <th>Apellido y Nombre</th>
                    <th>Rol</th>
                    <th>Email</th>

                @elseif($request->tipo == 'categorias')
                    <th>Nombre</th>
                    <th>Descripción</th>
                
                @elseif($request->tipo == 'productos')
                    <th style="text-align: center;">Código</th>
                    <th style="text-align: center;">Nombre</th>
                    <th style="text-align: center;">Categoría</th>
                    <th style="text-align: center;">Precio Compra</th>
                    <th style="text-align: center;">Precio Venta</th>

                @elseif($request->tipo == 'pedidos')
                    <th>Cliente</th>
                    <th>Dirección</th>
                    <th>Total</th>
                    <th>Estado del pedido</th>
                @endif

                <th style="text-align: center;">Fecha y Hora de registro</th>
            </tr>
        </thead>
        <tbody>
            @foreach($datos as $index => $dato)
                <tr>
                    <td class="numero">{{ $index + 1 }}</td>

                    @if($request->tipo == 'roles')
                        <td>{{$dato->name}}</td>
                        <td style="text-align: center;">{{ $dato->created_at }}</td>

                    @elseif($request->tipo == 'usuarios')
                        <td>{{ $dato->apellido.' '.$dato->nombre}}</td>
                        <td>{{$dato->roles->pluck('name')->implode(', ')}}</td>
                        <td style="text-align: center;">{{$dato->email}}</td>
                        <td style="text-align: center;">{{ $dato->created_at }}</td>

                    @elseif($request->tipo == 'categorias')
                        <td>{{ $dato->nombre }}</td>
                        <td>{{ $dato->descripcion }}</td>
                        <td style="text-align: center;">{{ $dato->created_at }}</td>

                    @elseif($request->tipo == 'productos')
                        <td style="text-align: center;">{{ $dato->codigo }}</td>
                        <td style="text-align: center;">{{ $dato->nombre }}</td>
                        <td style="text-align: center;">{{ $dato->categoria->nombre }}</td>
                        <td style="text-align: center;">{{ number_format($dato->precio_compra, 2, ',', '.') }}</td>
                        <td style="text-align: center;">{{ number_format($dato->precio_venta, 2, ',', '.') }}</td>
                        <td style="text-align: center;">{{ $dato->created_at }}</td>

                    @elseif($request->tipo == 'pedidos')
                        <td>{{ $dato->usuario->apellido.' '.$dato->usuario->nombre}}</td>
                        <td>{{ $dato->direccion_envio }}</td>
                        <td style="text-align: center;">{{ number_format($dato->total, 2, ',', '.') }}</td>
                        <td style="text-align: center;
                            @if($dato->estado_orden === 'PROCESANDO')
                                background-color: yellow; color: black;
                            @elseif($dato->estado_orden === 'ENVIADO')
                                background-color: green; color: white;
                            @endif
                        ">
                            {{ $dato->estado_orden }}
                        </td>
                        <td style="text-align: center;">{{ $dato->created_at }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
