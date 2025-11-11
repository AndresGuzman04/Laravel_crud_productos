<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('descripcion', 255);
            
            // Campo de llave foránea (idCategoria)
            $table->foreignId('idCategoria')
                  ->constrained('categorias') // Hace referencia a la tabla 'categorias'
                  ->onUpdate('cascade') 
                  ->onDelete('cascade'); // Opcional: define el comportamiento al eliminar la categoría
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
