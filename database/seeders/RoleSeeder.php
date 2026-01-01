<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Rol administrador
        $adminSuperiorRole = Role::firstOrCreate(['name' => 'ADMINISTRADOR SUPERIOR']);
        $adminRole = Role::firstOrCreate(['name' => 'ADMINISTRADOR']);
        $contadorRole = Role::firstOrCreate(['name' => 'CONTADOR']);
        $vendedorRole = Role::firstOrCreate(['name' => 'VENDEDOR']);
        $operadorRole = Role::firstOrCreate(['name' => 'OPERADOR']);
        $clienteRole = Role::firstOrCreate(['name' => 'CLIENTE']);

        // Permiso para la vista principal y ajuste del sistema
        Permission::create(['name' => 'Ver dashboard del Admin'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Ajuste del sistema'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Actualizar ajuste del sistema'])->syncRoles($adminSuperiorRole);

        // Permiso para roles
        Permission::create(['name' => 'Listado de Roles'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Guardar Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Ver Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Editar Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Actualizar Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Eliminar Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Asignar permiso al Rol'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Registrar permiso al Rol'])->syncRoles($adminSuperiorRole);

        // Permiso para usuarios
        Permission::create(['name' => 'Listado de Usuarios'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Guardar Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Ver Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Editar Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Actualizar Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Eliminar Usuario'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Restaurar Usuario'])->syncRoles($adminSuperiorRole);

        // Permiso para categorías
        Permission::create(['name' => 'Listado de Categorías'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Categoría'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Guardar Categoría'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Ver Categoría'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Editar Categoría'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Actualizar Categoría'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Eliminar Categoría'])->syncRoles($adminSuperiorRole);

        // Permiso para productos
        Permission::create(['name' => 'Listado de Productos'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Guardar Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Ver Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Gestionar imágenes del Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Subir imágenes del Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Eliminar imágenes del Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Editar Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Actualizar Producto'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Eliminar Producto'])->syncRoles($adminSuperiorRole);

        // Permiso para pedidos
        Permission::create(['name' => 'Listado de Pedidos'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Pedido'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Procesar Pedido'])->syncRoles($adminSuperiorRole);

        // Permiso para backups
        Permission::create(['name' => 'Listado de Backups'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Crear Backup'])->syncRoles($adminSuperiorRole);
        Permission::create(['name' => 'Descargar Backup'])->syncRoles($adminSuperiorRole);

        // Asignar todos los permisos existentes
        // $permissions = Permission::all();
        // $adminRole->syncPermissions($permissions);
    }
}
