<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $table = 'Turno';

    protected $fillable = ['punto_recogida_id', 'fecha', 'hora_inicio', 'hora_fin', 'tarea', 'plazas'];

    protected $casts = ['fecha' => 'date'];

    public function puntoRecogida()
    {
        return $this->belongsTo(PuntoRecogida::class, 'punto_recogida_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'turno_id');
    }
    

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'Inscripcion', 'turno_id', 'usuario_id')
                    ->withPivot('estado')->withTimestamps();
    }

    public function plazasLibres(): int
    {
        return $this->plazas - $this->inscripciones()->where('estado', '!=', 'ausente')->count();
    }
}
