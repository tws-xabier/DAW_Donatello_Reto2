<?php

namespace Database\Seeders;

use App\Models\PuntoRecogida;
use App\Models\Turno;
use Illuminate\Database\Seeder;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        $almacen = PuntoRecogida::where('nombre', 'like', 'Almacén%')->first();
        $cruces = PuntoRecogida::where('nombre', 'Centro Cívico Cruces')->first();

        Turno::create(['punto_recogida_id' => $cruces->id, 'fecha' => '2026-12-12', 'hora_inicio' => '10:00', 'hora_fin' => '14:00', 'tarea' => 'recogida', 'plazas' => 4]);
        Turno::create(['punto_recogida_id' => $almacen->id, 'fecha' => '2026-12-13', 'hora_inicio' => '09:00', 'hora_fin' => '13:00', 'tarea' => 'almacen', 'plazas' => 3]);
        // Turno sin punto de recogida (p. ej. reparto)
        Turno::create(['punto_recogida_id' => null, 'fecha' => '2026-12-19', 'hora_inicio' => '16:00', 'hora_fin' => '19:00', 'tarea' => 'reparto', 'plazas' => 5]);
    }
}
