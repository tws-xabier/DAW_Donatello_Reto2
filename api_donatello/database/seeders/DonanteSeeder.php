<?php

namespace Database\Seeders;

use App\Models\Donante;
use Illuminate\Database\Seeder;

class DonanteSeeder extends Seeder
{
    public function run(): void
    {
        Donante::create(['nombre' => 'Supermercado Eroski Barakaldo', 'tipo' => 'comercio', 'email' => 'tienda@eroski.example', 'telefono' => '944100001']);
        Donante::create(['nombre' => 'Panadería Hermanos Ibarra', 'tipo' => 'comercio', 'email' => 'info@ibarra.example', 'telefono' => '944100002']);
        Donante::create(['nombre' => 'Industrias Nervión S.L.', 'tipo' => 'empresa', 'email' => 'rrhh@nervion.example', 'telefono' => '944100003']);
        Donante::create(['nombre' => 'Jon Alonso', 'tipo' => 'particular', 'email' => 'jon@correo.example']);
        Donante::create(['nombre' => 'Colegio San José', 'tipo' => 'institucion', 'email' => 'secretaria@sanjose.example', 'telefono' => '944100005']);
    }
}
