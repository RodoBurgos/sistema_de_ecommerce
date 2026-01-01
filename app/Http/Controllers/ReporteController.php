<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Ordene;
use App\Models\Producto;
use App\Models\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Exports\GenericExport;
use App\Models\Ajuste;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function index()
    {
        return view('admin.reportes.index');
    }

    public function generar_reporte(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $request->validate([
            'tipo' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'formato' => 'required',
        ]);

        try
        {
            $ajuste = Ajuste::first();

            switch ($request->tipo)
            {
                case 'roles':
                    $datos = Role::with('users')
                        ->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin])
                        ->orderBy('name','ASC')
                        ->get();
                    break;

                case 'usuarios':
                    $datos = User::where('estado', 1)
                        ->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin])
                        ->orderBy('apellido','ASC')
                        ->get();
                    break;

                case 'categorias':
                    $datos = Categoria::with('productos')
                        ->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin])
                        ->orderBy('nombre','ASC')
                        ->get();
                    break;

                case 'productos':
                    $datos = Producto::with('categoria')
                        ->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin])
                        ->orderBy('nombre','ASC')
                        ->get();
                    break;

                case 'pedidos':
                    $datos = Ordene::with('usuario')
                        ->whereBetween('ordenes.created_at', [$request->fecha_inicio, $request->fecha_fin])
                        ->join('users', 'users.id', '=', 'ordenes.usuario_id')
                        ->orderBy('users.apellido', 'ASC')
                        ->select('ordenes.*')
                        ->get();
                        //dd($datos->toArray());
                    break;

                default:
                    return redirect()->back()
                        ->with('mensaje', 'Tipo de reporte inválido.')
                        ->with('icono', 'error');
            }

            $pdf = \PDF::loadView('admin.reportes.pdf', compact('ajuste','datos', 'request'));

            // Descargar
            return response()->streamDownload(function() use ($pdf)
            {
                echo $pdf->output();
            }, 'reporte-'.$request->tipo.'.pdf');
        }
        catch (\Exception $e)
        {
            return redirect()->route('admin.reportes.index')
                ->with('mensaje', 'Error al generar el reporte: '.$e->getMessage())
                ->with('icono', 'error');
        }
    }
}
