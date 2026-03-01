<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogBrand;

class CatalogBrandSeeder extends Seeder
{
    public function run(): void
    {
        CatalogBrand::updateOrCreate(
            ['slug' => 'dahua'],
            [
                'name' => 'Dahua',
                'logo_path' => '/img/brands/dahua.png', // ajusta si tu logo tiene otro nombre
                'is_active' => true,
            ]
        );

        // Ejemplos listos para futuro (descomenta cuando tengas logos)
        // CatalogBrand::updateOrCreate(
        //     ['slug' => 'zkteco'],
        //     ['name' => 'ZKTeco', 'logo_path' => '/img/brands/zkteco.png', 'is_active' => true]
        // );

        // CatalogBrand::updateOrCreate(
        //     ['slug' => 'mikrotik'],
        //     ['name' => 'MikroTik', 'logo_path' => '/img/brands/mikrotik.png', 'is_active' => true]
        // );
    }
}
