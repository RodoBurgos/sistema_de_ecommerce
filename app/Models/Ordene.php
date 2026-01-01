<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordene extends Model
{
    protected $fillable = [
        'usuario_id',
        'total',
        'metodo_pago',
        'estado_pago',
        'estado_orden',
        'ultimos_digitos',
        'tipo_tarjeta',
        'token_pago',
        'nota'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleOrdene::class,'orden_id');
    }
}
