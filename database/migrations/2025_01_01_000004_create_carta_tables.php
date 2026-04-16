<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Categorías de la carta
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();   // "Entradas", "Sopas/Ramen", "Sushi"
            $table->timestamps();
        });

        // Platos de la carta
        Schema::create('platos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->string('nombre', 100);
            $table->string('emoji', 10)->nullable();
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 8, 2);
            $table->string('tiempo_preparacion', 20)->nullable();  // "10 min"
            $table->enum('estado', ['disponible', 'insumo-faltante', 'no-disponible'])
                  ->default('disponible');
            $table->timestamps();
        });

        // Insumos por plato
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plato_id')->constrained('platos')->onDelete('cascade');
            $table->string('nombre', 100);
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insumos');
        Schema::dropIfExists('platos');
        Schema::dropIfExists('categorias');
    }
};
