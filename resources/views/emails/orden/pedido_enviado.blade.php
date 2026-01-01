@component('mail::message')
# Confirmación de envío

Estimado/a {{ $orden->usuario->nombre.' '.$orden->usuario->apellido }},

Tu pedido **#{{ $orden->id }}** ha sido **enviado con éxito**.  
A continuación encontrarás los detalles de tu envío:

---

## Detalles del envío
<table style="width:100%; border-collapse: collapse; margin-bottom:15px;">
    <tr>
        <td style="padding:6px;"><strong>Método de pago:</strong></td>
        <td style="padding:6px;">{{ strtoupper($orden->metodo_pago) }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>Estado del pago:</strong></td>
        <td style="padding:6px;">{{ $orden->estado_pago }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>Estado de la orden:</strong></td>
        <td style="padding:6px;">{{ $orden->estado_orden }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>Dirección de envío:</strong></td>
        <td style="padding:6px;">{{ $orden->direccion_envio }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>Fecha de envío:</strong></td>
        <td style="padding:6px;">{{ $orden->fecha_envio }}</td>
    </tr>
</table>

---

## Productos enviados
<table style="width:100%; border-collapse: collapse; margin-top:10px; border:1px solid #ddd;">
    <thead>
        <tr style="background-color:#f2f2f2;">
            <th style="padding:8px; text-align:left;">Producto</th>
            <th style="padding:8px; text-align:center;">Cantidad</th>
            <th style="padding:8px; text-align:right;">Precio</th>
            <th style="padding:8px; text-align:right;">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orden->detalles as $detalle)
        <tr>
            <td style="padding:8px;">{{ $detalle->producto->nombre }}</td>
            <td style="padding:8px; text-align:center;">{{ $detalle->cantidad }}</td>
            <td style="padding:8px; text-align:right;">${{ number_format($detalle->precio, 2) }}</td>
            <td style="padding:8px; text-align:right;">${{ number_format($detalle->sub_total, 2) }}</td>
        </tr>
        @endforeach
        <tr style="background-color:#f9f9f9; font-weight:bold;">
            <td colspan="3" style="padding:8px; text-align:right;">Total</td>
            <td style="padding:8px; text-align:right;">${{ number_format($orden->total, 2) }}</td>
        </tr>
    </tbody>
</table>

---

<p style="margin-top:15px;">
    <strong>Nota:</strong> Recibirás tu pedido en la dirección indicada en un plazo estimado de {{ $orden->tiempo_entrega }} días hábiles.  
    Te enviaremos actualizaciones con el estado del envío.
</p>

Gracias por confiar en nosotros,  
El equipo de **{{ config('app.name') }}**
@endcomponent