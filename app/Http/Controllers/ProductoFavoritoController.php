<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\ProductoFavorito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ProductoFavoritoController extends Controller
{
    public function index()
    {
        // Pregunta si esta logueado o no. Si no esta logueado va al login
        if(Auth::guest())
        {
            return redirect()->route('web.login')
                ->with('mensaje', 'Debes iniciar sesión para ver tus productos favoritos.')
                ->with('icono', 'error');
        }
            
        $ajuste = Ajuste::first();
        $productos_favoritos = ProductoFavorito::where('usuario_id',Auth::user()->id)
            ->with('producto.imagenes')
            ->paginate(3);

        return view('web.favoritos',compact('ajuste','productos_favoritos'));
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
        ]);

        $existe_producto_favorito = ProductoFavorito::where('usuario_id',Auth::user()->id)
            ->where('producto_id',$request->producto_id)
            ->first();

        if ($existe_producto_favorito)
        {
            return redirect()->back()
                ->with('mensaje', 'Ya le diste me gusta a este producto.')
                ->with('icono', 'success');
        }

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $producto_favorito = new ProductoFavorito();
            $producto_favorito->usuario_id = Auth::user()->id;
            $producto_favorito->producto_id = $request->producto_id;
            $producto_favorito->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->back()
                ->with('mensaje', 'Te gusto este producto.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al dar me gusta al producto: " . $e->getMessage());

            return redirect()->back()
                ->with('mensaje', 'Hubo un error inesperado al dar me gusta al producto.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $producto_favorito = ProductoFavorito::findOrFail($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Elimina el producto favorito
            $producto_favorito->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('web.favoritos.index')
                ->with('mensaje', 'Se quitó el producto de tus favoritos.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al quitar el producto de tus favoritos: ' . $e->getMessage());

            return redirect()->back()
                ->with('mensaje', 'Ocurrió un error al quitar el producto de tus favoritos.')
                ->with('icono', 'warning');
        }
    }
}
