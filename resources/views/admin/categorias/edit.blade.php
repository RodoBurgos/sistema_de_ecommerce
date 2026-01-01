@extends('layouts.admin')

@section('content')

    <h1>Modificar categoría: <b>{{$categoria->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/categorias/'.$categoria->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre de la categoría <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tag-fill"></i></span>
                                        <input type="text" name="nombre" id="nombre" value="{{$categoria->nombre}}" class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre de la categoría...">
                                    </div>
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Slug <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                                        <input type="text" name="slug" id="slug" value="{{$categoria->slug}}" class="form-control @error('slug') is-invalid @enderror" placeholder="Slug de la categoría..." readonly>
                                    </div>
                                    @error('slug')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Descripción</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-list-task"></i></span>
                                        <textarea name="descripcion" class="form-control" cols="5" rows="3" placeholder="Descripción de la categoría...">{{$categoria->descripcion}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/categorias') }}" class="btn btn-secondary">Cancelar</a>
                                    @can('Actualizar Categoría')     
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-floppy-fill"></i> Actualizar categoría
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
    <script>
        $(document).ready(function()
        {
            // Esto es para el slug, ponemos el nombre de la categoría si es largo y va reemplazando los espacios en blando en guiones
            document.getElementById('nombre').addEventListener('input', function()
            {
                let nombre = this.value;

                let slug = nombre.toLowerCase()
                    .replace(/[áàäâ]/g, 'a')
                    .replace(/[éèëê]/g, 'e')
                    .replace(/[íìïî]/g, 'i')
                    .replace(/[óòöô]/g, 'o')
                    .replace(/[úùüû]/g, 'u')
                    .replace(/[ñ]/g, 'n')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                document.getElementById('slug').value = slug;
            });
        });
    </script>
@endsection