<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plato extends Model
{
    protected $table = 'platos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'emoji',
        'descripcion',
        'precio',
        'tiempo_preparacion',
        'estado',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function insumos()
    {
        return $this->hasMany(Insumo::class);
    }

    public function pedidoPlatos()
    {
        return $this->hasMany(PedidoPlato::class);
    }

    // Recalcula el estado del plato según disponibilidad de insumos
    public function recalcularEstado(): void
    {
        $insumos   = $this->insumos;
        $total     = $insumos->count();
        $faltantes = $insumos->where('disponible', false)->count();

        $this->estado = match(true) {
            $faltantes === 0      => 'disponible',
            $faltantes === $total => 'no-disponible',
            default               => 'insumo-faltante',
        };

        $this->save();
    }
}
