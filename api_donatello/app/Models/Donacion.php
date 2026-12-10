<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    protected $table = 'Donacion';

    protected $fillable = ['donante_id', 'campania_id', 'punto_recogida_id', 'usuario_id', 'fecha'];
    

    protected $casts = ['fecha' => 'date'];

    public function donante()
    {
        return $this->belongsTo(Donante::class, 'donante_id');
    }

    public function campania()
    {
        return $this->belongsTo(Campania::class, 'campania_id');
    }

    public function puntoRecogida()
    {
        return $this->belongsTo(PuntoRecogida::class, 'punto_recogida_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function lineas()
    {
        return $this->hasMany(LineaDonacion::class, 'donacion_id');
    }

    // N:M con Producto a través de Linea_donacion
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'Linea_donacion', 'donacion_id', 'producto_id')
                    ->withPivot('cantidad', 'fecha_caducidad')->withTimestamps();
    }
}
