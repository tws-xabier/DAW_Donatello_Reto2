<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Conservas', 'Legumbres y pasta', 'Lácteos', 'Frutas y verduras', 'Higiene', 'Alimentación infantil'] as $nombre) {
            Categoria::create(['nombre' => $nombre]);
        }
    }
}
