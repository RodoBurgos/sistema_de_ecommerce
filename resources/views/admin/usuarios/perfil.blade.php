@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Perfil de la cuenta</h3>
                    <p class="text-subtitle text-muted">Una página donde los usuarios pueden cambiar la información del perfil.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-12 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="avatar avatar-2xl">
                                    <img src="{{asset('storage/' .$ajuste->logo_tipo)}}" alt="">
                                </div>

                                <h3 class="mt-3">{{$usuario->nombre.' '.$usuario->apellido}}</h3>
                                <p class="text-small">Rol: {{$usuario->roles->pluck('name')->implode(', ')}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Información personal</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{url('/admin/usuarios/'.$usuario->id.'/actualizar_perfil') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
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
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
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

                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <a href="{{ url('/admin/usuarios') }}" class="btn btn-secondary">Cancelar</a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-floppy-fill"></i> Actualizar información 
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-4">
                    
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Cambiar contraseña</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{url('/admin/usuarios/'.$usuario->id.'/actualizar_password') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="form-label">Contraseña actual <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                                <input type="text" name="current_password" value="" class="form-control @error('current_password') is-invalid @enderror" placeholder="Contraseña actual...">
                                            </div>
                                            @error('current_password')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Nueva Contraseña <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                                <input type="password" name="password" value="{{old('password')}}" class="form-control @error('password') is-invalid @enderror" placeholder="Nueva contraseña...">
                                            </div>
                                            @error('password')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Confirmar contraseña <b style="color: red;">*</b></label>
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
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-floppy-fill"></i> Actualizar contraseña 
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('js')
    
@endsection