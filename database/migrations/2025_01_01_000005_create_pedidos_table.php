<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->constrained('mesas')->onDelete('restrict');
            $table->string('cliente_nombre', 100);   // nombre libre (no siempre registrado)
            $table->decimal('total', 10, 2)->default(0);
            $table->time('hora');
            $table->enum('estado', ['en-espera', 'en-cocina', 'entregado', 'cancelado'])
                  ->default('en-espera');
            $table->timestamps();
        });

        // Detalle de platos por pedido
        Schema::create('pedido_platos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            $table->foreignId('plato_id')->constrained('platos')->onDelete('restrict');
            $table->integer('cantidad')->default(1);
            $table->decimal('precio_unitario', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_platos');
        Schema::dropIfExists('pedidos');
    }
};
