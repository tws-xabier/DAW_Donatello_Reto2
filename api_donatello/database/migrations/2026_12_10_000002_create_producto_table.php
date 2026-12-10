<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('Categoria');
            $table->string('nombre', 150);
            $table->enum('unidad', ['kg', 'l', 'unidad']);
            $table->boolean('perecedero')->default(false);
            $table->decimal('stock_minimo', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Producto');
    }
    
};
