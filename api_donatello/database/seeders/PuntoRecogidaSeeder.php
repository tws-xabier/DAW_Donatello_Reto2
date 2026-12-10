<?php

namespace Database\Seeders;

use App\Models\Campania;
use App\Models\PuntoRecogida;
use Illuminate\Database\Seeder;

class PuntoRecogidaSeeder extends Seeder
{
    public function run(): void
    {
        $navidad = Campania::where('nombre', 'Gran Recogida de Navidad')->first();

        // Punto permanente (sin campaña)
        PuntoRecogida::create(['campania_id' => null, 'nombre' => 'Almacén central LIA Sagar-US', 'direccion' => 'Calle Industria 20, Barakaldo', 'latitud' => 43.2967, 'longitud' => -2.9897, 'horario' => 'L-V 9:00-14:00']);
        // Puntos de la campaña
        PuntoRecogida::create(['campania_id' => $navidad->id, 'nombre' => 'Centro Cívico Cruces', 'direccion' => 'Plaza Cruces 3, Barakaldo', 'latitud' => 43.2924, 'longitud' => -2.9919, 'horario' => 'L-S 10:00-20:00']);
        PuntoRecogida::create(['campania_id' => $navidad->id, 'nombre' => 'Polideportivo Lasesarre', 'direccion' => 'Calle Lasesarre 7, Barakaldo', 'latitud' => 43.2990, 'longitud' => -2.9875, 'horario' => 'L-D 9:00-21:00']);
    }
}
