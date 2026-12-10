<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'Inscripcion';

    protected $fillable = ['turno_id', 'usuario_id', 'estado'];

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }
    

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
