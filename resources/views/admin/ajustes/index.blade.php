@extends('layouts.admin')

@section('content')

    <h1>Ajustes del sistema</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Configuraciones del sistema</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/ajustes/create') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="" class="form-label">Nombre <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                                <input type="text" name="nombre" value="{{old('nombre',$ajuste->nombre ?? '')}}" class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre de la empresa...">
                                            </div>
                                            @error('nombre')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="" class="form-label">Descripción <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                                <input type="text" name="descripcion" value="{{old('descripcion',$ajuste->descripcion ?? '')}}" class="form-control @error('descripcion') is-invalid @enderror" placeholder="Descripción de la empresa...">
                                            </div>
                                            @error('descripcion')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="" class="form-label">Sucursal <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-shop"></i></span>
                                                <input type="text" name="sucursal" value="{{old('sucursal',$ajuste->sucursal ?? '')}}" class="form-control @error('sucursal') is-invalid @enderror" placeholder="Sucursal de la empresa...">
                                            </div>
                                            @error('sucursal')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="" class="form-label">Dirección <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                                <textarea name="direccion" 
                                                    class="form-control @error('direccion') is-invalid @enderror" 
                                                    rows="1" 
                                                    placeholder="Ej: San Martin Nº1990">{{ old('direccion',$ajuste->direccion ?? '') }}</textarea>
                                            </div>
                                            @error('direccion')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Teléfono <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                                <input type="text" name="telefono" value="{{old('telefono',$ajuste->telefono ?? '')}}" class="form-control @error('telefono') is-invalid @enderror" placeholder="Ej: +54 387 4100200, 5600700">
                                            </div>
                                            @error('telefono')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Email <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                                <input type="email" name="email" value="{{old('email',$ajuste->email ?? '')}}" class="form-control @error('email') is-invalid @enderror" placeholder="Ej: info@empresa.com">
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
                                            <label for="" class="form-label">Moneda <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                                <select name="moneda" class="form-control @error('moneda') is-invalid @enderror">
                                                    @foreach ($monedas as $moneda)
                                                        <option value="{{$moneda['symbol']}}" {{ (old('moneda',$ajuste->moneda ?? '') == $moneda['symbol']) ? 'selected' : '' }}>
                                                            {{$moneda['name']}} ({{$moneda['symbol']}})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('moneda')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Pagina Web (Opcional)</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-globe"></i></span>
                                                <input type="url" name="pagina_web" value="{{old('pagina_web',$ajuste->pagina_web ?? '')}}" class="form-control" placeholder="Ej: https://www.empresa.com">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="file" class="form-label">Logo @if (!isset($ajuste) || !$ajuste->logo_tipo) <b style="color: red;">*</b> @else  @endif</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-image"></i></span>
                                                <!-- Input para subir el logo -->
                                                <input type="file" name="logo_tipo" id="file" accept=".jpg,.jpeg,.png" class="form-control @error('logo_tipo') is-invalid @enderror">
                                            </div>
                                            @error('logo_tipo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror

                                            <center>
                                                @if (isset($ajuste) && $ajuste->logo_tipo)
                                                    <div id="list">
                                                        <img src="{{asset('storage/' .$ajuste->logo_tipo)}}" style="max-width: 200px; margin-top: 10px;">
                                                    </div>
                                                @else
                                                    <!-- Contenedor donde se mostrará la vista previa -->
                                                    <div id="list"></div>
                                                @endif
                                            </center>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="file1" class="form-label">Imagen de login @if (!isset($ajuste) || !$ajuste->imagen_login) <b style="color: red;">*</b> @else  @endif</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-image"></i></span>
                                                <!-- Input para subir la imagen de login -->
                                                <input type="file" name="imagen_login" id="file1" accept=".jpg,.jpeg,.png" class="form-control @error('imagen_login') is-invalid @enderror">
                                            </div>
                                            @error('imagen_login')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror

                                            <center>
                                                @if (isset($ajuste) && $ajuste->imagen_login)
                                                    <div id="list1">
                                                        <img src="{{asset('storage/' .$ajuste->imagen_login)}}" style="max-width: 200px; margin-top: 10px;">
                                                    </div>
                                                @else
                                                    <!-- Contenedor donde se mostrará la vista previa -->
                                                    <div id="list1"></div>
                                                @endif
                                            </center>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <a href="{{ url('/admin') }}" class="btn btn-secondary">Cancelar</a>
                                    @can('Actualizar ajuste del sistema')
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-floppy-fill"></i> Guardar configuración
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
            // --- Función para mostrar la imagen seleccionada en el input "logo" ---
            function mostrarLogo(evt)
            {
                var files = evt.target.files; // obtenemos los archivos seleccionados

                for (var i = 0, f; f = files[i]; i++)
                {
                    // validamos que sea una imagen
                    if (!f.type.match('image.*'))
                    {
                        continue;
                    }

                    var reader = new FileReader(); // lector de archivos

                    // cuando el archivo se haya leído, insertamos la imagen en el contenedor #list
                    reader.onload = (function(theFile)
                    {
                        return function(e)
                        {
                            document.getElementById("list").innerHTML =
                                '<img class="img-fluid" src="' + e.target.result +
                                '" style="max-width: 200px; margin-top: 10px;" title="' + theFile.name + '"/>';
                        };
                    })(f);

                    reader.readAsDataURL(f); // leemos el archivo como base64
                }
            }

            // --- Función para mostrar la imagen seleccionada en el input "imagen_login" ---
            function mostrarLogin(evt)
            {
                var files = evt.target.files; // obtenemos los archivos seleccionados

                for (var i = 0, f; f = files[i]; i++)
                {
                    // validamos que sea una imagen
                    if (!f.type.match('image.*'))
                    {
                        continue;
                    }

                    var reader = new FileReader(); // lector de archivos

                    // cuando el archivo se haya leído, insertamos la imagen en el contenedor #list
                    reader.onload = (function(theFile)
                    {
                        return function(e) {
                            document.getElementById("list1").innerHTML =
                                '<img class="img-fluid" src="' + e.target.result +
                                '" style="max-width: 200px; margin-top: 10px;" title="' + theFile.name + '"/>';
                        };
                    })(f);

                    reader.readAsDataURL(f); // leemos el archivo como base64
                }
            }

            // --- Asignamos cada función al input correspondiente ---
            document.getElementById('file').addEventListener('change', mostrarLogo, false);
            document.getElementById('file1').addEventListener('change', mostrarLogin, false);

        });
    </script>
@endsection