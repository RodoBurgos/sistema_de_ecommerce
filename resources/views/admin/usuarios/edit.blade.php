@extends('layouts.admin')

@section('content')

    <h1>Modificar usuario: <b>{{$usuario->apellido.' '.$usuario->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/usuarios/'.Crypt::encrypt($usuario->id))}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Rol <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                                        <select name="rol" class="form-control @error('rol') is-invalid @enderror">
                                            <option value="">Seleccione un rol...</option>
                                            @foreach ($roles as $rol)
                                                @if ( !($rol->name == 'ADMINISTRADOR SUPERIOR') )
                                                    <option value="{{$rol->name}}" {{$rol->name == $usuario->roles->pluck('name')->implode(', ') ? 'selected' : ''}}>
                                                        {{$rol->name}}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('rol')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                        <input type="text" name="nombre" value="{{$usuario->nombre}}" class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre del usuario...">
                                    </div>
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Apellido <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                        <input type="text" name="apellido" value="{{$usuario->apellido}}" class="form-control @error('apellido') is-invalid @enderror" placeholder="Apellido del usuario...">
                                    </div>
                                    @error('apellido')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Email <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope-at-fill"></i></span>
                                        <input type="email" name="email" value="{{$usuario->email}}" class="form-control @error('email') is-invalid @enderror" placeholder="Ingrese un correo electrónico...">
                                    </div>
                                    @error('email')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Contraseña</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" name="password" value="{{old('password')}}" class="form-control @error('password') is-invalid @enderror" placeholder="Ingrese una contraseña...">
                                    </div>
                                    @error('password')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Confirmar contraseña</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirmar contraseña...">
                                    </div>
                                    @error('password_confirmation')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/usuarios') }}" class="btn btn-secondary">Cancelar</a>
                                    @can('Actualizar Usuario')    
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-floppy-fill"></i> Actualizar usuario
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