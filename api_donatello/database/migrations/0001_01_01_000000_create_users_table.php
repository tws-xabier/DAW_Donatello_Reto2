<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration

{
    public function up(): void
    {
        Schema::create('Entidad', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cif', 20)->unique();
            $table->enum('tipo', ['parroquia', 'asociacion', 'servicios_sociales', 'otra']);
            $table->string('direccion');
            $table->string('telefono', 20)->nullable();
            $table->string('persona_contacto')->nullable();
            $table->unsignedInteger('familias_atendidas')->default(0);
            $table->timestamps();
        });

        Schema::create('Usuario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->string('email')->unique();
            $table->string('password');
            $table->string('telefono', 20)->nullable();
            $table->enum('rol', ['coordinacion', 'voluntariado', 'entidad']);
            $table->foreignId('entidad_id')->nullable()->constrained('Entidad')->nullOnDelete();
            $table->boolean('activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('Usuario');
        Schema::dropIfExists('Entidad');
    }
    
};
