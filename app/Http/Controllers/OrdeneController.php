<?php

namespace App\Http\Controllers;

use App\Mail\OrdenConfirmadaMail;
use App\Mail\PedidoEnviadoMail;
use App\Models\Ajuste;
use App\Models\Carrito;
use App\Models\DetalleOrdene;
use App\Models\Ordene;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrdeneController extends Controller
{
    public function index(Request $request)
    {
        // Capturamos el texto que viene del input de búsqueda
        $buscar = $request->input('buscar');

        // Construimos la query base de las órdenes
        $query = Ordene::with(['usuario', 'detalles.producto'])
            ->orderBy('created_at', 'desc');

        // Si hay texto de búsqueda, aplicamos filtros
        if ($buscar)
        {
            $query->where(function ($q) use ($buscar) {
                // Buscar por nombre del cliente
                $q->whereHas('usuario', function ($userQuery) use ($buscar)
                {
                    $userQuery->where('nombre', 'like', '%' . $buscar . '%')
                            ->orWhere('apellido', 'like', '%' . $buscar . '%');
                });

                // Buscar por nombre del producto (tabla productos)
                $q->orWhereHas('detalles.producto', function ($productQuery) use ($buscar)
                {
                    $productQuery->where('nombre', 'like', '%' . $buscar . '%');
                });
            });
        }

        // Ejecutamos la consulta y obtenemos los resultados paginados de a 10
        $ordenes = $query->paginate(10);

        return view('admin.pedidos.index',compact('ordenes'));
    }

    public function store(Request $request)
    {
        // Valida que haya productos en el carrito
        $existe_carrito = Carrito::where('usuario_id', Auth::user()->id)->exists();

        if (!$existe_carrito)
        {
            return redirect()->back()
                ->with('mensaje', 'Debe ingresar productos al carrito.')
                ->with('icono', 'error');
        }

        // Validar método de pago
        $request->validate([
            'direccion_envio' => 'required',
            'metodo' => 'required|in:TARJETA,EFECTIVO,QR',
        ]);

        $metodo = $request->input('metodo');

        // Validar tarjeta si corresponde
        if ($metodo === 'TARJETA') {
            $request->validate([
                'tipo_tarjeta' => 'required|string',
                'numero' => 'required|digits:16',
                'expiracion' => ['required','regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
                'cvv' => 'required|digits:3',
            ]);
        }

        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            // Crear la orden
            $orden = new Ordene();
            $orden->usuario_id = Auth::user()->id;
            $orden->total = $request->input('total');
            $orden->direccion_envio = mb_strtoupper($request->direccion_envio, 'UTF-8');
            $orden->metodo_pago = $metodo;
            $orden->estado_pago = ($metodo === 'TARJETA' || $metodo === 'QR') ? 'PAGADO' : 'PENDIENTE';
            $orden->estado_orden = 'PROCESANDO';

            // Si es tarjeta, guardar datos seguros
            if ($metodo === 'TARJETA')
            {
                $orden->ultimos_digitos = substr($request->numero, -4);
                $orden->tipo_tarjeta = $request->tipo_tarjeta;
                $orden->token_pago = 'TOKEN_GENERADO_POR_PASARELA';
            }

            $orden->save();

            // Guardar detalle de la orden
            $carrito = Carrito::where('usuario_id', Auth::user()->id)->get();

            foreach ($carrito as $item)
            {
                $detalle = new DetalleOrdene();
                $detalle->orden_id = $orden->id;
                $detalle->producto_id = $item->producto_id;
                $detalle->cantidad = $item->cantidad;
                $detalle->precio = $item->precio_venta;
                $detalle->sub_total = $item->sub_total;
                $detalle->save();

                // Descontar stock
                $producto = Producto::find($item->producto_id);
                if ($producto)
                {
                    $producto->stock -= $item->cantidad;
                    $producto->save();
                }
            }

            // Vaciar carrito
            Carrito::where('usuario_id', Auth::user()->id)->delete();

            // Confirma la transacción
            DB::commit();

            // Enviar correo de confirmación
            Mail::to(Auth::user()->email)->send(new OrdenConfirmadaMail($orden));

            return redirect()->route('web.orden_completada',$orden->id);
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al procesar el pago: " . $e->getMessage());

            return redirect()->back()
                ->with('mensaje', 'Hubo un error inesperado al procesar el pago.')
                ->with('icono', 'error');
        }
    }

    public function orden_completada($id)
    {
        $ajuste = Ajuste::first();

        $orden = Ordene::findOrFail($id);

        return view('web.orden_completada',compact('ajuste','orden'));
    }

    public function create($id)
    {
        $ajuste = Ajuste::first();
        $orden = Ordene::with('detalles')->findOrFail($id);

        return view('admin.pedidos.create',compact('ajuste','orden'));
    }

    public function tomar_pedido(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nota' => 'required'
        ]);

        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            $orden = Ordene::findOrFail($id);
            $orden->estado_orden = 'ENVIADO';
            $orden->nota = $request->nota;
            $orden->save();

            // Confirma la transacción
            DB::commit();

            Mail::to(Auth::user()->email)->send(new PedidoEnviadoMail($orden));

            return redirect()->route('admin.pedidos.index')
                ->with('mensaje', 'Pedido tomado correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al tomar el pedido: " . $e->getMessage());

            return redirect()->route('admin.pedidos.create',$id)
                ->with('mensaje', 'Hubo un error inesperado al tomar el pedido.')
                ->with('icono', 'error');
        }
    }
}
