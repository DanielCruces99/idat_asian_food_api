<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';

    protected $fillable = [
        'usuario',
        'password',
        'nombre',
        'rol',
    ];

    // No exponer password en respuestas JSON
    protected $hidden = ['password'];
}
