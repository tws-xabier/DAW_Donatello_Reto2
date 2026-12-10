<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entidad extends Model
{
    protected $table = 'Entidad';

    protected $fillable = ['nombre', 'cif', 'tipo', 'direccion', 'telefono', 'persona_contacto', 'familias_atendidas'];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'entidad_id');
    }
    

    public function lotes()
    {
        return $this->hasMany(Lote::class, 'entidad_id');
    }
}
