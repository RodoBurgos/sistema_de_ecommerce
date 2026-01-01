<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Carrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    public function index()
    {
        // Pregunta si esta logueado o no. Si no esta logueado va al login
        if(Auth::guest())
        {
            return redirect()->route('web.login')
                ->with('mensaje', 'Debes iniciar sesión para ver tus productos en el carrito.')
                ->with('icono', 'error');
        }
            
        $ajuste = Ajuste::first();

        $carritos = Carrito::where('usuario_id',Auth::user()->id)
            ->with('producto.imagenes')
            ->get();

        return view('web.carrito',compact('ajuste','carritos'));
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        // Pregunta si esta logueado o no. Si no esta logueado va al login
        if(Auth::guest())
        {
            return redirect()->route('web.login')
                ->with('mensaje', 'Debes iniciar sesión para agregar productos al carrito.')
                ->with('icono', 'error');
        }

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'precio_venta' => 'required',
            'cantidad' => 'required|integer|min:1'
        ]);

        $existe_carrito = Carrito::where('usuario_id',Auth::user()->id)
            ->where('producto_id',$request->producto_id)
            ->first();

        if ($existe_carrito)
        {
            // Inicia la transacción
            DB::beginTransaction();

            $existe_carrito->cantidad += $request->cantidad;
            $existe_carrito->sub_total = $existe_carrito->cantidad * $request->precio_venta;
            $existe_carrito->save();
            
            // Confirma la transacción
            DB::commit();

            return redirect()->route('web.index')
                ->with('mensaje', 'Agregaste una cantidad más de este producto al carrito')
                ->with('icono', 'success');
        }
        else
        {
            try
            {
                // Inicia la transacción
                DB::beginTransaction();

                $carrito = new Carrito();
                $carrito->usuario_id = Auth::user()->id;
                $carrito->producto_id = $request->producto_id;
                $carrito->precio_venta = $request->precio_venta;
                $carrito->cantidad = $request->cantidad;
                $carrito->sub_total = $request->precio_venta * $request->cantidad;
                $carrito->save();

                // Confirma la transacción
                DB::commit();

                return redirect()->route('web.index')
                    ->with('mensaje', 'Producto agregado al carrito')
                    ->with('icono', 'success');
            }
            catch (\Exception $e)
            {
                // Vuelve atrás si hay un error en guardar los datos
                DB::rollBack();

                Log::error("Error al agregar este producto al carrito: " . $e->getMessage());

                return redirect()->back()
                    ->with('mensaje', 'Hubo un error inesperado al agregar este producto al carrito.')
                    ->with('icono', 'error');
            }
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            // 'producto_id' => 'required|exists:productos,id',
            // 'precio_venta' => 'required',
            'cantidad' => 'required|integer|min:1'
        ]);

        try
        {
            DB::beginTransaction();

            $carrito = Carrito::findOrFail($id);
            $carrito->cantidad = $request->input('cantidad');
            $carrito->sub_total = $carrito->precio_venta * $request->input('cantidad');
            $carrito->save();

            DB::commit();

            // No devolvemos mensaje, solo confirmación
            return response()->json(['success' => true]);
        } 
        catch (\Exception $e)
        {
            DB::rollBack();

            Log::error("Error al actualizar cantidad: " . $e->getMessage());

            // En caso de error sí devolvemos mensaje
            return response()->json([
                'success' => false,
                'mensaje' => 'No se pudo actualizar la cantidad.'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try
        {
            DB::beginTransaction();

            $carrito = Carrito::findOrFail($id);
            $carrito->delete();

            DB::commit();

            // No devolvemos redirect ni mensaje
            return response()->json(['success' => true]);
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            Log::error("Error al eliminar producto del carrito: " . $e->getMessage());

            // En caso de error sí devolvemos mensaje
            return response()->json([
                'success' => false,
                'mensaje' => 'No se pudo quitar el producto del carrito.'
            ], 500);
        }
    }

    public function vaciar_carrito()
    {
        // Pregunta si esta logueado o no. Si no esta logueado va al login
        if(!Auth::check())
        {
            return redirect()->route('web.login')
                ->with('mensaje', 'Debes iniciar sesión para ver tus productos en el carrito.')
                ->with('icono', 'error');
        }

        try
        {
            DB::beginTransaction();

            // Eliminamos de la tabla carrito
            Carrito::where('usuario_id', Auth::user()->id)->delete();

            DB::commit();

            // No devolvemos redirect ni mensaje
            return response()->json(['success' => true]);
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            Log::error("Error al vaciar el carrito: " . $e->getMessage());

            // En caso de error sí devolvemos mensaje
            return response()->json([
                'success' => false,
                'mensaje' => 'No se pudo vaciar el carrito.'
            ], 500);
        }
    }
}
