<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoImagene extends Model
{
    //
    protected $fillable = [
        'producto_id',
        'imagen'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
