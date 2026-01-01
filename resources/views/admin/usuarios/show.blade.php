@extends('layouts.admin')

@section('content')

    <h1>Datos del usuario: <b>{{$usuario->apellido.' '.$usuario->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="" class="form-label">Rol</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-person-badge-fill"></i> {{$usuario->roles->pluck('name')->implode(', ')}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre y Apellido</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-person-fill"></i> {{$usuario->nombre.' '.$usuario->apellido}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="" class="form-label">Email</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-envelope-at-fill"></i> {{$usuario->email}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="" class="form-label">Estado</label>
                                    <div class="input-group">
                                        @if ($usuario->estado == 1)
                                            <p><i class="bi bi-check-circle-fill"></i><span class="badge bg-light-success">ACTIVO</span></p>
                                        @else
                                            <p><i class="bi bi-x-circle-fill"></i><span class="badge bg-light-danger">INACTIVO</span></p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Fecha y Hora de registro</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-clock-fill"></i> {{$usuario->created_at}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row text-center">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/usuarios') }}" class="btn btn-secondary">Volver</a>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    
@endsection