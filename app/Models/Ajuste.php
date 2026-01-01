<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'ajustes';

    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'nombre',
        'descripcion',
        'sucursal',
        'direccion',
        'email',
        'telefono',
        'logo_tipo',
        'imagen_login',
        'moneda',
        'pagina_web'
    ];
}
