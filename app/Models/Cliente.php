<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'etiqueta',
    ];

    // Un cliente tiene muchas reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    // Recalcula la etiqueta según el número total de reservas
    public function recalcularEtiqueta(): void
    {
        $total = $this->reservas()->count();

        $this->etiqueta = match(true) {
            $total >= 5 => 'VIP',
            $total >= 3 => 'Frecuente',
            $total >= 2 => 'Regular',
            default     => 'Nuevo',
        };

        $this->save();
    }
}
