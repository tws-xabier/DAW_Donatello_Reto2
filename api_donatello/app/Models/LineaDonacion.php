<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaDonacion extends Model
{
    protected $table = 'Linea_donacion';

    protected $fillable = ['donacion_id', 'producto_id', 'cantidad', 'fecha_caducidad'];

    protected $casts = ['fecha_caducidad' => 'date'];

    public function donacion()
    {
        return $this->belongsTo(Donacion::class, 'donacion_id');
        
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
