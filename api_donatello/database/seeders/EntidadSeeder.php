<?php

namespace Database\Seeders;

use App\Models\Entidad;
use Illuminate\Database\Seeder;

class EntidadSeeder extends Seeder
{
    public function run(): void
    {
        Entidad::insert([
            ['nombre' => 'Parroquia San Vicente', 'cif' => 'R4800001A', 'tipo' => 'parroquia', 'direccion' => 'Plaza Mayor 1, Barakaldo', 'telefono' => '944000001', 'persona_contacto' => 'Mikel Etxebarria', 'familias_atendidas' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Asociación Auzo Bizia', 'cif' => 'G48000002', 'tipo' => 'asociacion', 'direccion' => 'Calle Cruces 12, Barakaldo', 'telefono' => '944000002', 'persona_contacto' => 'Amaia Lekue', 'familias_atendidas' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Servicios Sociales Municipales', 'cif' => 'P4800003C', 'tipo' => 'servicios_sociales', 'direccion' => 'Avda. Libertad 5, Barakaldo', 'telefono' => '944000003', 'persona_contacto' => 'Lucía Ortiz', 'familias_atendidas' => 80, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
