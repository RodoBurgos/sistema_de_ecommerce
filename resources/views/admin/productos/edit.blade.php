@extends('layouts.admin')

@section('content')

    <h1>Modificar producto: <b>{{$producto->nombre}}</b></h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/productos/'.$producto->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Categoría <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tag-fill"></i></span>
                                        <select name="categoria" class="form-control @error('categoria') is-invalid @enderror">
                                            <option value="">Seleccione una categoría</option>
                                            @foreach ($categorias as $categoria)
                                                <option value="{{$categoria->id}}" {{$producto->categoria_id == $categoria->id ? 'selected' : ''}}>
                                                    {{$categoria->nombre}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('categoria')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Código del producto <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                        <input type="text" name="codigo" value="{{$producto->codigo}}" class="form-control @error('codigo') is-invalid @enderror" placeholder="Código del producto...">
                                    </div>
                                    @error('codigo')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Nombre del producto <b style="color: red;">*</b></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-box"></i></span>
                                        <input type="text" name="nombre" value="{{$producto->nombre}}" class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre del producto...">
                                    </div>
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="form-label">Descripción corta <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-list-task"></i></span>
                                                <input type="text" name="descripcion_corta" value="{{$producto->descripcion_corta}}" class="form-control @error('descripcion_corta') is-invalid @enderror" placeholder="Descripción corta del producto...">
                                            </div>
                                            @error('descripcion_corta')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Precio de compra <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                                <input type="text" name="precio_compra" value="{{$producto->precio_compra}}" class="form-control @error('precio_compra') is-invalid @enderror" placeholder="0.00">
                                            </div>
                                            @error('precio_compra')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Precio de venta <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                                <input type="text" name="precio_venta" value="{{$producto->precio_venta}}" class="form-control @error('precio_venta') is-invalid @enderror" placeholder="0.00">
                                            </div>
                                            @error('precio_venta')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row"> 
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Stock <b style="color: red;">*</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                                                <input type="number" name="stock" value="{{$producto->stock}}" class="form-control @error('stock') is-invalid @enderror" min="1" placeholder="0">
                                            </div>
                                            @error('stock')
                                                <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="" class="form-label">Descripción larga <b style="color: red;">*</b></label>
                                    <div class="editor-wrapper">
                                        <textarea id="descripcion_larga" name="descripcion_larga">{{$producto->descripcion_larga}}</textarea>
                                    </div>
                                    @error('descripcion_larga')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/productos') }}" class="btn btn-secondary">Cancelar</a>
                                    @can('Actualizar Producto')    
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-floppy-fill"></i> Actualizar producto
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
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        $(document).ready(function()
        {
            // Esto es para la descripción
            ClassicEditor
                .create(document.querySelector('#descripcion_larga'),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                            'link', 'bulletedList', 'numberedList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'blockQuote', 'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo', '|',
                            'fontBackgroundColor', 'fontColor', 'fontSize', 'fontFamily', '|',
                            'code', 'codeBlock', 'htmlEmbed', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'es'
                })
                .then(editor => {
                    // Forzar responsive después de crear el editor
                    const editorEl = editor.ui.view.element;
                    editorEl.style.width = '100%';
                    editorEl.querySelector('.ck-editor__editable').style.width = '100%';
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection