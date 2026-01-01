@extends('layouts.admin')

@section('content')

    <h1>Datos del rol: <b>{{$rol->name}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre del rol</label>
                                    <p>
                                        <i class="bi bi-person-badge-fill"></i> {{$rol->name}}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Fecha y Hora de registro</label>
                                    <p>
                                        <i class="bi bi-clock-fill"></i> {{$rol->created_at}}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row text-center">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/roles') }}" class="btn btn-secondary">Volver</a>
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