<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $fillable = [
        'usuario_id',
        'producto_id',
        'precio_venta',
        'cantidad',
        'sub_total'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class,'usuario_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class,'producto_id');
    }
}
