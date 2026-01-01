<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AjusteController extends Controller
{
    public function index()
    {
        $ajuste = Ajuste::first();

        // Trae todos los tipos de monedas del mundo
        $jsonData = file_get_contents('https://api.hilariweb.com/divisas');
        //return json_decode($jsonData, true);
        $monedas = json_decode($jsonData, true);

        return view('admin.ajustes.index',compact('ajuste','monedas'));
    }

    public function store(Request $request)
    {
        $ajuste = Ajuste::first();

        $rules = [
            'nombre' => 'required',
            'descripcion' => 'required',
            'sucursal' => 'required',
            'direccion'=>'required',
            'telefono'=>'required|string|min:7|regex:/^[0-9]+$/',
            'email'=>'required|email',
            'moneda'=>'required',
            'pagina_web'=>'nullable|url'
        ];

        if ($ajuste)
        {
            $rules['logo_tipo'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg';
            $rules['imagen_login'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg';
        }
        else
        {
            $rules['logo_tipo'] = 'required|image|mimes:jpeg,png,jpg,gif,svg';
            $rules['imagen_login'] = 'required|image|mimes:jpeg,png,jpg,gif,svg';
        }

        $request->validate($rules);

        try 
        {
            // Inicia la transacción
            DB::beginTransaction();

            // Si no existe en la BD va a entrar al if para crear un nuevo ajuste, si existe solo actualiza
            if(!$ajuste)
            {
                $ajuste = new Ajuste();
            }

            $ajuste->nombre = strtoupper($request->nombre);
            $ajuste->descripcion = strtoupper($request->descripcion);
            $ajuste->sucursal = strtoupper($request->sucursal);
            $ajuste->direccion = strtoupper($request->direccion);
            $ajuste->email = $request->email;
            $ajuste->telefono = $request->telefono;

            // Pregunta si existe una logo tipo
            if ($request->hasFile('logo_tipo'))
            {
                // Si existe una imagen la elimina
                if ($ajuste->logo_tipo && Storage::disk('public')->exists($ajuste->logo_tipo))
                {
                    Storage::disk('public')->delete($ajuste->logo_tipo);
                }

                // Guarda la nueva imagen
                $ajuste->logo_tipo = $request->file('logo_tipo')->store('ajustes', 'public');
            }

            // Pregunta si existe una imagen login
            if ($request->hasFile('imagen_login'))
            {
                // Si existe una imagen la elimina
                if ($ajuste->imagen_login && Storage::disk('public')->exists($ajuste->imagen_login))
                {
                    Storage::disk('public')->delete($ajuste->imagen_login);
                }
                
                // Guarda la nueva imagen
                $ajuste->imagen_login = $request->file('imagen_login')->store('imagenes_login', 'public');
            }

            $ajuste->moneda = $request->moneda;
            $ajuste->pagina_web = $request->pagina_web;
            $ajuste->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.index')
                ->with('mensaje', 'Se registró la configuración correctamente.')
                ->with('icono', 'success');
        }
        catch (\Exception $e)
        {
            // Vuelve atrás si hay un error en guardar los datos
            DB::rollBack();

            Log::error("Error al guardar ajustes: " . $e->getMessage());

            return redirect()->route('admin.ajustes.index')
                ->with('mensaje', 'Hubo un error inesperado.')
                ->with('icono', 'error');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Ajuste $ajuste)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ajuste $ajuste)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ajuste $ajuste)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ajuste $ajuste)
    {
        //
    }
}
