<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Ordene;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        if(Auth::check())
        {
            $ajuste = Ajuste::first();

            $pedidos = Ordene::where('usuario_id',Auth::user()->id)
                ->orderBy('created_at','desc')
                ->paginate(2);

            return view('web.dashboard',compact('ajuste','pedidos'));
        }
        else
        {
            $ajuste = Ajuste::first();

            return view('web.login',compact('ajuste'));
        }
    }

    public function carrito()
    {
        return view('web.carrito');
    }

    public function ajustes()
    {
        if(Auth::check())
        {
            $ajuste = Ajuste::first();

            return view('web.ajustes',compact('ajuste'));
        }
        else
        {
            $ajuste = Ajuste::first();

            return view('web.login',compact('ajuste'));
        }
    }

    public function actualizar_informacion(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users,email,'. Auth::user()->id,
        ]);

        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            $usuario = User::findOrFail(Auth::user()->id);
            $usuario->nombre = mb_strtoupper($request->nombre, 'UTF-8'); // Esto pone todas las letras en mayúscula tanto la ñ, y lo acento
            $usuario->apellido =  mb_strtoupper($request->apellido, 'UTF-8');
            $usuario->email = $request->email;
            $usuario->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('web.ajustes')
                ->with('mensaje', 'Se actualizó la información personal correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar la información personal: " . $e->getMessage());

            return redirect()->route('web.ajustes')
                ->with('mensaje', 'Hubo un error inesperado al actualizar la información personal.')
                ->with('icono', 'error');
        }
    }

    public function actualizar_password(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $usuario = User::findOrFail(Auth::user()->id);

        if (!password_verify($request->input('current_password'), $usuario->password))
        {
            return redirect()->route('web.ajustes')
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

            return redirect()->route('web.ajustes')
                ->with('mensaje', 'Se actualizó la contraseña correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al actualizar la contraseña: " . $e->getMessage());

            return redirect()->route('web.ajustes')
                ->with('mensaje', 'Hubo un error inesperado al actualizar la contraseña.')
                ->with('icono', 'error');
        }
    }

    public function login()
    {
        $ajuste = Ajuste::first();

        return view('web.login',compact('ajuste'));
    }

    public function autenticacion(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $credenciales = $request->only('email','password');

        if (Auth::attempt($credenciales))
        {
            return redirect()->intended('/dashboard');
        }
        else
        {
            return redirect('/web/login')->withErrors(['login_error' => 'Credenciales invalidas.']);
        }
    }

    public function registro()
    {
        $ajuste = Ajuste::first();

        return view('web.registro',compact('ajuste'));
    }

    public function crear_cuenta(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users,email,',
            'password' => 'required|confirmed|min:8',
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

            $usuario->assignRole('CLIENTE');//Asigna el rol al usuario

            // Confirma la transacción
            DB::commit();

            Auth::login($usuario);

            return redirect('/dashboard');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al registrarse: " . $e->getMessage());

            return redirect()->route('web.registro')
                ->with('mensaje', 'Hubo un error inesperado al registrarse.')
                ->with('icono', 'error');
        }
    }
}
