<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrdene extends Model
{
    protected $fillable = [
        'orden_id',
        'producto_id',
        'cantidad',
        'precio',
        'sub_total'
    ];

    public function orden()
    {
        return $this->belongsTo(Ordene::class,'orden_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class,'producto_id');
    }
}
