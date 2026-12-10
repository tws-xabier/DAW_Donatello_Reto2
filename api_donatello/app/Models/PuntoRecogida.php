<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PuntoRecogida extends Model
{
    protected $table = 'Punto_recogida';

    protected $fillable = ['campania_id', 'nombre', 'direccion', 'latitud', 'longitud', 'horario'];

    public function campania()
    {
        return $this->belongsTo(Campania::class, 'campania_id');
    }

    public function donaciones()
    {
        return $this->hasMany(Donacion::class, 'punto_recogida_id');
    }
    

    public function turnos()
    {
        return $this->hasMany(Turno::class, 'punto_recogida_id');
    }
}
