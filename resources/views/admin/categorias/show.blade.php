@extends('layouts.admin')

@section('content')

    <h1>Datos de la categoría: <b>{{$categoria->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre de la categoría</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-tag-fill"></i> {{$categoria->nombre}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Slug</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-link-45deg"></i> {{$categoria->slug}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Descripción</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-list-task"></i> {{$categoria->descripcion}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Fecha y Hora de registro</label>
                                    <p>
                                        <i class="bi bi-clock-fill"></i> {{$categoria->created_at}}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row text-center">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/categorias') }}" class="btn btn-secondary">Volver</a>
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