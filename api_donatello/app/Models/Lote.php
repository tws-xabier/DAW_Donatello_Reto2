<?php

namespace App\Models;

use App\Enums\EstadoLote;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    protected $table = 'Lote';

    protected $fillable = ['entidad_id', 'usuario_id', 'fecha_entrega', 'estado'];

    protected $casts = [
        'fecha_entrega' => 'date',
        'estado' => EstadoLote::class,
        ];

    public function entidad()
    {
        return $this->belongsTo(Entidad::class, 'entidad_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function lineas()
    {
        
        return $this->hasMany(LineaLote::class, 'lote_id');
    }

    // N:M con Producto a través de Linea_lote
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'Linea_lote', 'lote_id', 'producto_id')
                    ->withPivot('cantidad')->withTimestamps();
    }
}
