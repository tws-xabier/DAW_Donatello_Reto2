<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donante extends Model
{
    protected $table = 'Donante';

    protected $fillable = ['nombre', 'tipo', 'email', 'telefono'];

    public function donaciones()
    
    {
        return $this->hasMany(Donacion::class, 'donante_id');
    }
}
