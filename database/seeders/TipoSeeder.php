<?php

namespace Database\Seeders;

use App\Models\Tipo;
use Illuminate\Database\Seeder;

class TipoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            [
                'nombre'      => 'Electrónica',
                'descripcion' => 'Dispositivos y equipos electrónicos de consumo.',
            ],
            [
                'nombre'      => 'Periféricos',
                'descripcion' => 'Accesorios y periféricos para equipos de cómputo.',
            ],
            [
                'nombre'      => 'Audio y Video',
                'descripcion' => 'Equipos de sonido, auriculares y visualización.',
            ],
            [
                'nombre'      => 'Almacenamiento',
                'descripcion' => 'Discos duros, SSDs y unidades de almacenamiento externo.',
            ],
            [
                'nombre'      => 'Redes',
                'descripcion' => 'Routers, switches y equipos de conectividad.',
            ],
        ];

        foreach ($tipos as $tipo) {
            Tipo::create($tipo);
        }
    }
}
