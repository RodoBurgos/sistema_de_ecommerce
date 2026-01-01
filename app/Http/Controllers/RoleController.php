<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::select('id','name')
            ->orderBy('name', 'asc')
            ->paginate(5);
            //->get();

        return view('admin.roles.index',compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    
    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre_rol' => 'required|unique:roles,name',
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $rol = new Role();
            $rol->name = mb_strtoupper($request->nombre_rol, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $rol->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se registró el rol correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrar el rol: " . $e->getMessage());

            return redirect()->route('admin.roles.create')
                ->with('mensaje', 'Hubo un error inesperado al registrar el rol.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $rol = Role::findOrFail($id);

        return view('admin.roles.show',compact('rol'));
    }

    public function edit($id)
    {
        $rol = Role::findOrFail($id);

        return view('admin.roles.edit',compact('rol'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_rol' => 'required|unique:roles,name,'.$id,
        ]);
        
        try
        {
            // Inicia la transacción
            DB::beginTransaction();
            
            $rol = Role::find($id);
            $rol->name = mb_strtoupper($request->nombre_rol, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $rol->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se actualizó el rol correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar el rol: " . $e->getMessage());

            return redirect()->route('admin.roles.edit',$id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar el rol.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $rol = Role::find($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            $rol->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'El rol se eliminó correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar el rol: ' . $e->getMessage());

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar el rol.')
                ->with('icono', 'warning');
        }
    }

    public function asignar($id)
    {
        $rol = Role::find($id);

        $permisos = Permission::all()->groupBy(function($permiso)
        {
            if(stripos($permiso->name, 'admin') !== false)
            {
                return 'Vista principal admin';
            }
            elseif(stripos($permiso->name, 'ajuste') !== false)
            {
                return 'Ajustes del sistema';
            }
            elseif(stripos($permiso->name, 'backup') !== false)
            {
                return 'Backups';
            }
            elseif(stripos($permiso->name, 'rol') !== false)
            {
                return 'Roles';
            }
            elseif(stripos($permiso->name, 'usu') !== false)
            {
                return 'Usuarios';
            }
            elseif(stripos($permiso->name, 'categ') !== false)
            {
                return 'Categorías';
            }
            elseif(stripos($permiso->name, 'produc') !== false)
            {
                return 'Productos';
            }
            elseif(stripos($permiso->name, 'pedid') !== false)
            {
                return 'Pedidos';
            }
        });

        return view('admin.roles.asignar',compact('rol','permisos'));
    }

    public function asignar_permisos(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'permisos' => 'required|array'
        ]);
        
        try
        {
            // Inicia la Transacción
            DB::beginTransaction();
            
            $rol = Role::find($id);
    
            // Tabla role_has_permissions
            $rol->permissions()->sync($request->input('permisos'));
            

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje','Se asigno los permisos al rol de la manera correcta.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al asignar los permisos al rol: ' . $e->getMessage());

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Ocurrió un error al intentar asignar los permisos al rol.')
                ->with('icono', 'warning');
        }
    }
}
