<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campania extends Model
{
    protected $table = 'Campania';

    protected $fillable = ['nombre', 'descripcion', 'fecha_inicio', 'fecha_fin', 'objetivo_kg', 'imagen', 'publicada'];

    protected $casts = [
        
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'publicada' => 'boolean',
    ];

    public function puntosRecogida()

    {
        return $this->hasMany(PuntoRecogida::class, 'campania_id');
    }

    public function donaciones()

    {
        return $this->hasMany(Donacion::class, 'campania_id');
    }
}
