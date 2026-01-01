<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoImagene;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $query = Producto::query();

        if ($buscar)
        {
            $query->where(function ($q) use ($buscar)
            {
                $q->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%");
            });
        }

        $productos = $query->paginate(10);

        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::select('id','nombre')
            ->orderBy('nombre','asc')
            ->get();
        
        return view('admin.productos.create',compact('categorias'));
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        // gte:precio_compra: garantiza que el precio de venta sea mayor o igual al precio de compra.
        //min:0: evita valores negativos
        $request->validate([
            'categoria' => 'required',
            'codigo' => 'required|unique:productos,codigo',
            'nombre' => 'required',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0|gte:precio_compra',
            'stock'         => 'required|integer|min:0',
            'descripcion_corta' => 'required',
            'descripcion_larga' => 'required',
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $producto = new Producto();
            $producto->categoria_id = $request->categoria;
            $producto->codigo = $request->codigo;
            $producto->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $producto->descripcion_corta = ucfirst($request->descripcion_corta);
            $producto->descripcion_larga = $request->descripcion_larga;
            $producto->precio_compra = $request->precio_compra;
            $producto->precio_venta = $request->precio_venta;
            $producto->stock = $request->stock;
            $producto->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Se registró el producto correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrar el producto: " . $e->getMessage());

            return redirect()->route('admin.productos.create')
                ->with('mensaje', 'Hubo un error inesperado al registrar el producto.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.show',compact('producto'));
    }

    public function cargar_imagenes($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.cargar_imagenes',compact('producto'));
    }

    public function store_imagenes(Request $request,$id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $producto = Producto::findOrFail($id);

            $producto_imagen = new ProductoImagene();
            $producto_imagen->producto_id = $producto->id;
            $producto_imagen->imagen = $request->file('imagen')->store('productos', 'public');
            $producto_imagen->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.productos.cargar_imagenes',$id)
                ->with('mensaje', 'Se registro la imagen del producto correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrar la imagen del producto: " . $e->getMessage());

            return redirect()->route('admin.productos.cargar_imagenes',$id)
                ->with('mensaje', 'Hubo un error inesperado al registrar la imagen del producto.')
                ->with('icono', 'error');
        }
    }

    public function destroy_imagen($id)
    {
        // Buscamos el producto_imágenes
        $producto_imagen = ProductoImagene::findOrFail($id);

        $producto = Producto::where('id',$producto_imagen->producto_id)->first();

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            Storage::disk('public')->delete($producto_imagen->imagen);
            $producto_imagen->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.productos.cargar_imagenes',$producto->id)
                ->with('mensaje', 'La imagen se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar la imagen: ' . $e->getMessage());

            return redirect()->route('admin.productos.cargar_imagenes',$producto->id)
                ->with('mensaje', 'Ocurrió un error al intentar eliminar la imagen.')
                ->with('icono', 'warning');
        }
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        $categorias = Categoria::select('id','nombre')
            ->orderBy('nombre','asc')
            ->get();

        return view('admin.productos.edit',compact('producto','categorias'));
    }

    public function update(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        // gte:precio_compra: garantiza que el precio de venta sea mayor o igual al precio de compra.
        //min:0: evita valores negativos
        $request->validate([
            'categoria' => 'required',
            'codigo' => 'required|unique:productos,codigo,'.$id,
            'nombre' => 'required',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0|gte:precio_compra',
            'stock'         => 'required|integer|min:0',
            'descripcion_corta' => 'required',
            'descripcion_larga' => 'required',
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $producto = Producto::findOrFail($id);
            $producto->categoria_id = $request->categoria;
            $producto->codigo = $request->codigo;
            $producto->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $producto->descripcion_corta = ucfirst($request->descripcion_corta);
            $producto->descripcion_larga = $request->descripcion_larga;
            $producto->precio_compra = $request->precio_compra;
            $producto->precio_venta = $request->precio_venta;
            $producto->stock = $request->stock;
            $producto->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Se actualizó el producto correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar el producto: " . $e->getMessage());

            return redirect()->route('admin.productos.edit',$id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar el producto.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Vamos a eliminar todas las imágenes que tiene ese producto y también eliminamos en la carpeta donde se guardaron
            foreach ($producto->imagenes as $imagen)
            {
                if ($imagen->imagen && Storage::disk('public')->exists($imagen->imagen))
                {
                    Storage::disk('public')->delete($imagen->imagen);
                }

                $imagen->delete();
            }

            // Elimina el producto
            $producto->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'El producto se eliminó correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar el producto: ' . $e->getMessage());

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar el producto.')
                ->with('icono', 'warning');
        }
    }
}
