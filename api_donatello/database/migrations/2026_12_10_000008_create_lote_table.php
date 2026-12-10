<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entidad_id')->constrained('Entidad');
            // Quién lo prepara
            $table->foreignId('usuario_id')->constrained('Usuario');
            $table->date('fecha_entrega');
            $table->enum('estado', ['preparacion', 'listo', 'entregado', 'cancelado'])->default('preparacion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Lote');
    }
    
};
