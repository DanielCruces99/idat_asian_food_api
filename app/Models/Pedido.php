<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'mesa_id',
        'cliente_nombre',
        'total',
        'hora',
        'estado',
    ];

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function pedidoPlatos()
    {
        return $this->hasMany(PedidoPlato::class);
    }

    // Recalcula el total sumando (cantidad × precio_unitario) de cada línea
    public function recalcularTotal(): void
    {
        $this->total = $this->pedidoPlatos->sum(
            fn($pp) => $pp->cantidad * $pp->precio_unitario
        );
        $this->save();
    }
}
