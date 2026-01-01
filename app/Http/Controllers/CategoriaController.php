<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $query = Categoria::query();

        if ($buscar)
        {
            $query->where(function ($q) use ($buscar)
            {
                $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        $categorias = $query->paginate(10);

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre' => 'required',
            'slug' => 'required|unique:categorias,slug',
        ]);

        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            $categoria = new Categoria();
            $categoria->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $categoria->slug = $request->slug;
            $categoria->descripcion = ucfirst($request->descripcion);
            $categoria->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Se registró la categoría correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrar la categoría: " . $e->getMessage());

            return redirect()->route('admin.categorias.create')
                ->with('mensaje', 'Hubo un error inesperado al registrar la categoría.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('admin.categorias.show',compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('admin.categorias.edit',compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre' => 'required',
            'slug' => 'required|unique:categorias,slug,'.$id,
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $categoria = Categoria::findOrFail($id);
            $categoria->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $categoria->slug = $request->slug;
            $categoria->descripcion = ucfirst($request->descripcion);
            $categoria->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Se actualizó la categoría correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar la categoría: " . $e->getMessage());

            return redirect()->route('admin.categorias.edit',$id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar la categoría.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        // Verificar si está relacionado con la tabla productos
        $relacionado = DB::table('productos')
            ->where('categoria_id', $categoria->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'No se puede eliminar la categoría porque tiene uno o varios productos.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Elimina la categoría
            $categoria->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'La categoría se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar la categoría: ' . $e->getMessage());

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar la categoría.')
                ->with('icono', 'warning');
        }
    }
}
