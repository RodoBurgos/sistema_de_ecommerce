@extends('layouts.admin')

@section('content')

    <h1>Generar Reportes</h1>
    <hr>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4></h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/reportes/generar_reporte')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="tipo" class="form-label">Tipo de reporte</label>
                                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror">
                                        <option value="">-- Seleccione --</option>
                                        <option value="roles">Roles</option>
                                        <option value="usuarios">Usuarios</option>
                                        <option value="categorias">Categorías</option>
                                        <option value="productos">Productos</option>
                                        <option value="pedidos">Pedidos</option>
                                    </select>
                                    @error('tipo')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="fecha_inicio" class="form-label">Fecha inicio</label>
                                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror">
                                    @error('fecha_inicio')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="fecha_fin" class="form-label">Fecha fin</label>
                                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control @error('fecha_fin') is-invalid @enderror">
                                    @error('fecha_fin')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="formato" class="form-label">Formato</label>
                                    <select name="formato" id="formato" class="form-select @error('formato') is-invalid @enderror">
                                        <option value="pdf">PDF</option>
                                    </select>
                                    @error('formato')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/') }}" class="btn btn-secondary">Cancelar</a>  
                                    <button type="submit" class="btn btn-primary">Generar</button>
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
    <script>
        $(document).ready(function()
        {
            
        });
    </script>
@endsection