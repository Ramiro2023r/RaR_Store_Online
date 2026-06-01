<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Nueva Colección',
                'image' => 'https://via.placeholder.com/1200x400/2563eb/ffffff?text=Nueva+Colección',
                'link' => '/catalogo',
                'active' => true,
            ],
            [
                'title' => 'Ofertas Especiales',
                'image' => 'https://via.placeholder.com/1200x400/f59e0b/ffffff?text=Ofertas+Especiales',
                'link' => '/catalogo',
                'active' => true,
            ],
            [
                'title' => 'Envíos Gratis',
                'image' => 'https://via.placeholder.com/1200x400/10b981/ffffff?text=Envíos+Gratis',
                'link' => null,
                'active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
