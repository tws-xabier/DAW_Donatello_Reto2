<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Punto_recogida', function (Blueprint $table) {
            $table->id();
            // null = punto permanente (no ligado a una campaña)
            $table->foreignId('campania_id')->nullable()->constrained('Campania')->nullOnDelete();
            $table->string('nombre', 150);
            $table->string('direccion');
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('horario')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Punto_recogida');
    }
    
};
