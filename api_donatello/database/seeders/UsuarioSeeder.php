<?php

namespace Database\Seeders;

use App\Models\Entidad;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    // Contraseña de prueba para todos: "password" (solo desarrollo)
    // El cast 'hashed' del modelo la cifra automáticamente
    public function run(): void
    {
        $entidades = Entidad::pluck('id', 'cif');

        Usuario::create(['nombre' => 'Admin', 'apellidos' => 'Coordinación', 'email' => 'coordinacion@liasagarus.eus', 'password' => 'password', 'telefono' => '600000001', 'rol' => 'coordinacion']);

        Usuario::create(['nombre' => 'Ane', 'apellidos' => 'Goikoetxea', 'email' => 'ane@liasagarus.eus', 'password' => 'password', 'telefono' => '600000002', 'rol' => 'voluntariado']);
        Usuario::create(['nombre' => 'Unai', 'apellidos' => 'Martínez', 'email' => 'unai@liasagarus.eus', 'password' => 'password', 'telefono' => '600000003', 'rol' => 'voluntariado']);
        Usuario::create(['nombre' => 'Marta', 'apellidos' => 'Ruiz', 'email' => 'marta@liasagarus.eus', 'password' => 'password', 'rol' => 'voluntariado']);

        Usuario::create(['nombre' => 'Mikel', 'apellidos' => 'Etxebarria', 'email' => 'parroquia@liasagarus.eus', 'password' => 'password', 'rol' => 'entidad', 'entidad_id' => $entidades['R4800001A']]);
        Usuario::create(['nombre' => 'Amaia', 'apellidos' => 'Lekue', 'email' => 'aubizia@liasagarus.eus', 'password' => 'password', 'rol' => 'entidad', 'entidad_id' => $entidades['G48000002']]);
    }
}
