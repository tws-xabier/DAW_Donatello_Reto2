<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Categoria::pluck('id', 'nombre');

        $productos = [
            ['Conservas', 'Atún en lata', 'unidad', false, 50],
            ['Conservas', 'Tomate frito', 'unidad', false, 40],
            ['Legumbres y pasta', 'Arroz', 'kg', false, 100],
            ['Legumbres y pasta', 'Lentejas', 'kg', false, 60],
            ['Legumbres y pasta', 'Macarrones', 'kg', false, 80],
            ['Lácteos', 'Leche entera', 'l', true, 120],
            ['Lácteos', 'Yogur natural', 'unidad', true, 60],
            ['Frutas y verduras', 'Manzanas', 'kg', true, 30],
            ['Higiene', 'Gel de ducha', 'unidad', false, 20],
            ['Alimentación infantil', 'Papilla de cereales', 'unidad', false, 25],
        ];

        foreach ($productos as [$categoria, $nombre, $unidad, $perecedero, $min]) {
            Producto::create([
                'categoria_id' => $cat[$categoria],
                'nombre' => $nombre,
                'unidad' => $unidad,
                'perecedero' => $perecedero,
                'stock_minimo' => $min,
            ]);
        }
    }
}
