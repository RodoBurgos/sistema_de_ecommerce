<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('index')->middleware('auth','can:Ver dashboard del Admin');

// Ruta para inicio
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth','can:Ver dashboard del Admin');

// Ruta para ajustes
Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.ajustes.index')->middleware('auth','can:Ajuste del sistema');
Route::post('/admin/ajustes/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.ajustes.store')->middleware('auth','can:Actualizar ajuste del sistema');

// Ruta para roles
Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth','can:Listado de Roles');
Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth','can:Crear Rol');
Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth','can:Guardar Rol');
Route::get('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('admin.roles.show')->middleware('auth','can:Ver Rol');
Route::get('/admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth','can:Editar Rol');
Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth','can:Actualizar Rol');
Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth','can:Eliminar Rol');
Route::get('/admin/roles/{id}/asignar', [App\Http\Controllers\RoleController::class, 'asignar'])->name('admin.roles.asignar')->middleware('auth','can:Asignar permiso al Rol');
Route::put('/admin/roles/asignar/{id}', [App\Http\Controllers\RoleController::class, 'asignar_permisos'])->name('admin.roles.asignar_permisos')->middleware('auth','can:Registrar permiso al Rol');

// Ruta para roles
Route::get('/admin/usuarios', [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuarios.index')->middleware('auth','can:Listado de Usuarios');
Route::get('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'create'])->name('admin.usuarios.create')->middleware('auth','can:Crear Usuario');
Route::post('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuarios.store')->middleware('auth','can:Guardar Usuario');
Route::get('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'show'])->name('admin.usuarios.show')->middleware('auth','can:Ver Usuario');
Route::get('/admin/usuarios/{id}/edit', [App\Http\Controllers\UsuarioController::class, 'edit'])->name('admin.usuarios.edit')->middleware('auth','can:Editar Usuario');
Route::put('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuarios.update')->middleware('auth','can:Actualizar Usuario');
Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy')->middleware('auth','can:Eliminar Usuario');
Route::post('/admin/usuarios/{id}/restaurar', [App\Http\Controllers\UsuarioController::class, 'restore'])->name('admin.usuarios.restore')->middleware('auth','can:Restaurar Usuario');
Route::get('/admin/usuarios/{id}/perfil', [App\Http\Controllers\UsuarioController::class, 'perfil'])->name('admin.usuarios.perfil')->middleware('auth');
Route::put('/admin/usuarios/{id}/actualizar_perfil', [App\Http\Controllers\UsuarioController::class, 'actualizar_perfil'])->name('admin.usuarios.actualizar_perfil')->middleware('auth');
Route::put('/admin/usuarios/{id}/actualizar_password', [App\Http\Controllers\UsuarioController::class, 'actualizar_password'])->name('admin.usuarios.actualizar_password')->middleware('auth');

// Ruta para categorías
Route::get('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categorias.index')->middleware('auth','can:Listado de Categorías');
Route::get('/admin/categorias/create', [App\Http\Controllers\CategoriaController::class, 'create'])->name('admin.categorias.create')->middleware('auth','can:Crear Categoría');
Route::post('/admin/categorias/create', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categorias.store')->middleware('auth','can:Guardar Categoría');
Route::get('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'show'])->name('admin.categorias.show')->middleware('auth','can:Ver Categoría');
Route::get('/admin/categorias/{id}/edit', [App\Http\Controllers\CategoriaController::class, 'edit'])->name('admin.categorias.edit')->middleware('auth','can:Editar Categoría');
Route::put('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categorias.update')->middleware('auth','can:Actualizar Categoría');
Route::delete('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categorias.destroy')->middleware('auth','can:Eliminar Categoría');

// Ruta para productos
Route::get('/admin/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.productos.index')->middleware('auth','can:Listado de Productos');
Route::get('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'create'])->name('admin.productos.create')->middleware('auth','can:Crear Producto');
Route::post('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'store'])->name('admin.productos.store')->middleware('auth','can:Guardar Producto');
Route::get('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'show'])->name('admin.productos.show')->middleware('auth','can:Ver Producto');
Route::get('/admin/productos/{id}/cargar_imagenes', [App\Http\Controllers\ProductoController::class, 'cargar_imagenes'])->name('admin.productos.cargar_imagenes')->middleware('auth','can:Gestionar imágenes del Producto');
Route::post('/admin/productos/{id}/cargar_imagenes', [App\Http\Controllers\ProductoController::class, 'store_imagenes'])->name('admin.productos.store_imagenes')->middleware('auth','can:Subir imágenes del Producto');
Route::delete('/admin/productos/imagen/{id}/destroy_imagen', [App\Http\Controllers\ProductoController::class, 'destroy_imagen'])->name('admin.productos.destroy_imagen')->middleware('auth','can:Eliminar imágenes del Producto');
Route::get('/admin/productos/{id}/edit', [App\Http\Controllers\ProductoController::class, 'edit'])->name('admin.productos.edit')->middleware('auth','can:Editar Producto');
Route::put('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.productos.update')->middleware('auth','can:Actualizar Producto');
Route::delete('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('admin.productos.destroy')->middleware('auth','can:Eliminar Producto');

// Rutas para las ordenes o pedidos
Route::get('/admin/pedidos', [App\Http\Controllers\OrdeneController::class, 'index'])->name('admin.pedidos.index')->middleware('auth','can:Listado de Pedidos');
Route::get('/admin/pedidos/{id}/create', [App\Http\Controllers\OrdeneController::class, 'create'])->name('admin.pedidos.create')->middleware('auth','can:Crear Pedido');
Route::post('/admin/pedidos/{id}/tomar_pedido', [App\Http\Controllers\OrdeneController::class, 'tomar_pedido'])->name('admin.pedidos.tomar_pedido')->middleware('auth','can:Procesar Pedido');

// Ruta para backup
Route::get('/admin/backups', [App\Http\Controllers\BackupController::class, 'index'])->name('admin.backups.index')->middleware('auth','can:Listado de Backups');
Route::get('/admin/backups/create', [App\Http\Controllers\BackupController::class, 'create'])->name('admin.backups.create')->middleware('auth','can:Crear Backup');
Route::get('/admin/backups/descargar/{nombreArchivo}', [App\Http\Controllers\BackupController::class, 'descargar'])->name('admin.backups.descargar')->middleware('auth','can:Descargar Backup');

// Ruta para reportes
Route::get('/admin/reportes', [App\Http\Controllers\ReporteController::class, 'index'])->name('admin.reportes.index')->middleware('auth');
Route::post('/admin/reportes/generar_reporte', [App\Http\Controllers\ReporteController::class, 'generar_reporte'])->name('admin.reportes.generar_reporte')->middleware('auth');
Route::get('/admin/reportes/descargar/{nombreArchivo}', [App\Http\Controllers\ReporteController::class, 'descargar'])->name('admin.reportes.descargar')->middleware('auth');





// Ruta principal que es la Web
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('web.index');
Route::get('/producto_detalle/{id}', [App\Http\Controllers\WebController::class, 'producto_detalle'])->name('producto_detalle');
Route::get('/web/buscar', [App\Http\Controllers\WebController::class, 'buscar_producto'])->name('web.buscar_producto');

// Ruta para el dashboard
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('web.dashboard');
Route::get('/carrito', [App\Http\Controllers\DashboardController::class, 'carrito'])->name('web.carrito');
Route::get('/ajustes', [App\Http\Controllers\DashboardController::class, 'ajustes'])->name('web.ajustes');
Route::put('/ajustes/actualizar_informacion', [App\Http\Controllers\DashboardController::class, 'actualizar_informacion'])->name('web.ajustes.actualizar_informacion');
Route::put('/ajustes/actualizar_password', [App\Http\Controllers\DashboardController::class, 'actualizar_password'])->name('web.ajustes.actualizar_password');
Route::get('/web/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('web.login');
Route::post('/web/login', [App\Http\Controllers\DashboardController::class, 'autenticacion'])->name('web.autenticacion');
Route::get('/web/registro', [App\Http\Controllers\DashboardController::class, 'registro'])->name('web.registro');
Route::post('/web/registro', [App\Http\Controllers\DashboardController::class, 'crear_cuenta'])->name('web.crear_cuenta');

// Ruta para productos favoritos
Route::get('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'index'])->name('web.favoritos.index');
Route::post('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'store'])->name('web.favoritos.store');
Route::delete('/favoritos/{id}', [App\Http\Controllers\ProductoFavoritoController::class, 'destroy'])->name('web.favoritos.destroy')->middleware('auth');

// Rutas para el carrito
Route::get('/carrito', [App\Http\Controllers\CarritoController::class, 'index'])->name('web.carrito.index');
Route::post('/carrito/agregar', [App\Http\Controllers\CarritoController::class, 'store'])->name('web.carrito.store');
Route::post('/carrito/vaciar', [App\Http\Controllers\CarritoController::class, 'vaciar_carrito'])->name('web.carrito.vaciar_carrito');
Route::put('/carrito/actualizar/{id}', [App\Http\Controllers\CarritoController::class, 'update'])->name('web.carrito.update');
Route::delete('/carrito/{id}', [App\Http\Controllers\CarritoController::class, 'destroy'])->name('web.carrito.destroy');

// Rutas para guardar las ordenes de compra del cliente
Route::post('/pagar', [App\Http\Controllers\OrdeneController::class, 'store'])->name('web.pagar.store');
Route::get('/orden_completada/{id}', [App\Http\Controllers\OrdeneController::class, 'orden_completada'])->name('web.orden_completada');


// Rutas para el error 404
Route::fallback(function()
{
    // Verifica si la URL solicitada comienza con '/admin'
    if (request()->is('admin/*'))
    {
        // 404 para el area de administración
        // Asegúrate que esta vista exista: resources/views/errors/404-admin.blade.php
        return response()->view('errors.404-admin', [], 404);
    }

    // 404 para la web publica
    // Asegúrate que esta vista exista: resources/views/errors/404.blade.php
    return response()->view('errors.404', [], 404);
});