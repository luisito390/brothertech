<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogProduct;

class DahuaCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'brand_slug' => 'dahua',
                'name' => 'Cámara HDCVI 2MP (Metal)',
                'description' => 'Cámara Dahua HDCVI 2MP con carcasa metálica, ideal para exteriores.',
                'price' => 0,
                'stock' => 0,
                'image_path' => '/img/products/dahua/camara-hcvi-2mp-metal.webp',
                'is_active' => true,
            ],
            [
                'brand_slug' => 'dahua',
                'name' => 'Cámara HDCVI 2MP',
                'description' => 'Cámara Dahua HDCVI 2MP, visión nocturna, instalación profesional.',
                'price' => 0,
                'stock' => 0,
                'image_path' => '/img/products/dahua/camara-hcvi-2mp.webp',
                'is_active' => true,
            ],
            [
                'brand_slug' => 'dahua',
                'name' => 'Cámara Bala HDCVI 2MP',
                'description' => 'Cámara bala 2MP, ideal para exteriores, resistente y confiable.',
                'price' => 0,
                'stock' => 0,
                'image_path' => '/img/products/dahua/camara-hcvi-bala-2mp.jpg',
                'is_active' => true,
            ],
            [
                'brand_slug' => 'dahua',
                'name' => 'Video Balun 4 en 1',
                'description' => 'Transmisión de video para CCTV por cable UTP (balun 4 en 1).',
                'price' => 0,
                'stock' => 0,
                'image_path' => '/img/products/dahua/video-balun-4-1.webp',
                'is_active' => true,
            ],
        ];

        foreach ($items as $data) {
            CatalogProduct::updateOrCreate(
                ['brand_slug' => $data['brand_slug'], 'name' => $data['name']],
                $data
            );
        }
    }
}

