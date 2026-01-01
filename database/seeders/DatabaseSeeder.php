<?php

namespace Database\Seeders;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // LLama a los Seeder
        $this->call([
            //PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        Ajuste::create([
            'nombre' => 'Ecommerce',
            'descripcion' => 'Tienda de ropa, moda y más cosas.',
            'sucursal' => 'S.A',
            'direccion' => 'Salta, San Martin Nº 1560',
            'email' => 'ecommerce@gmail.com',
            'telefono' => '5100200',
            'logo_tipo' => 'ajustes/logo_tipo.jpg',
            'imagen_login' => 'imagenes_login/imagen_login.jpg',
            'moneda' => 'AR$',
            'pagina_web' => ''
        ]);

        User::create([
            'nombre' => 'Prueba',
            'apellido' => 'Prueba',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678')
        ])->assignRole('ADMINISTRADOR SUPERIOR');

        Categoria::factory(15)->create();
        Producto::factory(50)->create();
    }
}
