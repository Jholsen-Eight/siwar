<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    public const ESTADOS = [
        'pendiente'  => 'Pendiente',
        'en_proceso' => 'En proceso',
        'listo'      => 'Listo para entrega',
        'entregado'  => 'Entregado',
    ];

    protected $fillable = [
        'cliente_id',
        'servicio_id',
        'user_id',
        'cantidad',
        'descripcion',
        'total',
        'adelanto',
        'saldo',
        'estado',
        'fecha_entrega',
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}