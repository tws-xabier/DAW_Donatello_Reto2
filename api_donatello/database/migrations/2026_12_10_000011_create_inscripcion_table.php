<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Inscripcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turno_id')->constrained('Turno')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('Usuario')->cascadeOnDelete();
            $table->enum('estado', ['inscrito', 'asistio', 'ausente'])->default('inscrito');
            // Un voluntario no puede apuntarse dos veces al mismo turno
            $table->unique(['turno_id', 'usuario_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Inscripcion');
    }
    
};
