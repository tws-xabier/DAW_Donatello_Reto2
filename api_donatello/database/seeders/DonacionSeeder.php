<?php

namespace Database\Seeders;

use App\Models\Campania;
use App\Models\Donacion;
use App\Models\Donante;
use App\Models\Producto;
use App\Models\PuntoRecogida;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DonacionSeeder extends Seeder
{
    public function run(): void
    {
        $voluntario = Usuario::where('email', 'ane@liasagarus.eus')->first();
        $navidad = Campania::where('nombre', 'Gran Recogida de Navidad')->first();
        $almacen = PuntoRecogida::where('nombre', 'like', 'Almacén%')->first();
        $cruces = PuntoRecogida::where('nombre', 'Centro Cívico Cruces')->first();
        $p = Producto::pluck('id', 'nombre');

        // Donación 1: comercio, en el almacén (sin campaña)
        $d1 = Donacion::create([
            'donante_id' => Donante::where('nombre', 'like', 'Supermercado%')->first()->id,
            'campania_id' => null, 'punto_recogida_id' => $almacen->id,
            'usuario_id' => $voluntario->id, 'fecha' => '2026-11-20',
        ]);
        $d1->lineas()->createMany([
            ['producto_id' => $p['Arroz'], 'cantidad' => 200],
            ['producto_id' => $p['Atún en lata'], 'cantidad' => 120],
            ['producto_id' => $p['Leche entera'], 'cantidad' => 150, 'fecha_caducidad' => '2027-03-15'],
        ]);

        // Donación 2: particular, dentro de la campaña de Navidad
        $d2 = Donacion::create([
            'donante_id' => Donante::where('nombre', 'Jon Alonso')->first()->id,
            'campania_id' => $navidad->id, 'punto_recogida_id' => $cruces->id,
            'usuario_id' => $voluntario->id, 'fecha' => '2026-12-03',
        ]);
        $d2->lineas()->createMany([
            ['producto_id' => $p['Lentejas'], 'cantidad' => 10],
            ['producto_id' => $p['Macarrones'], 'cantidad' => 15],
        ]);

        // Donación 3: empresa, campaña de Navidad
        $d3 = Donacion::create([
            'donante_id' => Donante::where('nombre', 'like', 'Industrias%')->first()->id,
            'campania_id' => $navidad->id, 'punto_recogida_id' => $cruces->id,
            'usuario_id' => $voluntario->id, 'fecha' => '2026-12-05',
        ]);
        $d3->lineas()->createMany([
            ['producto_id' => $p['Tomate frito'], 'cantidad' => 200],
            ['producto_id' => $p['Papilla de cereales'], 'cantidad' => 60],
            ['producto_id' => $p['Yogur natural'], 'cantidad' => 80, 'fecha_caducidad' => '2026-12-30'],
        ]);
    }
}
