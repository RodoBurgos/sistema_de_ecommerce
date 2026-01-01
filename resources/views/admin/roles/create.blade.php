@extends('layouts.admin')

@section('content')

    <h1>Creación de un nuevo rol</h1>
    <hr>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/roles/create') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre del rol <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                                        <input type="text" name="nombre_rol" value="{{old('nombre_rol')}}" class="form-control @error('nombre_rol') is-invalid @enderror" placeholder="Nombre del rol...">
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
                                    @can('Guardar Rol')    
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-floppy-fill"></i> Registrar rol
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