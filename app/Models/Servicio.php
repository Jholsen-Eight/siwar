<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $fillable = [
        'nombre',
        'categoria',
        'precio_unitario',
        'unidad_medida',
        'activo',
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}