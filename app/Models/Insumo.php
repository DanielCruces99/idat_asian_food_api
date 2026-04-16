<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    protected $table = 'insumos';

    protected $fillable = [
        'plato_id',
        'nombre',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    public function plato()
    {
        return $this->belongsTo(Plato::class);
    }
}
