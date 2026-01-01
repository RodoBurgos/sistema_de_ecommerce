<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Ordene;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index()
    {
        $total_roles = Role::count();

        $total_usuarios = User::whereDoesntHave('roles', function($query)
        {
            $query->where('name','ADMINISTRADOR SUPERIOR');
        })->count();

        $total_categorias = Categoria::count();
        $total_productos = Producto::count();
        $total_pedidos_nuevos = Ordene::where('estado_orden','PROCESANDO')->count();
        $total_pedidos_enviados = Ordene::where('estado_orden','ENVIADO')->count();
        $total_pedidos = Ordene::count();

        // Solo usuarios con rol cliente
        $usuarios_mensuales = User::role('cliente') 
            ->select(
                DB::raw('MONTH(created_at) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get()
            ->toArray();

        $usuarios_data = array_fill(1, 12, 0);
        foreach ($usuarios_mensuales as $data)
        {
            $usuarios_data[$data['mes']] = $data['total'];
        }

        // Compras por mes de los clientes
        $compras_mensuales = Ordene::select(
                DB::raw('MONTH(created_at) as mes'),
                DB::raw('SUM(total) as monto_total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get()
            ->toArray();

        $ordenes_data = array_fill(1, 12, 0);
        foreach ($compras_mensuales as $data)
        {
            $ordenes_data[$data['mes']] = $data['monto_total'];
        }

        // Stock bajo de productos
        $limites_stock_bajo = 10;
        $limites_stock_alto = 50;
        
        $stock_bajo = Producto::where('stock', '<=', $limites_stock_bajo)->count();

        $porcentaje_stock_bajo = $total_productos > 0 ? ($stock_bajo / $total_productos) * 100 : 0;

        $stock_alto = Producto::where('stock', '>=', $limites_stock_alto)->count();

        $porcentaje_stock_alto = $total_productos > 0 ? ($stock_alto / $total_productos) * 100 : 0;

        return view('admin.index',compact('total_roles','total_usuarios','total_categorias','total_productos',
            'total_pedidos_nuevos','total_pedidos_enviados','total_pedidos','usuarios_data','ordenes_data',
            'porcentaje_stock_bajo','porcentaje_stock_alto'));
    }
}
