@extends('layouts.admin')

@section('content')

    <h1>Modificar rol: <b>{{$rol->name}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/roles/'.$rol->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre del rol <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                                        <input type="text" name="nombre_rol" value="{{$rol->name}}" class="form-control @error('nombre_rol') is-invalid @enderror" placeholder="Nombre del rol...">
                                    </div>
                                    @error('nombre_rol')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/roles') }}" class="btn btn-secondary">Cancelar</a>
                                    @can('Actualizar Rol')    
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-floppy-fill"></i> Actualizar rol
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    
@endsection