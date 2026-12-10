<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Linea_donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donacion_id')->constrained('Donacion')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('Producto');
            $table->decimal('cantidad', 10, 2);
            $table->date('fecha_caducidad')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Linea_donacion');
    }
    
};
