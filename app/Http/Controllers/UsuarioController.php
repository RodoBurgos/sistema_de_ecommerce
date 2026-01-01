<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        // Trae a todos los usuarios menos al que tiene el rol ADMINISTRADOR SUPERIOR
        $query = User::whereDoesntHave('roles', function($q)
        {
            $q->where('name','ADMINISTRADOR SUPERIOR');
        })->withTrashed();

        if ($buscar)
        {
            $query->where(function ($q) use ($buscar)
            {
                $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('apellido', 'like', "%{$buscar}%")
                ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        $usuarios = $query->paginate(10);

        return view('admin.usuarios.index', compact('usuarios', 'buscar'));
    }

    public function create()
    {
        $roles = Role::select('id','name')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.usuarios.create',compact('roles'));
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'rol' => 'required',
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users,email,',
            'password' => 'required|confirmed|min:6',
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $usuario = new User();
            $usuario->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->apellido = mb_strtoupper($request->apellido, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->email = $request->email;
            $usuario->password = Hash::make($request->password);
            $usuario->save();

            $usuario->assignRole($request->rol);//Asigna el rol al usuario

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Se registró al usuario correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrar al usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.create')
                ->with('mensaje', 'Hubo un error inesperado al registrar al usuario.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $usuario = User::findOrFail($id);

        return view('admin.usuarios.show',compact('usuario'));
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        $roles = Role::select('id','name')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.usuarios.edit',compact('usuario','roles'));
    }

    public function update(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'rol' => 'required',
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'nullable|confirmed|min:6',
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $usuario = User::find($id);
            $usuario->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->apellido = mb_strtoupper($request->apellido, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->email = $request->email;

            // Si el campo password tiene algo va actualizar la contraseña
            if ($request->password)
            {
                $usuario->password = Hash::make($request->password);
            }
            
            $usuario->save();

            //Sincroniza el nuevo rol del usuario (Revisar en la tabla model_has_roles)
            $usuario->syncRoles($request->rol);

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Se actualizó al usuario correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar al usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.edit',$id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar al usuario.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $usuario = User::find($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            $usuario->estado = false;
            $usuario->save();
            $usuario->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'El usuario se eliminó correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar al usuario: ' . $e->getMessage());

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar al usuario.')
                ->with('icono', 'warning');
        }
    }

    public function restore($id)
    {
        // Busca al usuario entre los eliminados
        $usuario = User::withTrashed()->find($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Lo restaura y cambia su estado
            $usuario->restore();
            $usuario->estado = true;
            $usuario->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'El usuario se restauro correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al restaurar al usuario: ' . $e->getMessage());

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Ocurrió un error al intentar restaurar al usuario.')
                ->with('icono', 'warning');
        }
    }

    public function perfil($id)
    {
        $ajuste = Ajuste::first();

        $usuario = User::findOrFail($id);

        return view('admin.usuarios.perfil',compact('ajuste','usuario'));
    }

    public function actualizar_perfil(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
        ]);

        try
        {
             // Inicia la transacción
            DB::beginTransaction();

            $usuario = User::findOrFail($id);
            $usuario->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->apellido = mb_strtoupper($request->apellido, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->email = $request->email;
            $usuario->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.usuarios.perfil',$usuario->id)
                ->with('mensaje', 'Se actualizó la información personal correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar la información personal del usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.perfil',$usuario->id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar la información personal del usuario.')
                ->with('icono', 'error');
        }
    }

    public function actualizar_password(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $usuario = User::findOrFail($id);

        if (!password_verify($request->input('current_password'), $usuario->password))
        {
            return redirect()->route('admin.usuarios.perfil',$usuario->id)
                ->with('mensaje', 'La contraseña actual no es correcta.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            $usuario->password = Hash::make($request->password);
            $usuario->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.usuarios.perfil',$usuario->id)
                ->with('mensaje', 'Se actualizó la contraseña correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar la contraseña: " . $e->getMessage());

            return redirect()->route('admin.usuarios.perfil',$usuario->id)
                ->with('mensaje', 'Hubo un error inesperado al actualizar la contraseña.')
                ->with('icono', 'error');
        }
    }
}
