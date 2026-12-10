<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'Producto';

    protected $fillable = ['categoria_id', 'nombre', 'unidad', 'perecedero', 'stock_minimo'];

    protected $casts = ['perecedero' => 'boolean', 'stock_minimo' => 'decimal:2'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function lineasDonacion()
    {
        return $this->hasMany(LineaDonacion::class, 'producto_id');
    }
    

    public function lineasLote()
    {
        return $this->hasMany(LineaLote::class, 'producto_id');
    }

    // El stock NO se guarda: = donado - repartido
    public function stock(): float
    {
        return (float) $this->lineasDonacion()->sum('cantidad')
             - (float) $this->lineasLote()->sum('cantidad');
    }
}
