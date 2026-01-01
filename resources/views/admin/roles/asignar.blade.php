@extends('layouts.admin')

@section('content')

    <h1>Asignar permiso al rol: {{$rol->name}}</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Permisos registrados</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/roles/asignar/'.$rol->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    @foreach ($permisos as $modulo => $grupo_permisos)
                                        <div class="col-md-4">
                                            <h3>{{$modulo}}</h3>
                                            @foreach ($grupo_permisos as $permiso)
                                                <div class="form-check">
                                                    <input type="checkbox" name="permisos[]" value="{{$permiso->id}}" class="form-check-input"
                                                        {{$rol->hasPermissionTo($permiso->name) ? 'checked' : ''}}>
                                                    <label for="" class="form-check-label">{{$permiso->name}}</label>
                                                </div>
                                            @endforeach
                                            <br>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/roles')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Asignar rol</button>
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