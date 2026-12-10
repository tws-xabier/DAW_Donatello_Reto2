<?php

namespace Database\Seeders;

use App\Models\Campania;
use Illuminate\Database\Seeder;

class CampaniaSeeder extends Seeder
{
    public function run(): void
    {
        Campania::create([
            'nombre' => 'Gran Recogida de Navidad',
            'descripcion' => 'Campaña de recogida de alimentos no perecederos para las fiestas navideñas.',
            'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2026-12-23',
            'objetivo_kg' => 5000, 'imagen' => 'campanias/navidad.jpg', 'publicada' => true,
        ]);
        Campania::create([
            'nombre' => 'Vuelta al cole solidaria',
            'descripcion' => 'Material escolar y alimentación infantil para familias del barrio.',
            'fecha_inicio' => '2026-09-01', 'fecha_fin' => '2026-09-30',
            'objetivo_kg' => 1500, 'imagen' => 'campanias/cole.jpg', 'publicada' => true,
        ]);
        Campania::create([
            'nombre' => 'Campaña de primavera (borrador)',
            'descripcion' => 'Pendiente de definir.',
            'fecha_inicio' => '2027-04-01', 'fecha_fin' => '2027-04-30',
            'objetivo_kg' => 2000, 'publicada' => false,
        ]);
    }
}
