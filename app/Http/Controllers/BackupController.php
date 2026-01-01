<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class BackupController extends Controller
{

    public function index()
    {
        $files = Storage::files('laravel-backup');

        $backups = collect($files)->map(function ($file)
        {
            return [
                'file_name' => basename($file),
                'size' => round(Storage::size($file) / 1024 / 1024, 2) . ' MB',
                'date' => date('Y-m-d H:i:s', Storage::lastModified($file)),
                'path' => $file,
            ];
        });

        // Aplicar búsqueda si existe parámetro
        if (request()->filled('buscar'))
        {
            $buscar = strtolower(request('buscar'));

            $backups = $backups->filter(function ($backup) use ($buscar) {
                return str_contains(strtolower($backup['file_name']), $buscar)
                    || str_contains(strtolower($backup['date']), $buscar);
            });
        }

        // Ordenar por fecha descendente
        $backups = $backups->sortByDesc('date')->values();

        // Paginación manual (ejemplo: 10 por página)
        $page = request()->get('page', 1);
        $perPage = 10;
        $paginated = new LengthAwarePaginator(
            $backups->forPage($page, $perPage),
            $backups->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.backups.index', ['backups' => $paginated]);
    }

    public function create()
    {
        try 
        {
            Artisan::call('backup:run');
            $output = Artisan::output(); // captura la salida del comando

            return redirect()->route('admin.backups.index')
                ->with('mensaje', 'Se realizó el backup de la manera correcta.')
                ->with('icono', 'success');
        } 
        catch (\Exception $e)
        {
            Log::error('Error al realizar el backup: ' . $e->getMessage());

            return redirect()->route('admin.backups.index')
                ->with('mensaje', 'NO se pudo realizar el backup.')
                ->with('icono', 'error');
        }
    }

    public function descargar($nombreArchivo)
    {
        $file = 'laravel-backup/'.$nombreArchivo;

        return Storage::download($file);
    }
}
