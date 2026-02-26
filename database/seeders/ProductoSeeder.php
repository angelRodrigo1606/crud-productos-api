<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre'      => 'Laptop Pro 15',
                'descripcion' => 'Laptop de alto rendimiento con 16GB RAM y SSD 512GB.',
                'stock'       => 25,
                'precio'      => 1299.99,
            ],
            [
                'nombre'      => 'Mouse Inalámbrico',
                'descripcion' => 'Mouse ergonómico con conexión Bluetooth y batería recargable.',
                'stock'       => 100,
                'precio'      => 29.99,
            ],
            [
                'nombre'      => 'Teclado Mecánico',
                'descripcion' => 'Teclado mecánico RGB con switches Cherry MX Red.',
                'stock'       => 50,
                'precio'      => 89.99,
            ],
            [
                'nombre'      => 'Monitor 27" 4K',
                'descripcion' => 'Monitor UHD con panel IPS y 144Hz de refresco.',
                'stock'       => 15,
                'precio'      => 499.99,
            ],
            [
                'nombre'      => 'Auriculares Bluetooth',
                'descripcion' => 'Auriculares over-ear con cancelación activa de ruido.',
                'stock'       => 60,
                'precio'      => 149.99,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
