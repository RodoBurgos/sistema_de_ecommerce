@extends('layouts.admin')

@section('content')

    <h1>Listado de backups</h1>
    <hr>

    <div class="row" id="listado-backups">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Backups registrados
                        <a href="{{url('/admin/backups/create')}}" id="btn-backup" style="float: right;" class="btn btn-primary">
                            <i class="fas bi bi-database-fill-add"></i> Realizar backup
                        </a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{url('/admin/backups')}}" method="GET" class="mt-3">
                                <div class="input-group mb-3">
                                    <input type="text" name="buscar" value="{{ $_REQUEST['buscar'] ?? '' }}" class="form-control" placeholder="Buscar...">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{url('/admin/backups')}}" class="btn btn-secondary"><i class="bi bi-trash"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Archivo</th>
                                <th class="text-center">Tamaño</th>
                                <th class="text-center">Fecha</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $contador = ($backups->currentPage() - 1) * $backups->perPage() + 1
                            @endphp
                            @foreach ($backups as $backup)
                                <tr>
                                    <td class="text-center">{{$contador++}}</td>
                                    <td class="text-center">{{ $backup['file_name'] }}</td>
                                    <td class="text-center">{{ $backup['size'] }}</td>
                                    <td class="text-center">{{ $backup['date'] }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('/admin/backups/descargar/'. $backup['file_name']) }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-download"></i> Descargar
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($backups->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $backups->firstItem() }} a {{ $backups->lastItem() }} de {{ $backups->total() }} registros
                            </div>
                            <div>
                                {{$backups->links('pagination::bootstrap-4')}}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2"></div>

        <div class="col-md-8">
            <div class="card text-center d-none" id="backup-loading">
                <div class="card-header">
                    <h5>Realizando copia de seguridad...</h5>
                    <small>Esto puede demorar varios minutos, por favor espere.</small>
                </div>
                <div class="card-body">
                    <div class="spinner-grow text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-secondary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-danger" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-warning" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-info" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function()
        {
            // Referencias a los elementos
            const btnBackup   = $("#btn-backup");
            const cardLoading = $("#backup-loading");
            const listado     = $("#listado-backups").first(); // el listado de backups

            btnBackup.on("click", function()
            {
                // Mostrar el card de "Procesando"
                cardLoading.removeClass("d-none");

                // Ocultar el listado de backups
                listado.addClass("d-none");
            });
        });
    </script>
@endsection