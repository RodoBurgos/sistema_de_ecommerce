<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoFavorito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class WebController extends Controller
{
    public function index()
    {
        $ajuste = Ajuste::first();

        $productos = Producto::select('id','nombre','descripcion_corta','precio_venta','stock')
            ->where('stock','>',0)
            ->paginate(12);

        // Trae 3 categorías y dentro de cada una, 3 productos
        $categorias = Categoria::with(['productos' => function($query)
        {
            $query->orderBy('id', 'asc')->take(3);
        }])
        ->take(3)
        ->get();

        return view('web.index',compact('ajuste','productos','categorias'));
    }

    public function producto_detalle($id)
    {
        $ajuste = Ajuste::first();
        $producto = Producto::findOrFail($id);

        return view('web.producto_detalle',compact('ajuste','producto'));
    }

    public function buscar_producto(Request $request)
    {
        //return response()->json($request->all());

        $buscar = $request->producto;

        $ajuste = Ajuste::first();

        $productos = Producto::where('nombre', 'like', "%{$buscar}%")
            ->orWhere('descripcion_corta', 'like', "%{$buscar}%")
            ->orderBy('nombre', 'asc')
            ->paginate(8);

        return view('web.buscar',compact('ajuste','productos','buscar'));
    }
}
