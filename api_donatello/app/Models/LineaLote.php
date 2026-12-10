<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaLote extends Model
{
    protected $table = 'Linea_lote';

    protected $fillable = ['lote_id', 'producto_id', 'cantidad'];

    public function lote()
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
    
}
