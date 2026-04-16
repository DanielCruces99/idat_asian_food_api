<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20);           // "Mesa 1", "Mesa 2", etc.
            $table->integer('capacidad');            // número de personas
            $table->string('ubicacion', 100)->nullable();
            $table->enum('estado', ['disponible', 'ocupada', 'reservada', 'inactiva'])
                  ->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};
