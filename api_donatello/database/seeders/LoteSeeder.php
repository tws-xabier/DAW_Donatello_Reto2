<?php

namespace Database\Seeders;

use App\Models\Entidad;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class LoteSeeder extends Seeder
{
    public function run(): void
    {
        $prepara = Usuario::where('email', 'unai@liasagarus.eus')->first();
        $p = Producto::pluck('id', 'nombre');

        $l1 = Lote::create([
            'entidad_id' => Entidad::where('cif', 'R4800001A')->first()->id,
            'usuario_id' => $prepara->id, 'fecha_entrega' => '2026-11-25', 'estado' => 'entregado',
        ]);
        $l1->lineas()->createMany([
            ['producto_id' => $p['Arroz'], 'cantidad' => 50],
            ['producto_id' => $p['Atún en lata'], 'cantidad' => 40],
        ]);

        $l2 = Lote::create([
            'entidad_id' => Entidad::where('cif', 'G48000002')->first()->id,
            'usuario_id' => $prepara->id, 'fecha_entrega' => '2026-12-12', 'estado' => 'preparacion',
        ]);
        $l2->lineas()->createMany([
            ['producto_id' => $p['Leche entera'], 'cantidad' => 60],
            ['producto_id' => $p['Macarrones'], 'cantidad' => 10],
        ]);
    }
}
