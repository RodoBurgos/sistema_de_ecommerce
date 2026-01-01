@extends('layouts.admin')

@section('content')

    <h1>Cargar imágenes del producto: <b>{{$producto->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Imágenes registradas
                        @can('Subir imágenes del Producto')     
                            <a href="{{ url('/admin/productos/create') }}" data-bs-toggle="modal" data-bs-target="#modal_cargar_imagenes" class="btn btn-primary ms-2 float-end">
                                <i class="bi bi-plus"></i> Crear nuevo
                            </a>
                        @endcan

                        <a href="{{ url('/admin/productos') }}" class="btn btn-secondary float-end">
                            Volver
                        </a>
                    </h4>

                    <!-- Modal cargar imágenes -->
                    <div class="modal fade" id="modal_cargar_imagenes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Cargar imagen</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{url('/admin/productos/'.$producto->id.'/cargar_imagenes')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="file" class="form-label">Seleccionar una imagen <b style="color: red;">*</b></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-image"></i></span>
                                                        <input type="file" name="imagen" id="file" accept=".jpg,.jpeg,.png" class="form-control @error('imagen') is-invalid @enderror">
                                                    </div>
                                                    @error('imagen')
                                                        <small style="color: red">{{ $message }}</small>
                                                    @enderror

                                                    <center>
                                                        <div id="list"></div>
                                                    </center>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                @can('Subir imágenes del Producto')
                                                    <button type="submit" class="btn btn-primary">Registrar imagen</button>
                                                @endcan
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($producto->imagenes as $imagen)
                            <div class="col-md-4">
                                <div class="card" style="width: 18rem;">
                                    <img src="{{asset('storage/' .$imagen->imagen)}}" class="card-img-top">
                                    <br>
                                    <form action="{{ url('/admin/productos/imagen/' . $imagen->id .'/destroy_imagen') }}" method="POST" class="formulario-eliminar d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-block btn-outline-danger btn-sm" title="Eliminar">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var modal = new bootstrap.Modal(document.getElementById('modal_cargar_imagenes'));
                modal.show();
            });
        </script>
    @endif

    <script>
        $(document).ready(function()
        {
            // --- Función para mostrar la imagen seleccionada en el input "logo" ---
            function mostrar_imagen(evt)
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

            // --- Asignamos cada función al input correspondiente ---
            document.getElementById('file').addEventListener('change', mostrar_imagen, false);

            // Alerta de mensaje que pregunta si vas a eliminar el registro o no
            $(document).on('submit', '.formulario-eliminar', function (e)
            {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Esta imagen se eliminara definitivamente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: '#6c757d',
                    background: '#f8f9fa',
                    color: '#212529',
                    confirmButtonText: '!Si, eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        this.submit();
                    }
                })
            });
        });
    </script>
@endsection