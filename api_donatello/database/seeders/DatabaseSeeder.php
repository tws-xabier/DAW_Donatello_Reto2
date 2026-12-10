<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // El orden importa: primero las tablas de las que dependen las demás
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            ProductoSeeder::class,
            EntidadSeeder::class,
            UsuarioSeeder::class,
            DonanteSeeder::class,
            CampaniaSeeder::class,
            PuntoRecogidaSeeder::class,
            DonacionSeeder::class,
            LoteSeeder::class,
            TurnoSeeder::class,
            InscripcionSeeder::class,
        ]);
    }
}
