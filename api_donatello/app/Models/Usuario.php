<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'Usuario';

    protected $fillable = [
        'nombre', 'apellidos', 'email', 'password',
        'telefono', 'rol', 'entidad_id', 'activo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function entidad()
    {
        return $this->belongsTo(Entidad::class, 'entidad_id');
    }

    public function donaciones()
    {
        return $this->hasMany(Donacion::class, 'usuario_id');
    }

    public function lotes()
    {
        return $this->hasMany(Lote::class, 'usuario_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'usuario_id');
    }

    // N:M con Turno a través de Inscripcion
    public function turnos()
    {
        return $this->belongsToMany(Turno::class, 'Inscripcion', 'usuario_id', 'turno_id')
                    ->withPivot('estado')->withTimestamps();
    }

    public function esCoordinacion(): bool { return $this->rol === 'coordinacion'; }
    public function esVoluntariado(): bool { return $this->rol === 'voluntariado'; }
    public function esEntidad(): bool { return $this->rol === 'entidad'; }
}

