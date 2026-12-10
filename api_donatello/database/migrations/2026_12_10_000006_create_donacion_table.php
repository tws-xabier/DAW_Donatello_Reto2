<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donante_id')->constrained('Donante');
            $table->foreignId('campania_id')->nullable()->constrained('Campania')->nullOnDelete();
            $table->foreignId('punto_recogida_id')->nullable()->constrained('Punto_recogida')->nullOnDelete();
            // Quién la registra
            $table->foreignId('usuario_id')->constrained('Usuario');
            $table->date('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Donacion');
    }
    
};
