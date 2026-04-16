<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'cliente_id',
        'mesa_id',
        'fecha',
        'hora',
        'personas',
        'ocasion',
        'notas',
        'estado',
        'es_nueva',
    ];

    protected $casts = [
        'fecha'    => 'date:Y-m-d',
        'es_nueva' => 'boolean',
    ];

    // Relación con cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación con mesa
    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }
}
