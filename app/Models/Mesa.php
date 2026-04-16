<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesas';

    protected $fillable = [
        'nombre',
        'capacidad',
        'ubicacion',
        'estado',
    ];

    // Una mesa tiene muchas reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    // Una mesa tiene muchos pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
