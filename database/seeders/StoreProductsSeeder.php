<?php

namespace Database\Seeders;

use App\Models\Articulo;
use Illuminate\Database\Seeder;

class StoreProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nombre' => 'Suéter de punto suave',
                'slug' => 'sueter-de-punto-suave',
                'color' => 'Marfil',
                'talla' => 'M',
                'categoria' => 'Jerséis',
                'imagen' => 'imagenes/oNlBxb4WmCgoTgU781ZAOj49MMi0anQhYG1QNPKd.jpg',
                'precio' => 58.00,
                'stock' => 12,
            ],
            [
                'nombre' => 'Blusa drapeada esencial',
                'slug' => 'blusa-drapeada-esencial',
                'color' => 'Vino',
                'talla' => 'M',
                'categoria' => 'Blusas',
                'imagen' => 'imagenes/s0ZkOk5YNRtS9r2ZxmtUulrKYX1Lb6pgw5erwKc8.jpg',
                'precio' => 46.00,
                'stock' => 9,
            ],
            [
                'nombre' => 'Vestido midi rojo',
                'slug' => 'vestido-midi-rojo',
                'color' => 'Rojo',
                'talla' => 'S',
                'categoria' => 'Vestidos',
                'imagen' => 'imagenes/gMa4zRZTTVhxhiMapuwOLbKB4Yw0ZzchvXzUjMcw.jpg',
                'precio' => 72.00,
                'stock' => 6,
            ],
            [
                'nombre' => 'Suéter ligero de hombros caídos',
                'slug' => 'sueter-ligero-hombros-caidos',
                'color' => 'Arena',
                'talla' => 'S',
                'categoria' => 'Jerséis',
                'imagen' => 'imagenes/J2UjonGP7UwtadWNrqsowB7MDBev33oR14POz5ih.jpg',
                'precio' => 52.00,
                'stock' => 8,
            ],
        ];

        foreach ($products as $product) {
            Articulo::firstOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
