<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'descripcion_corta',
        'descripcion_larga',
        'precio_compra',
        'precio_venta',
        'stock'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function imagenes()
    {
        return $this->hasMany(ProductoImagene::class);
    }

    public function favoritos()
    {
        return $this->hasMany(ProductoFavorito::class,'producto_id');
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class,'producto_id');
    }

    public function detalle_ordenes()
    {
        return $this->hasMany(DetalleOrdene::class);
    }
}
